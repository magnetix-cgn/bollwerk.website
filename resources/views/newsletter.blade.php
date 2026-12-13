@extends('layout')
@section('content')
<section class="page-head shell" lang="de"><p class="eyebrow">BOLLWERK NEWSLETTER</p><h1>DEINE NÄCHTE.<br><span>DEIN UPDATE.</span></h1><p class="hero-intro">Clubnächte, neue Termine und Neuigkeiten aus dem Bollwerk – direkt in dein Postfach.</p></section>
<section class="shell section contact-section" aria-labelledby="newsletter-title" lang="de">
    <div class="contact-grid">
        <div>
            <h2 id="newsletter-title">Bleib mit uns in Kontakt.</h2>
            <p>Trag dich für den Bollwerk-Newsletter ein. Du entscheidest, welche Nacht deine wird.</p>
            @if($formError)<p class="contact-feedback contact-error" role="alert">{{ $formError }}</p>@endif
            @if($submitted)<div class="contact-feedback" role="status"><h3>Bitte prüfe dein Postfach.</h3><p>Eine neue Anmeldung wird erst nach deinem Klick auf den Bestätigungslink aktiv. Schau auch im Spam-Ordner nach. Wenn du bereits angemeldet bist, bleibt dein Abo unverändert.</p></div>@endif
            @if(!$available)<div class="contact-feedback" role="status"><h3>Anmeldung bald möglich</h3><p>Die Newsletter-Anmeldung ist gerade nicht verfügbar. Bitte schau später noch einmal vorbei.</p></div>@endif
            <form class="contact-form newsletter-form" method="post" action="{{ \App\Support\Language::url('/newsletter') }}" @if(!$available) aria-describedby="newsletter-unavailable" @endif>
                @csrf
                <input type="hidden" name="submission_id" value="{{ session('newsletter_submission_id') }}">
                <div class="contact-trap" aria-hidden="true"><label for="newsletter-website">Website</label><input id="newsletter-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
                <fieldset @disabled(!$available)>
                    <legend class="contact-required" id="newsletter-unavailable">{{ $available ? 'E-Mail-Adresse und Einwilligung sind erforderlich.' : 'Das Formular ist vorübergehend deaktiviert. Es werden keine Anmeldedaten übermittelt.' }}</legend>
                    <div class="contact-field"><label for="newsletter-email">Deine E-Mail-Adresse</label><input id="newsletter-email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="du@beispiel.de" required></div>
                    <label class="newsletter-consent"><input type="checkbox" name="consent" required><span>Ich möchte den Bollwerk-Newsletter mit Informationen zu Veranstaltungen und Neuigkeiten aus dem Club per E-Mail erhalten. Ich kann mich jederzeit wieder abmelden.</span></label>
                    <button class="button primary" type="submit" @disabled(!$available)>{{ $available ? 'Für den Newsletter anmelden' : 'Anmeldung bald möglich' }}</button>
                </fieldset>
            </form>
            <p class="contact-privacy">Informationen zum Umgang mit personenbezogenen Daten:<br><a class="external-url" href="{{ url('/datenschutz') }}">{{ url('/datenschutz') }}</a></p>
        </div>
        <aside class="info-panel"><p class="eyebrow">SO FUNKTIONIERT'S</p><h2>Eintragen.<br>Bestätigen.<br>Dabei sein.</h2><ol class="newsletter-steps"><li><strong>E-Mail-Adresse eintragen</strong><br>Für Neuigkeiten und Veranstaltungstipps aus dem Bollwerk.</li><li><strong>Anmeldung bestätigen</strong><br>Nach der Anmeldung erhältst du eine E-Mail. Erst mit deinem Klick auf den Bestätigungslink wird dein Abo aktiv.</li><li><strong>Jederzeit abmelden</strong><br>Jeder Newsletter enthält einen Abmeldelink.</li></ol><p>Bis die Anmeldung verfügbar ist, findest du unsere bestätigten Termine im Programm.</p><a class="button outline" href="{{ \App\Support\Language::url('/programm') }}">Zum Programm</a></aside>
    </div>
</section>
@endsection
