<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-people-fill"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Mahasiswa</span>
        <span class="info-box-number">150</span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-book-fill"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Mata Kuliah</span>
        <span class="info-box-number">12</span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-graph-up"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Rata-rata IPK</span>
        <span class="info-box-number">3.75</span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon text-bg-danger shadow-sm"><i class="bi bi-megaphone-fill"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Pengumuman</span>
        <span class="info-box-number">5</span>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>