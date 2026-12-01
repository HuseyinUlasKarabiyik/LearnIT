<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$username = trim((string) ($_POST['username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
$role = (string) ($_POST['role'] ?? 'student');

$errors = [];

if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
    $errors[] = 'Kullanıcı adı 3 ile 50 karakter arasında olmalıdır.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
    $errors[] = 'Geçerli bir e-posta adresi giriniz.';
}

if (mb_strlen($password) < 6) {
    $errors[] = 'Şifre en az 6 karakter olmalıdır.';
}

if ($password !== $passwordConfirm) {
    $errors[] = 'Girilen şifreler birbiriyle eşleşmiyor.';
}

if (!in_array($role, ['student', 'instructor'], true)) {
    $errors[] = 'Geçersiz hesap türü seçildi.';
}

if ($errors !== []) {
    renderResultPage(
        'Kayıt Hatası',
        'Kayıt Tamamlanamadı',
        $errors,
        false,
        'register.html',
        'Tekrar Dene',
        'index.html',
        'Ana Sayfa'
    );
}

try {
    $pdo = getDbConnection();

    $checkStmt = $pdo->prepare(
        'SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1'
    );
    $checkStmt->execute([
        ':username' => $username,
        ':email' => $email,
    ]);

    if ($checkStmt->fetch()) {
        renderResultPage(
            'Kayıt Hatası',
            'Kullanıcı Zaten Mevcut',
            ['Bu kullanıcı adı veya e-posta adresi zaten kayıtlı.'],
            false,
            'register.html',
            'Geri Dön',
            'login.html',
            'Giriş Yap'
        );
    }

    // Şifre veritabanına düz metin olarak değil, PHP password_hash() ile güvenli şekilde kaydedilir.
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)'
    );
    $insertStmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $passwordHash,
        ':role' => $role,
    ]);

    renderResultPage(
        'Kayıt Başarılı',
        'Hesabınız Oluşturuldu',
        ['Kaydınız başarıyla tamamlandı ve şifreniz güvenli şekilde hashlenerek veritabanına eklendi.'],
        true,
        'login.html',
        'Giriş Yap',
        'index.html',
        'Ana Sayfa'
    );
} catch (PDOException $exception) {
    renderResultPage(
        'Veritabanı Hatası',
        'Kayıt Sırasında Hata Oluştu',
        ['Veritabanı bağlantısı veya sorgusu başarısız oldu. database.sql dosyasını içe aktardığınızdan emin olun.'],
        false,
        'register.html',
        'Geri Dön'
    );
}
