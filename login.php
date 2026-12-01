<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$role = (string) ($_POST['role'] ?? '');

if ($username === '' || $password === '') {
    renderResultPage(
        'Giriş Hatası',
        'Eksik Bilgi',
        ['Kullanıcı adı ve şifre alanları boş bırakılamaz.'],
        false,
        'login.html',
        'Tekrar Dene'
    );
}

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare(
        'SELECT id, username, password_hash, role FROM users WHERE username = :username LIMIT 1'
    );
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        renderResultPage(
            'Giriş Hatası',
            'Oturum Açılamadı',
            ['Kullanıcı adı veya şifre hatalı.'],
            false,
            'login.html',
            'Tekrar Dene',
            'register.html',
            'Kayıt Ol'
        );
    }

    if ($role !== '' && $user['role'] !== $role) {
        renderResultPage(
            'Giriş Hatası',
            'Hesap Türü Uyuşmuyor',
            ['Seçilen hesap türü bu kullanıcı hesabıyla eşleşmiyor.'],
            false,
            'login.html',
            'Tekrar Dene'
        );
    }

    if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $updateStmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $updateStmt->execute([
            ':hash' => $newHash,
            ':id' => $user['id'],
        ]);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header('Location: index.html');
    exit;
} catch (PDOException $exception) {
    renderResultPage(
        'Veritabanı Hatası',
        'Bağlantı Kurulamadı',
        ['Veritabanına bağlanılamadı. db.php ayarlarını ve database.sql kurulumunu kontrol edin.'],
        false,
        'login.html',
        'Geri Dön'
    );
}
