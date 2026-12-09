<?php
/* Общи помощни функции за админ панела */
$LOGIN_ICONS = [
    'google' => '<svg viewBox="0 0 24 24"><path fill="#4285F4" d="M23 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.2a5.3 5.3 0 01-2.3 3.5v2.9h3.7c2.2-2 3.4-5 3.4-8.5z"/><path fill="#34A853" d="M12 23.5c3.1 0 5.7-1 7.6-2.8l-3.7-2.9c-1 .7-2.3 1.1-3.9 1.1-3 0-5.5-2-6.4-4.7H1.8v3A11.5 11.5 0 0012 23.5z"/><path fill="#FBBC05" d="M5.6 14.2a6.9 6.9 0 010-4.4v-3H1.8a11.5 11.5 0 000 10.4l3.8-3z"/><path fill="#EA4335" d="M12 5c1.7 0 3.2.6 4.4 1.7l3.3-3.3A11.5 11.5 0 001.8 6.8l3.8 3C6.5 7 9 5 12 5z"/></svg>',
    'facebook' => '<svg viewBox="0 0 24 24"><path fill="#1877F2" d="M24 12a12 12 0 10-13.9 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0024 12z"/></svg>',
    'email' => '<svg viewBox="0 0 24 24" style="stroke:#827c73;fill:none;stroke-width:1.8"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg>',
    'apple' => '<svg viewBox="0 0 24 24"><path fill="#000" d="M16.4 12.6c0-2.6 2.1-3.8 2.2-3.9-1.2-1.8-3.1-2-3.7-2-1.6-.2-3.1.9-3.9.9-.8 0-2-.9-3.4-.9-1.7 0-3.3 1-4.2 2.6-1.8 3.1-.5 7.7 1.3 10.2.9 1.2 1.9 2.6 3.2 2.6 1.3-.1 1.8-.8 3.3-.8 1.6 0 2 .8 3.4.8 1.4 0 2.3-1.3 3.1-2.5 1-1.4 1.4-2.8 1.4-2.9 0 0-2.7-1-2.7-4.1zM13.9 4.9c.7-.9 1.2-2 1.1-3.2-1 0-2.3.7-3 1.6-.7.8-1.2 2-1.1 3.1 1.1.1 2.3-.6 3-1.5z"/></svg>',
];

const LOGIN_LABELS = ['google' => 'Google', 'facebook' => 'Facebook', 'email' => 'Email', 'apple' => 'Apple'];

const ORDER_STATUS = [
    'new'        => ['Нова', 's-blue'],
    'processing' => ['Обработва се', 's-amber'],
    'shipped'    => ['Изпратена', 's-grey'],
    'delivered'  => ['Доставена', 's-green'],
    'cancelled'  => ['Отказана', 's-red'],
];

function login_tag(string $provider): string
{
    global $LOGIN_ICONS;
    return '<span class="login-tag">' . ($LOGIN_ICONS[$provider] ?? '') . ' ' . e(LOGIN_LABELS[$provider] ?? $provider) . '</span>';
}

function money($v): string
{
    return number_format((float)$v, 2, ',', ' ') . ' €';
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $out = '';
    foreach (array_slice($parts, 0, 2) as $p) { $out .= mb_substr($p, 0, 1); }
    return mb_strtoupper($out ?: '?');
}

function avatar(?string $url, string $name): string
{
    return $url
        ? '<img class="avatar" src="' . e($url) . '" alt="" referrerpolicy="no-referrer" style="object-fit:cover">'
        : '<span class="avatar">' . e(initials($name)) . '</span>';
}

function pct(int $part, int $total): string
{
    return $total > 0 ? round($part * 100 / $total) . '%' : '0%';
}

/** Брой клиенти по начин на вход */
function login_counts(): array
{
    $c = ['google' => 0, 'facebook' => 0, 'email' => 0, 'apple' => 0];
    foreach (db()->query('SELECT provider, COUNT(*) n FROM users GROUP BY provider') as $r) {
        $c[$r['provider']] = (int)$r['n'];
    }
    return $c;
}
