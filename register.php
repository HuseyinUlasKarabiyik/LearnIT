<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

startAppSession();

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';
$email = '';
$role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
    $role = (string) ($_POST['role'] ?? 'student');
    $csrfToken = $_POST['csrf_token'] ?? null;

    if (!verifyCsrfToken(is_string($csrfToken) ? $csrfToken : null)) {
        $errors[] = 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.';
    }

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

    if ($errors === []) {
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
                $errors[] = 'Bu kullanıcı adı veya e-posta adresi zaten kayıtlı.';
            } else {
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

                setFlash('success', 'Kaydınız başarıyla oluşturuldu. Şimdi giriş yapabilirsiniz.');
                header('Location: login.php');
                exit;
            }
        } catch (PDOException $exception) {
            $errors[] = 'Veritabanı bağlantısı veya sorgusu başarısız oldu. database.sql dosyasını içe aktardığınızdan emin olun.';
        }
    }
}

$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kayıt Ol - LearnIT</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <?php renderHeader('register'); ?>

  <!-- Kayıt Alanı -->
  <main class="page-container page-container--narrow">
    <section class="content-card">
      <h1 class="card-title">LearnIT Kayıt Ol</h1>

      <?php if ($errors !== []): ?>
        <div class="alert-box alert-error" role="alert">
          <?php if (count($errors) === 1): ?>
            <p><?= e($errors[0]) ?></p>
          <?php else: ?>
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <form class="post-form post-form--no-margin" method="POST" action="register.php">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <div class="form-group">
          <label for="regUsername">Kullanıcı Adı</label>
          <input type="text" name="username" id="regUsername" value="<?= e($username) ?>" placeholder="Kullanıcı adınız (en az 3 karakter)" minlength="3" maxlength="50" required autocomplete="username">
        </div>

        <div class="form-group">
          <label for="regEmail">E-posta Adresi</label>
          <input type="email" name="email" id="regEmail" value="<?= e($email) ?>" placeholder="ornek@marun.edu.tr" maxlength="120" required autocomplete="email">
        </div>

        <div class="form-group">
          <label for="regPassword">Şifre</label>
          <input type="password" name="password" id="regPassword" placeholder="En az 6 karakter" minlength="6" required autocomplete="new-password">
        </div>

        <div class="form-group">
          <label for="regPasswordConfirm">Şifre Tekrar</label>
          <input type="password" name="password_confirm" id="regPasswordConfirm" placeholder="Şifrenizi tekrar girin" minlength="6" required autocomplete="new-password">
        </div>

        <div class="form-group">
          <label for="regRole">Hesap Türü</label>
          <select name="role" id="regRole">
            <option value="student"<?= $role === 'student' ? ' selected' : '' ?>>Öğrenci Kaydı</option>
            <option value="instructor"<?= $role === 'instructor' ? ' selected' : '' ?>>Öğretmen (Eğitmen) Kaydı</option>
          </select>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-block">Kayıt Ol</button>
        </div>
      </form>

      <div class="auth-footer">
        Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a> &middot; <a href="index.php">Ana sayfaya dönün</a>
      </div>
    </section>
  </main>

</body>
</html>
