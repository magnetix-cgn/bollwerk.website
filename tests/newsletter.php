<?php

use App\Http\Controllers\NewsletterController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

$controller = new NewsletterController;
$originalUuid = config('newsletter.list_uuid');
$session = $app['session']->driver();
$session->start();
$session->flush();
$ip = '192.0.2.89';
$key = 'newsletter-rate:'.hash_hmac('sha256', $ip, config('app.key'));
$ids = [];
$requestFor = function (array $data = [], string $method = 'POST') use ($app, $session, $ip) {
    $request = Illuminate\Http\Request::create('/newsletter', $method, $data, [], [], ['REMOTE_ADDR' => $ip]);
    $request->setLaravelSession($session);
    $app->instance('request', $request);

    return $request;
};
try {
    Http::preventStrayRequests();
    config(['newsletter.list_uuid' => '']);
    $response = $controller->show($requestFor([], 'GET'));
    verify(str_contains($response->getContent(), '<fieldset disabled>') && $response->headers->get('Cache-Control') === 'no-store, private', 'An unconfigured list must disable the form without caching personal form tokens.');
    verify($controller->submit($requestFor(['email' => 'test@example.invalid']))->getStatusCode() === 503, 'An unconfigured form must not pretend to subscribe.');
    verify(Http::recorded()->isEmpty(), 'Rejected input must make no provider request.');
    config(['newsletter.list_uuid' => '00000000-0000-4000-8000-000000000039']);
    $valid = ['email' => 'test@example.invalid', 'consent' => 'on', 'submission_id' => $session->get('newsletter_submission_id')];
    foreach ([['email' => ['bad']], ['email' => "test@example.invalid\r\nBcc: other@example.invalid"], ['consent' => ''], ['website' => 'spam']] as $invalid) {
        RateLimiter::clear($key);
        verify($controller->submit($requestFor(array_replace($valid, $invalid)))->getStatusCode() === 422, 'Invalid email, missing consent and honeypots must not subscribe.');
    }
    verify(Http::recorded()->isEmpty(), 'Rejected input must make no provider request.');
    RateLimiter::clear($key);
    verify($controller->submit($requestFor(array_replace($valid, ['submission_id' => (string) Str::uuid()])))->getStatusCode() === 419, 'A form token from another session must be rejected.');
    Http::fake(['https://listmonk.picologic.de/api/public/subscription' => Http::response(['data' => ['has_optin' => true]])]);
    RateLimiter::clear($key);
    $ids[] = $valid['submission_id'];
    $response = $controller->submit($requestFor($valid + ['list_uuids' => ['unrelated-list']]));
    verify($response->getStatusCode() === 200 && str_contains($response->getContent(), 'Eine neue Anmeldung wird erst nach'), 'Accepted submissions must require email confirmation in the success copy.');
    $sent = Http::recorded()->first()[0];
    verify($sent->url() === 'https://listmonk.picologic.de/api/public/subscription'
        && $sent->data() === ['email' => 'test@example.invalid', 'name' => '', 'list_uuids' => [config('newsletter.list_uuid')]], 'Only the configured Bollwerk list may receive the subscription.');
    $session->put('newsletter_submission_id', $valid['submission_id']);
    verify($controller->submit($requestFor($valid))->getStatusCode() === 409, 'A replay must not trigger another confirmation request.');
    verify(Http::recorded()->count() === 1, 'Replays must make no duplicate provider request.');
    Http::swap(new Illuminate\Http\Client\Factory);
    Http::preventStrayRequests();
    Http::fake(['https://listmonk.picologic.de/api/public/subscription' => Http::response('Unavailable', 503)]);
    $ids[] = $newId = (string) Str::uuid();
    $session->put('newsletter_submission_id', $newId);
    RateLimiter::clear($key);
    $response = $controller->submit($requestFor(array_replace($valid, ['submission_id' => $newId])));
    verify($response->getStatusCode() === 503 && ! str_contains($response->getContent(), '<h3>Bitte prüfe dein Postfach.</h3>'), 'Provider failures must not show a successful signup.');
    verify($controller->submit($requestFor(array_replace($valid, ['submission_id' => $newId])))->getStatusCode() === 409, 'Uncertain requests must not be retried automatically.');
    RateLimiter::clear($key);
    for ($i = 0; $i < 3; $i++) {
        $controller->submit($requestFor([]));
    }
    verify($controller->submit($requestFor([]))->getStatusCode() === 429, 'Repeated attempts must be rate limited.');
} finally {
    config(['newsletter.list_uuid' => $originalUuid]);
    RateLimiter::clear($key);
    foreach ($ids as $id) {
        Cache::forget('newsletter-submission:'.$id);
    }
    $session->flush();
    Http::swap(new Illuminate\Http\Client\Factory);
}
