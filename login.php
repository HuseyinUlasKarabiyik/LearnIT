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
$role = 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $role = (string) ($_POST['role'] ?? 'student');
    $csrfToken = $_POST['csrf_token'] ?? null;

    if (!verifyCsrfToken(is_string($csrfToken) ? $csrfToken : null)) {
        $errors[] = 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.';
    } elseif ($username === '' || $password === '') {
        $errors[] = 'Kullanıcı adı ve şifre alanları boş bırakılamaz.';
    } else {
        try {
            $pdo = getDbConnection();

            $stmt = $pdo->prepare(
                'SELECT id, username, password_hash, role FROM users WHERE username = :username LIMIT 1'
            );
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Kullanıcı adı veya şifre hatalı.';
            } elseif ($role !== '' && $user['role'] !== $role) {
                $errors[] = 'Seçilen hesap türü bu kullanıcı hesabıyla eşleşmiyor.';
            } else {
                if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateStmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
                    $updateStmt->execute([
                        ':hash' => $newHash,
                        ':id' => $user['id'],
                    ]);
                }

                loginUser((int) $user['id'], (string) $user['username'], (string) $user['role']);
                setFlash('success', 'Hoş geldiniz, ' . $user['username'] . '! Oturumunuz başarıyla açıldı.');

                header('Location: index.php');
                exit;
            }
        } catch (PDOException $exception) {
            $errors[] = 'Veritabanına bağlanılamadı. db.php ayarlarını ve database.sql kurulumunu kontrol edin.';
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
  <title>Giriş Yap - LearnIT</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <?php renderHeader('login'); ?>

  <!-- Giriş Alanı -->
  <main class="page-container page-container--narrow">
    <section class="content-card">
      <h1 class="card-title">LearnIT Giriş Yap</h1>

      <?php renderFlashMessage(); ?>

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

      <form class="post-form post-form--no-margin" method="POST" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <div class="form-group">
          <label for="authUsernameInput">Kullanıcı Adı</label>
          <input type="text" name="username" id="authUsernameInput" value="<?= e($username) ?>" placeholder="Kullanıcı adınızı girin" required autocomplete="username">
        </div>

        <div class="form-group">
          <label for="authPasswordInput">Şifre</label>
          <input type="password" name="password" id="authPasswordInput" placeholder="Şifrenizi girin" required autocomplete="current-password">
        </div>

        <div class="form-group">
          <label for="authRoleSelect">Hesap Türü</label>
          <select name="role" id="authRoleSelect">
            <option value="student"<?= $role === 'student' ? ' selected' : '' ?>>Öğrenci Girişi</option>
            <option value="instructor"<?= $role === 'instructor' ? ' selected' : '' ?>>Öğretmen (Eğitmen) Girişi</option>
          </select>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-block">Oturum Aç</button>
        </div>
      </form>

      <div class="auth-footer">
        Hesabınız yok mu? <a href="register.php">Kayıt Ol</a> &middot; <a href="index.php">Ana sayfaya dönün</a>
      </div>
    </section>
  </main>

</body>
</html>
