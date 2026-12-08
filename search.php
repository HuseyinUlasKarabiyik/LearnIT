<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

startAppSession();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Arama - LearnIT</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <?php renderHeader('search'); ?>

  <!-- Arama Ana İçerik -->
  <main class="page-container">
    <div class="page-header">
      <div>
        <h1>Müfredat ve İçerik Arama</h1>
        <p class="page-subtitle">Dersler, paylaşılan dosyalar ve soru-cevap başlıkları içinde arama yapın.</p>
      </div>
    </div>

    <!-- Arama Formu -->
    <section class="content-card">
      <form class="post-form post-form--no-margin" method="GET" action="search.php">
        <div class="search-bar-grid">
          <input type="search" name="q" value="<?= e((string) ($_GET['q'] ?? '')) ?>" placeholder="Anahtar kelime yazın (örn: Linux, B-Tree, PHP)..." required>

          <select name="scope" aria-label="Arama Kapsamı">
            <option value="all">Tüm İçerikler</option>
            <option value="lessons">Dersler</option>
            <option value="files">Dosyalar</option>
            <option value="questions">Soru &amp; Cevap</option>
          </select>

          <select name="category" aria-label="Kategori">
            <option value="">Tüm Kategoriler</option>
            <option value="linux">Sistem &amp; Linux</option>
            <option value="database">Veritabanı</option>
            <option value="web">PHP &amp; Web</option>
          </select>

          <button type="submit" class="btn">Ara</button>
        </div>
      </form>
    </section>

    <!-- Örnek Arama Sonuçları -->
    <section class="content-card">
      <h2 class="card-title">Sonuçlar</h2>

      <div class="file-list">
        <article class="file-card">
          <div class="file-info">
            <div class="file-title-row">
              <span class="search-result-badge">Ders</span>
              <span class="file-title">Linux Standart Akışlar ve Pipe Mimarisi</span>
            </div>
            <p class="file-desc">Standart girdi (stdin: 0), standart çıktı (stdout: 1) ve hata akışı (stderr: 2) temelleri.</p>
            <div class="file-meta">
              <span>Kategori: Sistem &amp; Linux</span>
            </div>
          </div>
          <div class="file-actions">
            <a href="index.php?lesson_id=1" class="btn btn-secondary btn-sm">Derse Git</a>
          </div>
        </article>

        <article class="file-card">
          <div class="file-info">
            <div class="file-title-row">
              <span class="search-result-badge">Ders</span>
              <span class="file-title">İlişkisel Veritabanlarında B-Tree İndeksleri</span>
            </div>
            <p class="file-desc">B-Tree indeksleme yapısının disk I/O operasyonlarına etkisi ve sorgu planlayıcı.</p>
            <div class="file-meta">
              <span>Kategori: Veritabanı</span>
            </div>
          </div>
          <div class="file-actions">
            <a href="index.php?lesson_id=2" class="btn btn-secondary btn-sm">Derse Git</a>
          </div>
        </article>

        <article class="file-card">
          <div class="file-info">
            <div class="file-title-row">
              <span class="search-result-badge">Dosya</span>
              <span class="file-title">Linux Standart Akışlar ve Yönlendirme Rehberi</span>
            </div>
            <p class="file-desc">stdin, stdout, stderr ve pipe operatörlerinin örnek komutlarla özet anlatımı.</p>
            <div class="file-meta">
              <span>Kategori: Sistem &amp; Linux</span>
              <span>Boyut: 420 KB</span>
            </div>
          </div>
          <div class="file-actions">
            <a href="files.php" class="btn btn-secondary btn-sm">Dosyalara Git</a>
          </div>
        </article>
      </div>
    </section>
  </main>

</body>
</html>
