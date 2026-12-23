<?php
/* =========================================================
   MODAR — зареждане на .env файла
   Чете KEY=VALUE редове от .env в главната папка на проекта.
   ========================================================= */

function load_env(string $path): void
{
    if (!is_readable($path)) {
        http_response_code(500);
        exit('Липсва файлът .env — копирай .env.example като .env и го попълни.');
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));

        // махаме кавичките около стойността, ако има
        if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && $value[-1] === $value[0]) {
            $value = substr($value, 1, -1);
        }

        $_ENV[$key] = $value;
    }
}

function env(string $key, ?string $default = null): ?string
{
    return $_ENV[$key] ?? (getenv($key) !== false ? getenv($key) : $default);
}
