<?php

// Run without Laravel's exception renderer so a rejected gate exits nonzero.
$root = dirname(__DIR__);
$legal = require $root.'/config/legal.php';
$errors = [];
if (($legal['approved'] ?? false) !== true || empty($legal['approval_reference'])) {
    $errors[] = 'Recorded legal sign-off is missing.';
}
foreach (['club_company', 'club_contact', 'hosting_retention', 'controller_processor_dpa',
    'external_integrations', 'ticket_payment', 'media_dpo_surveillance', 'terms_operational_policies'] as $fact) {
    if (($legal['verified'][$fact] ?? false) !== true) {
        $errors[] = 'Business/legal confirmation is missing: '.$fact.'.';
    }
}
foreach (['contact_email', 'privacy_email'] as $field) {
    if (!filter_var($legal['club'][$field] ?? '', FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Confirmed club '.$field.' is missing.';
    }
}
foreach (['terms' => 16, 'privacy' => 25] as $name => $count) {
    $document = json_decode(file_get_contents($root.'/resources/content/legal/'.$name.'.de.json'), true, 512, JSON_THROW_ON_ERROR);
    if (($document['status'] ?? '') !== 'approved' || ($document['version'] ?? '') !== $legal['version']
        || array_column($document['sections'] ?? [], 'number') !== range(1, $count)) {
        $errors[] = $name.' '.$legal['version'].' is incomplete or unapproved.';
    }
    foreach ($document['sections'] ?? [] as $section) {
        if (preg_match('/\[[^\]]*(?:ergänzen|bestätigen|Prüfung)[^\]]*\]/ui', $section['body'])) {
            $errors[] = $name.' contains unresolved source placeholders.';
            break;
        }
    }
}
if ($errors) {
    fwrite(STDERR, "LEGAL RELEASE HOLD\n".implode("\n", $errors)."\n");
    exit(1);
}
echo "Legal release gate passed.\n";
