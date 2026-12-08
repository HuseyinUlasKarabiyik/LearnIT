<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

startAppSession();
$user = currentUser();

$lessons = [
    1 => [
        'id' => 1,
        'title' => 'Linux Standart Akışlar ve Pipe Mimarisi',
        'category' => 'Sistem & Linux',
        'video_url' => '',
        'description' => 'Standart girdi (stdin: 0), standart çıktı (stdout: 1) ve hata akışı (stderr: 2) temelleri. Boru hatları (|) üzerinden veri işleme.',
        'code_snippet' => "#!/usr/bin/env bash\n# Hataları /dev/null adresine yönlendirip yalnızca çıktıyı yakalama\nfind /var/log -type f -name '*.log' 2>/dev/null | grep -E 'auth|syslog'",
    ],
    2 => [
        'id' => 2,
        'title' => 'İlişkisel Veritabanlarında B-Tree İndeksleri',
        'category' => 'Veritabanı',
        'video_url' => '',
        'description' => 'B-Tree indeksleme yapısının disk I/O operasyonlarına etkisi ve sorgu planlayıcının (Query Planner) çalışma prensibi.',
        'code_snippet' => "-- İndeksli ve indekssiz maliyet karşılaştırması\nEXPLAIN ANALYZE\nSELECT * FROM system_logs WHERE created_at >= NOW() - INTERVAL '1 DAY';",
    ],
];

$requestedLessonId = (int) ($_GET['lesson_id'] ?? 1);
$activeLesson = $lessons[$requestedLessonId] ?? $lessons[1];
$activeTab = ($_GET['tab'] ?? 'questions') === 'comments' ? 'comments' : 'questions';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnIT - Bilişim ve Yazılım Akademisi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="layout-app">

  <?php renderHeader('index'); ?>

  <!-- Ana Taşıyıcı -->
  <div class="app-container">

    <aside>
      <div class="sidebar-header sidebar-header--title">
        <span class="sidebar-title">Müfredat</span>
        <a href="search.php" class="btn btn-secondary btn-sm">Arama</a>
      </div>
      <ul class="course-list">
        <?php foreach ($lessons as $lesson): ?>
          <li class="course-item<?= $lesson['id'] === $activeLesson['id'] ? ' active' : '' ?>">
            <a href="index.php?lesson_id=<?= $lesson['id'] ?>">
              <span class="tag"><?= e($lesson['category']) ?></span>
              <strong><?= e($lesson['title']) ?></strong>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </aside>

    <!-- İçerik Alanı -->
    <main>
      <?php renderFlashMessage(); ?>

      <?php if ($user !== null): ?>
        <section class="session-banner<?= $user['role'] === 'instructor' ? ' session-banner--instructor' : '' ?>">
          <div class="session-banner-info">
            <span class="session-banner-title">
              Hoş geldiniz, <?= e($user['username']) ?>
              <?php if ($user['role'] === 'instructor'): ?>
                <span class="badge-instructor">Öğretmen</span>
              <?php endif; ?>
            </span>
            <span class="session-banner-sub">
              Aktif oturumunuz açık (<?= e(roleLabel($user['role'])) ?>). Soru sorabilir, yanıt yazabilir ve dosya paylaşabilirsiniz.
            </span>
          </div>
          <?php if ($user['role'] === 'instructor'): ?>
            <a href="lesson-add.php" class="btn btn-sm">+ Yeni Ders Ekle</a>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <!-- Ders & Dokümantasyon -->
      <section class="content-card">
        <div class="video-wrapper<?= $activeLesson['video_url'] !== '' ? ' has-video' : '' ?>">
          <iframe src="<?= e($activeLesson['video_url']) ?>" title="Ders Videosu" allowfullscreen></iframe>
        </div>

        <div class="lesson-meta">
          <h1><?= e($activeLesson['title']) ?></h1>
          <div class="doc-section">
            <?= e($activeLesson['description']) ?>
          </div>
          <pre class="code-box"><?= e($activeLesson['code_snippet']) ?></pre>
        </div>
      </section>

      <!-- Soru-Cevap & Tartışma -->
      <section class="content-card">
        <div class="interaction-tabs">
          <a href="index.php?lesson_id=<?= $activeLesson['id'] ?>&amp;tab=questions" class="tab-btn<?= $activeTab === 'questions' ? ' active' : '' ?>">Soru &amp; Cevap</a>
          <a href="index.php?lesson_id=<?= $activeLesson['id'] ?>&amp;tab=comments" class="tab-btn<?= $activeTab === 'comments' ? ' active' : '' ?>">Yorumlar</a>
        </div>

        <?php if ($user === null): ?>
          <div class="auth-alert">
            Soru sormak, yorum veya yanıt yazmak için <a href="login.php">giriş yapmalısınız</a> veya <a href="register.php">kayıt olmalısınız</a>.
          </div>
        <?php endif; ?>

        <form class="post-form" method="POST" action="">
          <input type="hidden" name="lesson_id" value="<?= $activeLesson['id'] ?>">
          <input type="hidden" name="type" value="<?= e($activeTab) ?>">
          <?php if ($activeTab === 'questions'): ?>
            <input type="text" name="title" placeholder="Soru başlığı..."<?= $user === null ? ' disabled' : '' ?>>
          <?php endif; ?>
          <textarea name="content" placeholder="Sorunuzu veya düşüncenizi yazın..." required<?= $user === null ? ' disabled' : '' ?>></textarea>
          <div class="form-actions">
            <button type="submit" class="btn"<?= $user === null ? ' disabled' : '' ?>>Gönder</button>
          </div>
        </form>

        <div class="feed-list">
          <?php if ($activeLesson['id'] === 1 && $activeTab === 'questions'): ?>
            <article class="feed-card">
              <div class="feed-card-header">
                <span class="author">Ahmet</span>
              </div>
              <div class="post-title">Boru hattında stderr yönlendirmesi</div>
              <div class="feed-card-body">
                Boru hattında stderr akışını doğrudan sonraki komutun stdin'ine iletmek için 2&gt;&amp;1 yerine |&amp; operatörünü kullanabilir miyiz?
              </div>

              <div class="replies-container">
                <div class="reply-card">
                  <div class="feed-card-header">
                    <span class="author">
                      Hoca
                      <span class="badge-instructor">Öğretmen</span>
                    </span>
                  </div>
                  <div class="reply-card-body">
                    Evet, Bash 4.0 ve sonrasında |&amp; sözdizimi 2&gt;&amp;1 | ifadesinin doğrudan kısaltmasıdır.
                  </div>
                </div>

                <?php if ($user !== null): ?>
                  <form class="reply-form" method="POST" action="">
                    <input type="hidden" name="post_id" value="1">
                    <input type="text" name="content" placeholder="Bu soruya yanıt yaz..." required>
                    <button type="submit" class="btn btn-secondary btn-sm">Cevapla</button>
                  </form>
                <?php else: ?>
                  <div class="form-hint">Yanıt yazmak için giriş yapmalısınız.</div>
                <?php endif; ?>
              </div>
            </article>
          <?php else: ?>
            <p class="form-hint">Bu sekmede henüz bir girdi yok.</p>
          <?php endif; ?>
        </div>
      </section>
    </main>
  </div>

</body>
</html>
