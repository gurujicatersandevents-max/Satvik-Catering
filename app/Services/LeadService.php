<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

class LeadService
{
    /**
     * Store a contact or chef enquiry submission in local JSONL storage.
     */
    public function createContactLead(array $data): void
    {
        $this->appendRecord('enquiries.jsonl', [
            'first_name' => $data['fname'],
            'last_name' => $data['lname'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message'],
        ]);
    }

    /**
     * Store a newsletter subscription in local JSONL storage.
     */
    public function createNewsletterLead(string $email): void
    {
        $this->appendRecord('newsletter.jsonl', [
            'email' => $email,
        ]);
    }

    /**
     * Append a single JSON line with file locking.
     */
    private function appendRecord(string $file, array $fields): void
    {
        $allowed = ['enquiries.jsonl', 'newsletter.jsonl'];
        if (!in_array($file, $allowed, true)) {
            throw new RuntimeException('Invalid storage target.');
        }

        $configured = env('SATVIK_STORAGE_DIR');
        $dir = is_string($configured) && $configured !== '' ? $configured : storage_path();

        if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
            throw new RuntimeException('Storage is unavailable.');
        }

        $encoded = json_encode(
            ['received_at' => gmdate('c'), 'id' => bin2hex(random_bytes(8))] + $fields,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
        );

        if ($encoded === false) {
            throw new RuntimeException('Unable to encode submission.');
        }

        $path = $dir . DIRECTORY_SEPARATOR . $file;
        $oldMask = umask(0077);
        $stream = @fopen($path, 'ab');
        umask($oldMask);

        if ($stream === false) {
            throw new RuntimeException('Unable to open storage file.');
        }

        $line = $encoded . PHP_EOL;
        $locked = flock($stream, LOCK_EX);
        $written = $locked ? fwrite($stream, $line) : false;

        if ($locked) {
            fflush($stream);
            flock($stream, LOCK_UN);
        }

        fclose($stream);

        if ($written !== strlen($line)) {
            throw new RuntimeException('Unable to write submission.');
        }
    }
}
