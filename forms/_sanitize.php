<?php
declare(strict_types=1);
/**
 * Shared input sanitization and validation helpers for St. Francis PHP forms.
 */

function sfCleanText(?string $value, int $maxLength = 500, bool $preserveNewlines = false): string {
    $clean = (string) ($value ?? '');
    $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $clean) ?? '';
    $clean = strip_tags($clean);
    if ($preserveNewlines) {
        $clean = str_replace(["\r\n", "\r"], "\n", $clean);
        $clean = preg_replace('/[ \t]{2,}/', ' ', $clean) ?? $clean;
    } else {
        $clean = preg_replace('/\s+/u', ' ', $clean) ?? $clean;
    }
    $clean = trim($clean);
    return function_exists('mb_substr') ? mb_substr($clean, 0, $maxLength, 'UTF-8') : substr($clean, 0, $maxLength);
}

function sfCleanEmail(?string $value): string {
    $email = strtolower(sfCleanText($value, 180, false));
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
}

function sfCleanPhone(?string $value): string {
    $phone = sfCleanText($value, 30, false);
    return preg_replace('/[^\d\s+\-()]/', '', $phone) ?? '';
}

function sfIsValidName(string $name): bool {
    return (bool) preg_match('/^[\p{L}\s\'.-]{2,120}$/u', $name);
}

function sfIsValidPhone(string $phone): bool {
    if ($phone === '') return false;
    $digits = preg_replace('/\D/', '', $phone) ?? '';
    return strlen($digits) >= 7 && strlen($digits) <= 15;
}
