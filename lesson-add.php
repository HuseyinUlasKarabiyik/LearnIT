<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

startAppSession();
$canAddLesson = isInstructor();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Yeni Ders Ekle - LearnIT</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <?php renderHeader('lesson-add'); ?>

  <!-- Ders Ekleme Formu -->
  <main class="page-container">
    <div class="page-header">
      <div>
        <h1>Yeni Müfredat / Ders Ekle</h1>
        <p class="page-subtitle">Bu alan yalnızca öğretmen (eğitmen) oturumu açık kullanıcılar içindir.</p>
      </div>
    </div>

    <section class="content-card">
      <?php if (!$canAddLesson): ?>
        <div class="alert-box alert-error" role="alert">
          <p>Yeni ders eklemek için öğretmen (eğitmen) hesabıyla oturum açmanız gerekir.</p>
        </div>
        <div class="form-actions">
          <?php if (!isLoggedIn()): ?>
            <a href="login.php" class="btn">Giriş Yap</a>
          <?php endif; ?>
          <a href="index.php" class="btn btn-secondary">Ana Sayfaya Dön</a>
        </div>
      <?php else: ?>
        <form class="post-form post-form--no-margin" method="POST" action="">
          <div class="form-row">
            <div class="form-group">
              <label for="lessonTitleInput">Ders Başlığı</label>
              <input type="text" id="lessonTitleInput" name="title" placeholder="Örn: Linux Dosya İzinleri (chmod/chown)" required>
            </div>

            <div class="form-group">
              <label for="lessonCategoryInput">Kategori</label>
              <input type="text" id="lessonCategoryInput" name="category" placeholder="Örn: Linux, SQL, PHP" required>
            </div>
          </div>

          <div class="form-group">
            <label for="lessonVideoUrlInput">Embed Video URL (İsteğe bağlı)</label>
            <input type="url" id="lessonVideoUrlInput" name="video_url" placeholder="https://...">
          </div>

          <div class="form-group">
            <label for="lessonDescriptionInput">Ders Dokümantasyonu</label>
            <textarea id="lessonDescriptionInput" name="description" placeholder="Ders dokümantasyonu ve anlatım özeti" required></textarea>
          </div>

          <div class="form-group">
            <label for="lessonCodeInput">Örnek Kod / Terminal Komutları</label>
            <textarea id="lessonCodeInput" name="code_snippet" class="code-textarea" placeholder="Terminal komutları veya örnek kod blokları"></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn">Dersi Kaydet</button>
            <a href="index.php" class="btn btn-secondary">İptal</a>
          </div>
        </form>
      <?php endif; ?>
    </section>
  </main>

</body>
</html>
