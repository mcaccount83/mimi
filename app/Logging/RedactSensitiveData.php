<?php

namespace App\Logging;

use Illuminate\Log\Logger;
use Monolog\LogRecord;

class RedactSensitiveData
{
    public const KEYS = [
        'card_number', 'cvv', 'expiration_date',
        'password', 'password_confirmation', 'current_password',
        'g-recaptcha-response', '_token',
    ];

    public function __invoke(Logger $logger): void
    {
        $monolog = $logger->getLogger();

        if ($monolog instanceof \Monolog\Logger) {
            $monolog->pushProcessor(
                fn (LogRecord $record) => $record->with(context: $this->redact($record->context))
            );
        }
    }

    private function redact(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array($key, self::KEYS, true)) {
                $data[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $data[$key] = $this->redact($value);
            }
        }

        return $data;
    }
}
