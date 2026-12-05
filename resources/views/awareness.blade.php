@extends('layout')
@section('content')
@if(app()->getLocale() !== 'de')
<div class="shell"><p class="notice">{{ __('Der Awareness-Text ist derzeit auf Deutsch verfügbar.') }}</p></div>
@endif
<div lang="de" class="awareness-content">
<section class="page-head shell">
    <p class="eyebrow">Awareness &amp; Code of Conduct</p>
    <h1>BOLLWERK CARE</h1>
    <p>Respect. Diversity. Consent. Together.</p>
</section>
<div class="shell section awareness-prose prose">
    <p>Musik verbindet Menschen. Das Bollwerk soll ein Ort sein, an dem Menschen unabhängig von ihrer Herkunft, ihrer Identität, ihrer sexuellen Orientierung, ihrem Geschlecht, ihrer Religion oder einer Behinderung gemeinsam feiern können.</p>
    <p>Wir möchten einen möglichst sicheren Raum schaffen, in dem sich alle Menschen willkommen und respektiert fühlen. Dafür brauchen wir eure Unterstützung.</p>

    <section aria-labelledby="respect">
        <h2 id="respect">01 – RESPECT EACH OTHER</h2>
        <p>Rassismus, Sexismus, Homophobie, Transfeindlichkeit, Antisemitismus, Ableismus sowie andere Formen von Diskriminierung, Belästigung und Gewalt werden bei uns nicht toleriert.</p>
        <p>Respektiert die persönlichen Grenzen anderer Menschen und achtet aufeinander.</p>
    </section>
    <section aria-labelledby="consent">
        <h2 id="consent">02 – ONLY YES MEANS YES</h2>
        <p>Körperkontakt und sexuelle Annäherung setzen eine freiwillige und eindeutige Zustimmung voraus.</p>
        <p>Schweigen, Unsicherheit, Kleidung oder Flirten sind keine Zustimmung. Eine Zustimmung kann jederzeit zurückgezogen werden.</p>
    </section>
    <section aria-labelledby="care">
        <h2 id="care">03 – TAKE CARE OF EACH OTHER</h2>
        <p>Achtet auf eure Mitmenschen. Wenn jemand Hilfe benötigt oder sich offensichtlich unwohl fühlt, bietet Unterstützung an oder informiert unser Team.</p>
        <p>Schaut nicht weg, wenn Grenzen überschritten werden. Bringt euch dabei nicht selbst in Gefahr.</p>
    </section>
    <section aria-labelledby="privacy">
        <h2 id="privacy">04 – RESPECT PRIVACY</h2>
        <p>Fotografiert und filmt andere Menschen nicht ohne deren Zustimmung.</p>
        <p>Respektiert die Privatsphäre unserer Gäste und beachtet die veranstaltungsspezifischen Foto- und Videoregeln.</p>
        <p>Die Tanzfläche ist ein Ort zum Feiern und kein Raum für unerwünschte Aufnahmen.</p>
    </section>
    <section aria-labelledby="drink">
        <h2 id="drink">05 – WATCH YOUR DRINK</h2>
        <p>Behaltet eure Getränke im Blick und achtet aufeinander.</p>
        <p>Wenn ihr vermutet, dass jemandem unbemerkt eine Substanz verabreicht wurde, informiert sofort unser Personal.</p>
        <p>Betroffene tragen niemals die Verantwortung für einen solchen Übergriff.</p>
    </section>
    <section aria-labelledby="ghb-gbl">
        <h2 id="ghb-gbl">06 – NO GHB / GBL</h2>
        <p>Der Besitz und Konsum von GHB und GBL wird bei unseren Veranstaltungen nicht toleriert.</p>
        <p>Bei Verdacht auf eine Überdosierung oder einen medizinischen Notfall wird unverzüglich der Rettungsdienst verständigt.</p>
        <p>Die Gesundheit und Sicherheit aller Beteiligten haben Vorrang. Niemand soll aus Angst vor Konsequenzen auf medizinische Hilfe verzichten.</p>
    </section>
    <section aria-labelledby="limits">
        <h2 id="limits">07 – KNOW YOUR LIMITS</h2>
        <p>Achtet auf euren Körper und eure persönlichen Grenzen. Trinkt ausreichend Wasser, macht Pausen und unterstützt euch gegenseitig.</p>
        <p>Auch beim Feiern gilt: Niemand muss sich für seine Grenzen rechtfertigen.</p>
    </section>

    <section class="awareness-concept" aria-labelledby="concept">
        <h2 id="concept">Unser Awareness-Konzept</h2>
        <h3>Anlaufstellen</h3>
        <p>Wenn du dich bedrängt, bedroht, diskriminiert oder unwohl fühlst, kannst du dich jederzeit an folgende Personen wenden:</p>
        <ul>
            <li>Barpersonal</li>
            <li>Security</li>
            <li>Garderobenpersonal</li>
            <li>Veranstaltungsleitung</li>
            <li>Awareness-Team, sofern vor Ort</li>
        </ul>
        <p>Du musst keinen Vorfall beweisen, um Unterstützung zu erhalten.</p>

        <h3>Unterstützung und Rückzug</h3>
        <p>Unser Ziel ist es, dir entsprechend deinen Bedürfnissen Unterstützung anzubieten. Dazu können ein geschützter Rückzugsbereich, ein vertrauliches Gespräch, die Kontaktaufnahme zu Freund*innen oder die Vermittlung professioneller Hilfe gehören.</p>
        <p>Wir nehmen deine Wahrnehmung ernst und beziehen dich in die Entscheidung über weitere Schritte ein.</p>

        <h3>Vertraulichkeit</h3>
        <p>Wir behandeln Meldungen so vertraulich wie möglich. Persönliche Informationen werden nur weitergegeben, soweit dies notwendig und zulässig ist.</p>
        <p>Bei akuten Gefahren oder medizinischen Notfällen können unmittelbare Schutzmaßnahmen erforderlich sein.</p>

        <h3>Hausrecht</h3>
        <p>Grenzüberschreitendes Verhalten kann zum sofortigen Ausschluss von der Veranstaltung und zu einem längerfristigen Hausverbot führen.</p>
        <p>Die Veranstaltungs- und Clubleitung entscheidet unter Berücksichtigung der konkreten Situation und der Sicherheit aller Beteiligten.</p>

        <h3>Feedback</h3>
        <p>Awareness ist ein kontinuierlicher Prozess. Wir möchten aus Erfahrungen lernen und unsere Strukturen gemeinsam verbessern.</p>
        <p>Auch nach einer Veranstaltung sollen Gäste die Möglichkeit haben, Vorfälle zu melden oder uns Rückmeldungen zu geben.</p>
    </section>
    <div class="awareness-closing">
        <p>WE DANCE TOGETHER.<br>WE RESPECT EACH OTHER.<br>WE TAKE CARE OF EACH OTHER.</p>
        <p>BOLLWERK COLOGNE</p>
    </div>
</div>
</div>
@endsection
