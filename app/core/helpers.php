<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function studentFullName(array $student): string
{
    $parts = [
        $student['first_name'] ?? '',
        $student['middle_name'] ?? '',
        $student['last_name'] ?? '',
        $student['suffix'] ?? '',
    ];

    return implode(' ', array_filter($parts, static fn (mixed $part): bool => $part !== '' && $part !== null));
}
