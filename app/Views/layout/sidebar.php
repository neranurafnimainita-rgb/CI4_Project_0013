<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="<?= base_url('/') ?>" class="brand-link">
      <span class="brand-text fw-light">CI4 Admin</span>
    </a>
  </div>
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" role="menu" data-lte-toggle="treeview" data-accordion="false">
        <li class="nav-item">
          <a href="<?= base_url('/') ?>" class="nav-link <?= url_is('/') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('profil') ?>" class="nav-link <?= url_is('profil*') ? 'active' : '' ?>">
            <i class="nav-icon bi bi-person-vcard"></i>
            <p>Profil Mahasiswa</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>