<?php

namespace App\Http\Controllers;

use App\Services\ContactMailer;
use App\Support\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ContactController
{
    public function show(Request $request)
    {
        return $this->form($request);
    }

    public function submit(Request $request, ContactMailer $mailer)
    {
        $request->session()->forget('contact_sent');
        abort_if(strlen($request->getContent()) > 24000, 413);
        $key = 'contact-rate:'.hash_hmac('sha256', (string) $request->ip(), config('app.key'));
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return $this->form($request, [], [], __('Bitte warte ein paar Minuten, bevor du es erneut versuchst.'), 429);
        }
        RateLimiter::hit($key, 600);
        $singleLine = 'not_regex:/[\x00-\x1F\x7F]/u';
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100', $singleLine],
            'email' => ['required', 'string', 'email:rfc', 'max:254', $singleLine],
            'subject' => ['required', 'string', 'max:150', $singleLine],
            'message' => ['required', 'string', 'max:5000', 'not_regex:/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u'],
            'website' => ['nullable', 'string', 'max:0'],
            'submission_id' => ['required', 'uuid'],
        ]);
        if ($validator->fails()) {
            $errors = [];
            foreach (['name', 'email', 'subject', 'message'] as $field) {
                if ($validator->errors()->has($field)) {
                    $errors[$field] = __('Bitte prüfe dieses Feld.');
                }
            }

            return $this->form($request, $this->values($request), $errors, __('Bitte prüfe deine Angaben.'), 422);
        }
        if ($request->input('submission_id') !== $request->session()->get('contact_submission_id')) {
            return $this->form($request, $this->values($request), [], __('Bitte lade das Formular neu und versuche es erneut.'), 419);
        }
        $reference = $request->string('submission_id')->toString();
        if (! Cache::add('contact-submission:'.$reference, true, 3600)) {
            return $this->form($request, [], [], __('Diese Anfrage wurde bereits verarbeitet. Bitte sende sie nicht erneut.'), 409);
        }
        $result = $mailer->send($this->values($request), $reference);
        Log::channel('contact')->info('Contact form submission result.', ['reference' => $reference, 'accepted' => $result['ok'], 'message_id' => $result['message_id'] ?? null]);
        if (! $result['ok']) {
            return $this->form($request, $this->values($request), [], __('Der Versand konnte nicht bestätigt werden. Bitte sende die Nachricht nicht sofort erneut. Nutze bei Bedarf den E-Mail-Kontakt unten.'), 503);
        }
        $request->session()->forget('contact_submission_id');
        $request->session()->flash('contact_sent', true);

        return redirect(Language::url('/kontakt').'#kontaktformular', 303);
    }

    private function values(Request $request): array
    {
        $values = [];
        foreach (['name' => 100, 'email' => 254, 'subject' => 150, 'message' => 5000] as $field => $limit) {
            $value = $request->input($field);
            $values[$field] = is_string($value) ? mb_substr($value, 0, $limit) : '';
        }

        return $values;
    }

    private function form(Request $request, array $values = [], array $fieldErrors = [], ?string $formError = null, int $status = 200)
    {
        if (! $request->session()->has('contact_submission_id')) {
            $request->session()->put('contact_submission_id', (string) Str::uuid());
        }

        return response()->view('contact', compact('values', 'fieldErrors', 'formError'), $status)
            ->header('Cache-Control', 'no-store, private');
    }
}
