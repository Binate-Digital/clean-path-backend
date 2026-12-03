<?php

namespace App\Support;

class ContactRouting
{
    /**
     * Map contact form subjects to department inbox addresses.
     */
    public static function emailForSubject(string $subject): string
    {
        $emails = config('services.cleanpathways.emails', []);

        return match ($subject) {
            'admissions', 'family' => $emails['admissions'] ?? 'admissions@cleanpathways.com',
            'volunteer' => $emails['admin'] ?? 'admin@cleanpathways.com',
            'donation' => $emails['treasurer'] ?? 'treasurer@cleanpathways.com',
            'director' => $emails['president'] ?? 'president@cleanpathways.com',
            default => $emails['default'] ?? 'admin@cleanpathways.com',
        };
    }
}
