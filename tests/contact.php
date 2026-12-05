<?php

use App\Http\Controllers\ContactController;
use App\Services\ContactMailer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

$app->setLocale('de');
$mailer = new class extends ContactMailer {
    public array $sent = [];
    public bool $accept = true;

    public function send(array $fields, string $reference): array
    {
        $this->sent[] = compact('fields', 'reference');

        return ['ok' => $this->accept, 'message_id' => 'contact-test'];
    }
};
$controller = new ContactController;
$session = $app['session']->driver();
$session->start();
$session->flush();
$ip = '192.0.2.43';
$rateKey = 'contact-rate:'.hash_hmac('sha256', $ip, config('app.key'));
$requestFor = function (array $data) use ($app, $session, $ip) {
    $request = Illuminate\Http\Request::create('/kontakt', 'POST', $data, [], [], ['REMOTE_ADDR' => $ip]);
    $request->setLaravelSession($session);
    $app->instance('request', $request);

    return $request;
};
$id = (string) Str::uuid();
$session->put('contact_submission_id', $id);
$valid = ['name' => 'Synthetic Form Test', 'email' => 'test@example.invalid', 'subject' => 'Synthetic test',
    'message' => 'Synthetic test content only.', 'submission_id' => $id];
try {
    foreach ([['email' => "test@example.invalid\r\nBcc: other@example.invalid"], ['name' => ['bad']],
        ['subject' => str_repeat('x', 151)], ['message' => str_repeat('x', 5001)],
        ['website' => 'bot.example.invalid'], ['message' => '']] as $invalid) {
        RateLimiter::clear($rateKey);
        $response = $controller->submit($requestFor(array_replace($valid, $invalid)), $mailer);
        verify($response->getStatusCode() === 422 && count($mailer->sent) === 0, 'Invalid or spam input must never submit mail.');
    }
    $response = $controller->submit($requestFor(array_replace($valid, ['submission_id' => (string) Str::uuid()])), $mailer);
    verify($response->getStatusCode() === 419 && count($mailer->sent) === 0, 'A request from another form session must not submit.');
    RateLimiter::clear($rateKey);
    $response = $controller->submit($requestFor(array_replace($valid, ['name' => '<script>alert(1)</script>', 'email' => 'invalid'])), $mailer);
    verify(! str_contains($response->getContent(), '<script>alert(1)</script>') && str_contains($response->getContent(), '&lt;script&gt;'), 'Returned invalid input must be HTML-escaped.');
    RateLimiter::clear($rateKey);
    $response = $controller->submit($requestFor($valid + ['to' => 'attacker@example.invalid']), $mailer);
    verify($response->getStatusCode() === 303 && count($mailer->sent) === 1, 'Valid input must submit once and redirect.');
    verify(array_keys($mailer->sent[0]['fields']) === ['name', 'email', 'subject', 'message'], 'Caller-supplied recipient and extra fields must never reach the mailer.');
    verify(! $session->has('_old_input') && ! $session->has('message') && ! $session->has('email'), 'Visitor content must not be persisted in sessions.');
    $session->put('contact_submission_id', $id);
    $response = $controller->submit($requestFor($valid), $mailer);
    verify($response->getStatusCode() === 409 && count($mailer->sent) === 1, 'A replay must not submit duplicate mail.');
    $second = (string) Str::uuid();
    $session->put('contact_submission_id', $second);
    RateLimiter::clear($rateKey);
    $mailer->accept = false;
    $failed = array_replace($valid, ['submission_id' => $second]);
    $response = $controller->submit($requestFor($failed), $mailer);
    verify($response->getStatusCode() === 503 && ! $session->get('contact_sent', false), 'Unconfirmed mail must never display a success notice.');
    $response = $controller->submit($requestFor($failed), $mailer);
    verify($response->getStatusCode() === 409 && count($mailer->sent) === 2, 'An uncertain submission must never be automatically retried.');
    $session->put('contact_submission_id', (string) Str::uuid());
    RateLimiter::clear($rateKey);
    for ($i = 0; $i < 5; $i++) {
        $controller->submit($requestFor([]), $mailer);
    }
    $response = $controller->submit($requestFor([]), $mailer);
    verify($response->getStatusCode() === 429 && count($mailer->sent) === 2, 'Rate limiting must stop repeated attempts before mail submission.');
} finally {
    RateLimiter::clear($rateKey);
    Cache::forget('contact-submission:'.$id);
    if (isset($second)) {
        Cache::forget('contact-submission:'.$second);
    }
    $session->flush();
}
