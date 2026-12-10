<?php
declare(strict_types=1);
?>
<section class="section error-page">
  <div class="container">
    <div class="error-page__code">404</div>
    <h1 class="section-title" style="margin-bottom: 12px;">Halaman Tidak Ditemukan</h1>
    <p class="section-subtitle" style="margin-inline: auto; margin-bottom: 28px;">
      Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
    </p>
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px;">
      <a class="btn btn--primary" href="<?= e(url('/')) ?>">Kembali ke Beranda</a>
      <a class="btn btn--outline" href="<?= e(url('/fasilitas')) ?>">Fasilitas</a>
      <a class="btn btn--outline" href="<?= e(url('/berita')) ?>">Berita</a>
    </div>
  </div>
</section>
