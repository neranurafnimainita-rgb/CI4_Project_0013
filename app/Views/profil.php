<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card card-primary card-outline mb-4">
  <div class="card-header"><div class="card-title">Data Mahasiswa</div></div>
  <div class="card-body">
    <table class="table table-borderless mb-0 text-break">
      <tr><th style="width:30%">Nama</th><td><?= esc($mhs['nama']) ?></td></tr>
      <tr><th>NIM</th><td><?= esc($mhs['nim']) ?></td></tr>
      <tr><th>Program Studi</th><td><?= esc($mhs['prodi']) ?></td></tr>
      <tr><th>Kampus</th><td><?= esc($mhs['kampus']) ?></td></tr>
      <tr><th>Email</th><td><?= esc($mhs['email']) ?></td></tr>
    </table>
  </div>
</div>
<?= $this->endSection() ?>