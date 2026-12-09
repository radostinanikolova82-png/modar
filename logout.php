<?php
/* Изход на клиента от магазина */
require __DIR__ . '/includes/bootstrap.php';

unset($_SESSION['user_id']);
session_regenerate_id(true);
flash('success', 'Излезе успешно от профила си.');
redirect('index.php');
