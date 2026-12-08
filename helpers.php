<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

/**
 * HTML çıktılarını XSS'e karşı güvenli hale getirir.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Tüm sayfalarda ortak üst menüyü aktif oturum durumuna göre basar.
 */
function renderHeader(string $activePage = ''): void
{
    $user = currentUser();
    $csrfToken = getCsrfToken();
    ?>
  <!-- Üst Menü -->
  <header>
    <a href="index.php" class="brand">
      <span>&lt;/&gt;</span> LearnIT
    </a>

    <nav class="nav-links" aria-label="Ana Menü">
      <a href="index.php" class="nav-link<?= $activePage === 'index' ? ' active' : '' ?>">Dersler</a>
      <a href="search.php" class="nav-link<?= $activePage === 'search' ? ' active' : '' ?>">Arama</a>
      <a href="files.php" class="nav-link<?= $activePage === 'files' ? ' active' : '' ?>">Dosya Paylaşımı</a>
      <?php if (isInstructor()): ?>
        <a href="lesson-add.php" class="nav-link<?= $activePage === 'lesson-add' ? ' active' : '' ?>">+ Ders Ekle</a>
      <?php endif; ?>
    </nav>

    <div class="nav-actions">
      <?php if ($user !== null): ?>
        <?php $badgeModifier = $user['role'] === 'instructor' ? 'user-badge--instructor' : 'user-badge--student'; ?>
        <span class="user-badge <?= $badgeModifier ?>">
          <strong><?= e($user['username']) ?></strong> (<?= e(roleLabel($user['role'])) ?>)
        </span>
        <form method="POST" action="logout.php" class="inline-form">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <button type="submit" class="btn btn-danger">Çıkış Yap</button>
        </form>
      <?php else: ?>
        <span class="user-badge">Ziyaretçi</span>
        <a href="login.php" class="btn btn-secondary">Giriş Yap</a>
        <a href="register.php" class="btn">Kayıt Ol</a>
      <?php endif; ?>
    </div>
  </header>
<?php
}

/**
 * Tek seferlik oturum bildirim mesajı varsa ekranda gösterir.
 */
function renderFlashMessage(): void
{
    $flash = getFlash();
    if ($flash === null || $flash['message'] === '') {
        return;
    }

    $alertClass = $flash['type'] === 'success' ? 'alert-success' : 'alert-error';
    ?>
    <div class="alert-box <?= $alertClass ?>" role="status">
      <p><?= e($flash['message']) ?></p>
    </div>
<?php
}
