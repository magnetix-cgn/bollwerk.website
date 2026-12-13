<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class NewsletterController
{
    public function show(Request $request)
    {
        return $this->form($request);
    }

    public function submit(Request $request)
    {
        abort_if(strlen($request->getContent()) > 4000, 413);
        $key = 'newsletter-rate:'.hash_hmac('sha256', (string) $request->ip(), config('app.key'));
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return $this->form($request, 'Bitte warte ein paar Minuten, bevor du es erneut versuchst.', 429);
        }
        RateLimiter::hit($key, 3600);
        if (! $this->available()) {
            return $this->form($request, 'Die Newsletter-Anmeldung ist gerade nicht verfügbar. Bitte schau später noch einmal vorbei.', 503);
        }
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email:rfc', 'max:254', 'not_regex:/[\x00-\x1F\x7F]/u'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'string', 'max:0'],
            'submission_id' => ['required', 'uuid'],
        ]);
        if ($validator->fails()) {
            return $this->form($request, 'Bitte gib eine gültige E-Mail-Adresse ein und stimme dem Empfang des Newsletters zu.', 422);
        }
        $reference = $request->input('submission_id');
        if ($reference !== $request->session()->get('newsletter_submission_id')) {
            return $this->form($request, 'Bitte lade das Formular neu und versuche es erneut.', 419);
        }
        if (! Cache::add('newsletter-submission:'.$reference, true, 3600)) {
            return $this->form($request, 'Diese Anmeldung wurde bereits verarbeitet. Bitte sende sie nicht erneut.', 409);
        }
        try {
            // Use only the native public subscription flow; never preconfirm a subscriber.
            $response = Http::connectTimeout(3)->timeout(15)->withoutRedirecting()->acceptJson()->post(
                'https://listmonk.picologic.de/api/public/subscription',
                ['email' => trim($request->input('email')), 'name' => '', 'list_uuids' => [config('newsletter.list_uuid')]],
            );
            if (! $response->successful() || ! is_bool($response->json('data.has_optin'))) {
                throw new \RuntimeException('Subscription not accepted.');
            }
        } catch (\Throwable $error) {
            // Never log addresses, provider responses, confirmation links or request bodies.
            Log::warning('Bollwerk newsletter request could not be confirmed.', ['reference' => $reference]);

            return $this->form($request, 'Deine Anmeldung konnte nicht bestätigt werden. Bitte sende sie nicht sofort erneut. Prüfe auch dein Postfach und den Spam-Ordner.', 503);
        }
        $request->session()->forget('newsletter_submission_id');

        return $this->form($request, null, 200, true);
    }

    private function available(): bool
    {
        return Str::isUuid(config('newsletter.list_uuid'));
    }

    private function form(Request $request, ?string $formError = null, int $status = 200, bool $submitted = false)
    {
        if (! $request->session()->has('newsletter_submission_id')) {
            $request->session()->put('newsletter_submission_id', (string) Str::uuid());
        }
        $available = $this->available();

        return response()->view('newsletter', compact('available', 'formError', 'submitted'), $status)
            ->header('Cache-Control', 'no-store, private');
    }
}
