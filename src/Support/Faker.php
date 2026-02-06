<?php

declare(strict_types=1);

namespace Walu\Support;

use DateTimeImmutable;

final class Faker
{
    private array $firstNames = [
        'Ava', 'Liam', 'Noah', 'Mia', 'Ethan', 'Emma', 'Sophia', 'Lucas', 'Oliver', 'Isla',
        'James', 'Amelia', 'Benjamin', 'Charlotte', 'Elijah', 'Harper', 'Henry', 'Evelyn',
    ];

    private array $lastNames = [
        'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis',
        'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson',
    ];

    private array $domains = [
        'example.com', 'mail.com', 'test.dev', 'demo.local', 'site.io', 'app.dev',
    ];

    private array $companySuffix = [
        'Inc', 'LLC', 'Group', 'Labs', 'Studio', 'Holdings', 'Partners',
    ];

    private array $streetNames = [
        'Maple', 'Oak', 'Cedar', 'Pine', 'Elm', 'Main', 'Park', 'Hill', 'Sunset', 'River',
    ];

    private array $cities = [
        'Springfield', 'Riverside', 'Greenville', 'Madison', 'Georgetown', 'Arlington',
        'Franklin', 'Fairview', 'Salem', 'Ashland',
    ];

    private array $states = [
        'CA', 'NY', 'TX', 'FL', 'WA', 'IL', 'PA', 'OH', 'MI', 'AZ',
    ];

    private array $words = [
        'bright', 'river', 'stone', 'forest', 'quiet', 'ember', 'atlas', 'silver', 'gold',
        'horizon', 'crystal', 'motion', 'cloud', 'north', 'south', 'echo', 'nova', 'lumen',
        'terra', 'axis', 'drift', 'bloom', 'forge', 'pulse', 'spark', 'summit', 'vivid',
    ];

    public function seed(int $seed): void
    {
        mt_srand($seed);
    }

    public function firstName(): string
    {
        return $this->pick($this->firstNames);
    }

    public function lastName(): string
    {
        return $this->pick($this->lastNames);
    }

    public function name(): string
    {
        return $this->firstName() . ' ' . $this->lastName();
    }

    public function userName(): string
    {
        $base = $this->slug($this->firstName() . $this->lastName());
        return $base . (string) $this->numberBetween(1, 99);
    }

    public function email(): string
    {
        $base = $this->slug($this->firstName() . '.' . $this->lastName());
        return $base . '@' . $this->pick($this->domains);
    }

    public function company(): string
    {
        return $this->lastName() . ' ' . $this->pick($this->companySuffix);
    }

    public function phoneNumber(): string
    {
        return sprintf('(%d) %d-%04d', $this->numberBetween(200, 999), $this->numberBetween(200, 999), $this->numberBetween(0, 9999));
    }

    public function streetAddress(): string
    {
        return $this->numberBetween(100, 9999) . ' ' . $this->pick($this->streetNames) . ' St';
    }

    public function city(): string
    {
        return $this->pick($this->cities);
    }

    public function state(): string
    {
        return $this->pick($this->states);
    }

    public function postcode(): string
    {
        return (string) $this->numberBetween(10000, 99999);
    }

    public function address(): string
    {
        return $this->streetAddress() . ', ' . $this->city() . ', ' . $this->state() . ' ' . $this->postcode();
    }

    public function word(): string
    {
        return $this->pick($this->words);
    }

    /**
     * @return string[]
     */
    public function words(int $count = 3): array
    {
        $count = max(1, $count);
        $list = [];
        for ($i = 0; $i < $count; $i++) {
            $list[] = $this->word();
        }
        return $list;
    }

    public function sentence(int $words = 6): string
    {
        $parts = $this->words($words);
        $parts[0] = ucfirst($parts[0]);
        return implode(' ', $parts) . '.';
    }

    public function paragraph(int $sentences = 3): string
    {
        $sentences = max(1, $sentences);
        $list = [];
        for ($i = 0; $i < $sentences; $i++) {
            $list[] = $this->sentence($this->numberBetween(4, 9));
        }
        return implode(' ', $list);
    }

    public function text(int $maxNbChars = 200): string
    {
        $maxNbChars = max(20, $maxNbChars);
        $text = '';
        while (mb_strlen($text) < $maxNbChars) {
            $text .= ($text !== '' ? ' ' : '') . $this->paragraph($this->numberBetween(2, 4));
        }

        return mb_substr($text, 0, $maxNbChars);
    }

    public function numberBetween(int $min = 0, int $max = 100): int
    {
        return mt_rand($min, $max);
    }

    public function randomElement(array $items): mixed
    {
        if ($items === []) {
            return null;
        }

        $index = mt_rand(0, count($items) - 1);
        return $items[$index];
    }

    public function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        $hex = bin2hex($data);

        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20)
        );
    }

    public function boolean(int $chance = 50): bool
    {
        $chance = max(0, min(100, $chance));
        return mt_rand(1, 100) <= $chance;
    }

    public function dateTimeBetween(string $start = '-1 year', string $end = 'now'): DateTimeImmutable
    {
        $startTime = strtotime($start) ?: time() - 31536000;
        $endTime = strtotime($end) ?: time();
        if ($endTime < $startTime) {
            [$startTime, $endTime] = [$endTime, $startTime];
        }

        $timestamp = mt_rand($startTime, $endTime);
        return (new DateTimeImmutable())->setTimestamp($timestamp);
    }

    public function date(string $format = 'Y-m-d', string $start = '-1 year', string $end = 'now'): string
    {
        return $this->dateTimeBetween($start, $end)->format($format);
    }

    public function time(string $format = 'H:i:s'): string
    {
        return (new DateTimeImmutable())->format($format);
    }

    public function url(): string
    {
        return 'https://www.' . $this->pick($this->domains);
    }

    public function ipv4(): string
    {
        return sprintf('%d.%d.%d.%d', $this->numberBetween(1, 255), $this->numberBetween(0, 255), $this->numberBetween(0, 255), $this->numberBetween(1, 254));
    }

    private function pick(array $items): string
    {
        return (string) $items[mt_rand(0, count($items) - 1)];
    }

    private function slug(string $value): string
    {
        $value = strtolower($value);
        $value = preg_replace('/[^a-z0-9]+/i', '.', $value) ?? $value;
        return trim($value, '.');
    }
}
