<?= $this->include('layout/header') ?>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

  <?= $this->include('layout/topbar') ?>
  <?= $this->include('layout/sidebar') ?>

  <main class="app-main">
    <div class="app-content-header">
      <div class="container-fluid">
        <h3 class="mb-0"><?= esc($title ?? '') ?></h3>
      </div>
    </div>
    <div class="app-content">
      <div class="container-fluid">
        <?= $this->renderSection('content') ?>
      </div>
    </div>
  </main>

<?= $this->include('layout/footer') ?>