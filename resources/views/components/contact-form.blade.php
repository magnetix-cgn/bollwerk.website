<section class="shell section contact-section" id="kontaktformular" aria-labelledby="contact-title">
    <div class="section-heading"><div><p class="eyebrow">{{ __('IN KONTAKT BLEIBEN') }}</p><h2 id="contact-title">{{ __('Schreib uns.') }}</h2></div><p>{{ __('Fragen zum Club oder eine Idee für dein Event? Wir freuen uns auf deine Nachricht.') }}</p></div>
    <div class="contact-grid">
        <div>
            @if(session('contact_sent'))<div class="contact-feedback" role="status"><h3>{{ __('Danke für deine Nachricht!') }}</h3><p>{{ __('Deine Nachricht wurde zum Versand angenommen. Wir melden uns über deine E-Mail-Adresse.') }}</p></div>@endif
            @if($formError ?? null)<p class="contact-feedback contact-error" role="alert">{{ $formError }}</p>@endif
            <form class="contact-form" method="post" action="{{ \App\Support\Language::url('/kontakt') }}#kontaktformular">
                @csrf
                <input type="hidden" name="submission_id" value="{{ session('contact_submission_id') }}">
                <p class="contact-required">{{ __('Alle Felder sind Pflichtfelder.') }}</p>
                @foreach(['name' => ['Dein Name', 'text', 100, 'name'], 'email' => ['Deine E-Mail-Adresse', 'email', 254, 'email'], 'subject' => ['Betreff', 'text', 150, 'off']] as $field => [$label, $type, $limit, $autocomplete])
                <div class="contact-field"><label for="contact-{{ $field }}">{{ __($label) }}</label><input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" maxlength="{{ $limit }}" autocomplete="{{ $autocomplete }}" value="{{ $values[$field] ?? '' }}" required @if(isset($fieldErrors[$field])) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @endif>@if(isset($fieldErrors[$field]))<p class="contact-field-error" id="contact-{{ $field }}-error">{{ $fieldErrors[$field] }}</p>@endif</div>
                @endforeach
                <div class="contact-field"><label for="contact-message">{{ __('Deine Nachricht') }}</label><textarea id="contact-message" name="message" rows="7" maxlength="5000" required @if(isset($fieldErrors['message'])) aria-invalid="true" aria-describedby="contact-message-error" @endif>{{ $values['message'] ?? '' }}</textarea>@if(isset($fieldErrors['message']))<p class="contact-field-error" id="contact-message-error">{{ $fieldErrors['message'] }}</p>@endif</div>
                <div class="contact-trap" aria-hidden="true"><label for="contact-website">Website</label><input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <p class="contact-privacy">{{ __('Wir verwenden deine Angaben, um deine Anfrage zu bearbeiten. Die Nachricht geht an Bollwerk und die technische Betreuung durch Eventhacker c/o picologic GmbH; der bestehende Mailweg enthält eine Audit-Kopie an ceo@htki.de. Bitte sende keine sensiblen Daten.') }} <a href="{{ \App\Support\Language::url('/datenschutz#datenschutz-8') }}">{{ __('Datenschutzhinweise zur Kontaktaufnahme') }}</a></p>
                <button class="button primary" type="submit">{{ __('Nachricht senden') }}</button>
            </form>
        </div>
        <aside class="info-panel contact-direct"><h3>{{ __('Lieber direkt per E-Mail?') }}</h3><p>{{ __('Bollwerk') }}</p><a href="mailto:info@bollwerk-club.de">info@bollwerk-club.de</a><p>{{ __('Eventhacker · technische Betreuung') }}</p><a href="mailto:magnetix@eventhacker.de">magnetix@eventhacker.de</a><p class="source-note">{{ __('Bei Fragen zu einem bestimmten Event hilft dir auch die Quelle auf der Veranstaltungsseite.') }}</p></aside>
    </div>
</section>
