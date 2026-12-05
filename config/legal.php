<?php

return [
    'version' => '1.2',
    'date' => '5. Dezember 2026',
    // Keep the draft out of a production release until the source gate is met.
    'approved' => false,
    'approval_reference' => null,
    // Editorial completion does not attest business facts or legal approval.
    'verified' => [
        'club_company' => false,
        'club_contact' => false,
        'hosting_retention' => false,
        'controller_processor_dpa' => false,
        'external_integrations' => false,
        'ticket_payment' => false,
        'media_dpo_surveillance' => false,
        'terms_operational_policies' => false,
    ],
    'club' => [
        'name' => 'RE Ring Event GmbH',
        'street' => 'Hohenzollernring 89–93',
        'city' => '50672 Köln',
        // These source-draft details still require independent confirmation.
        'director' => 'Gesa Schmidt',
        'register' => 'Amtsgericht Köln, HRB 111301',
        'privacy_email' => null,
        'contact_email' => null,
    ],
    'website' => [
        'name' => 'Eventhacker c/o picologic GmbH',
        'street' => 'Weyertal 5',
        'city' => '50937 Köln',
        'director' => 'Thiemo Komischke',
        'register' => 'Amtsgericht Koblenz, HRB 25213',
        'vat_id' => 'DE306762774',
        'contact_email' => 'info@picologic.de',
        'phone' => '0221 66942877',
        'url' => 'https://picologic.de',
        'event_data_url' => 'https://eventradar.eventhacker.de',
    ],
];
