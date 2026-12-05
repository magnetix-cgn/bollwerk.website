<?php

namespace App\Services;

use Symfony\Component\Process\Process;

class ContactMailer
{
    public function send(array $fields, string $reference): array
    {
        $root = config('contact.xvx_root');
        $process = new Process([$root.'/xvx-venv/bin/python', base_path('scripts/send-contact.py')], base_path());
        $process->setTimeout(40);
        $process->setInput(json_encode([
            'xvx_root' => $root,
            'recipients' => config('contact.recipients'),
            'sender' => config('contact.sender'),
            'fields' => $fields,
            'reference' => $reference,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
        try {
            $process->run();
            $result = json_decode($process->getOutput(), true);
            if ($process->isSuccessful() && is_array($result) && ($result['ok'] ?? false) === true) {
                return ['ok' => true, 'message_id' => $result['message_id'] ?? null];
            }
        } catch (\Exception $error) {
            // A timeout may happen after transport acceptance; never retry automatically.
        }

        return ['ok' => false];
    }
}
