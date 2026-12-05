<?php

// Run without Laravel's exception renderer so a rejected gate exits nonzero.
$root = dirname(__DIR__);
$legal = require $root.'/config/legal.php';
$errors = [];
$preview = count($argv) === 3 && $argv[1] === '--preview';
if (count($argv) !== 1 && !$preview) {
    fwrite(STDERR, "Usage: check-legal-release.php [--preview bollwerk.eventhacker.de]\n");
    exit(64);
}
if ($preview) {
    $approval = $legal['preview_approval'] ?? [];
    $seo = require $root.'/config/seo.php';
    if ($argv[2] !== 'bollwerk.eventhacker.de' || ($approval['host'] ?? '') !== $argv[2]
        || ($seo['base_url'] ?? '') !== 'https://bollwerk.eventhacker.de'
        || ($seo['indexable'] ?? true) !== false) {
        $errors[] = 'Preview release requires the exact nonindexable preview host.';
    }
    if (($approval['version'] ?? '') !== $legal['version'] || empty($approval['reference'])
        || !preg_match('/^[a-f0-9]{40}$/', $approval['reviewed_commit'] ?? '')) {
        $errors[] = 'Revision-bound operator preview approval is missing.';
    }
} else {
    if (($legal['approved'] ?? false) !== true || empty($legal['approval_reference'])) {
        $errors[] = 'Recorded final legal sign-off is missing.';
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
}
foreach (['terms' => 16, 'privacy' => 25] as $name => $count) {
    $path = $root.'/resources/content/legal/'.$name.'.de.json';
    $document = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    $status = $document['status'] ?? '';
    if (($preview ? !in_array($status, ['draft', 'approved'], true) : $status !== 'approved')
        || ($document['version'] ?? '') !== $legal['version']
        || array_column($document['sections'] ?? [], 'number') !== range(1, $count)) {
        $errors[] = $name.' '.$legal['version'].' is incomplete or unapproved for this release mode.';
    }
    if ($preview && !hash_equals($approval['documents_sha256'][$name] ?? '', hash_file('sha256', $path))) {
        $errors[] = $name.' differs from the operator-reviewed preview document.';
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
echo $preview ? "Reviewed legal preview gate passed.\n" : "Final legal release gate passed.\n";
