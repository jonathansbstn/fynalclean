<?php

use App\Models\Setting;

/**
 * Format a number as currency using the shop's configured currency symbol.
 */
function money(int|float $amount): string
{
    $symbol = Setting::get('currency', 'Rp ');
    return $symbol . number_format((float) $amount, 0, ',', '.');
}

/**
 * Get a setting value (with default fallback).
 */
function setting(string $key, ?string $default = null): string
{
    return Setting::get($key, $default ?? 'Fynal Clean');
}

/**
 * Today's date string (YYYY-MM-DD).
 */
function todayStr(): string
{
    return now()->toDateString();
}

/**
 * Escape HTML for output.
 */
function e_html(string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Human-readable label for a payment method.
 */
function payLabel(string $method): string
{
    return ['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'][$method] ?? $method;
}
