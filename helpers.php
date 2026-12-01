<?php
declare(strict_types=1);

/**
 * HTML çıktılarını XSS'e karşı güvenli hale getirir.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Kayıt ve giriş işlemlerinin sonucunu style.css ile uyumlu bir HTML sayfası olarak basar.
 *
 * @param string[] $messages
 */
function renderResultPage(
    string $pageTitle,
    string $heading,
    array $messages,
    bool $isSuccess,
    string $primaryHref,
    string $primaryLabel,
    ?string $secondaryHref = null,
    ?string $secondaryLabel = null
): void {
    $alertClass = $isSuccess ? 'alert-success' : 'alert-error';
    ?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> - LearnIT</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <a href="index.html" class="brand">
      <span>&lt;/&gt;</span> LearnIT
    </a>
    <nav class="nav-links" aria-label="Ana Menü">
      <a href="index.html" class="nav-link">Dersler</a>
      <a href="search.html" class="nav-link">Arama</a>
      <a href="files.html" class="nav-link">Dosya Paylaşımı</a>
      <a href="lesson-add.html" class="nav-link">+ Ders Ekle</a>
    </nav>
    <div class="nav-actions">
      <a href="login.html" class="btn btn-secondary">Giriş Yap</a>
      <a href="register.html" class="btn">Kayıt Ol</a>
    </div>
  </header>

  <main class="page-container page-container--narrow">
    <section class="content-card">
      <h1 class="card-title"><?= e($heading) ?></h1>
      <div class="alert-box <?= $alertClass ?>">
        <?php if (count($messages) === 1): ?>
          <p><?= e($messages[0]) ?></p>
        <?php else: ?>
          <ul>
            <?php foreach ($messages as $message): ?>
              <li><?= e($message) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
      <div class="form-actions">
        <a href="<?= e($primaryHref) ?>" class="btn"><?= e($primaryLabel) ?></a>
        <?php if ($secondaryHref !== null && $secondaryLabel !== null): ?>
          <a href="<?= e($secondaryHref) ?>" class="btn btn-secondary"><?= e($secondaryLabel) ?></a>
        <?php endif; ?>
      </div>
    </section>
  </main>
</body>
</html>
<?php
    exit;
}
