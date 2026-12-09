<?php
/* =========================================================
   MODAR — настройки на админ панела
   ---------------------------------------------------------
   Администраторите вече се пазят в базата данни (таблица admins).
   Вход по подразбиране:  admin  /  Modar@2026

   СМЕНИ ПАРОЛАТА преди сайтът да излезе онлайн:
   1) Отвори http://localhost:8080/modar/admin/hash.php
   2) Въведи новата парола и копирай генерирания код
   3) phpMyAdmin → база modar → таблица admins → Edit на реда
      → постави кода в колоната password_hash → Go
   4) ИЗТРИЙ файла hash.php
   ========================================================= */

if (!defined('MODAR_ADMIN')) { http_response_code(403); exit; }

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

const MAX_ATTEMPTS    = 5;      // грешни опита преди заключване
const LOCK_MINUTES    = 15;     // за колко минути се заключва
const SESSION_MINUTES = 60;     // автоматичен изход при неактивност

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
