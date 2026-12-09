<?php
/* Помощни функции за правните страници (поверителност, общи условия) */

/** Данните на магазина като редове „Етикет: стойност“ — празните полета не се показват */
function shop_identity_html(): string
{
    $rows = [
        'Търговец'            => SHOP_COMPANY,
        'ЕИК'                 => SHOP_EIK,
        'Адрес на управление' => SHOP_ADDRESS,
        'Имейл'               => SHOP_EMAIL,
        'Телефон'             => SHOP_PHONE,
    ];
    $out = '<ul class="legal__facts">';
    foreach ($rows as $label => $value) {
        if ($value === '') { continue; }
        $v = $label === 'Имейл' ? '<a href="mailto:' . e($value) . '">' . e($value) . '</a>' : e($value);
        $out .= '<li><span>' . e($label) . '</span><b>' . $v . '</b></li>';
    }
    return $out . '</ul>';
}

/** Код за потвърждение, напр. DEL-7K2Q9XPA */
function deletion_code(): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 8; $i++) { $code .= $alphabet[random_int(0, strlen($alphabet) - 1)]; }
    return 'DEL-' . $code;
}

/**
 * Изтрива клиент и личните му данни. Поръчките остават (законово задължение за
 * счетоводство), но се откачат от профила. Връща true, ако е имало какво да се изтрие.
 */
function delete_customer(int $userId): bool
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        // поръчките остават без връзка към профила (ON DELETE SET NULL), а останалото се трие каскадно
        $st = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $st->execute([$userId]);
        $deleted = $st->rowCount() > 0;
        $pdo->commit();
        return $deleted;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function record_deletion(string $source, ?string $providerId, bool $found): string
{
    $code = deletion_code();
    db()->prepare('INSERT INTO data_deletion_requests (confirmation_code, source, provider_id_hash, status) VALUES (?, ?, ?, ?)')
        ->execute([$code, $source, $providerId !== null ? hash('sha256', $providerId) : null, $found ? 'completed' : 'not_found']);
    return $code;
}
