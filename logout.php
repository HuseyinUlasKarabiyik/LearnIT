<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

startAppSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$csrfToken = $_POST['csrf_token'] ?? null;
if (!verifyCsrfToken(is_string($csrfToken) ? $csrfToken : null)) {
    setFlash('error', 'Geçersiz çıkış isteği.');
    header('Location: index.php');
    exit;
}

logoutUser();
setFlash('success', 'Oturumunuz güvenli bir şekilde kapatıldı.');

header('Location: index.php');
exit;
