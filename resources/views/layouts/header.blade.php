<style>
  .pc-header {
    background: rgba(255, 255, 255, 0);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    box-shadow: none !important;
  }

  .pc-header .header-wrapper {
    background: transparent !important;
  }

  .pc-header::before,
  .pc-header::after {
    display: none !important;
  }
</style>
<header class="pc-header">
  <div class="header-wrapper">
    <!-- [Mobile Media Block] start -->
    <div class="me-auto pc-mob-drp">
      <ul class="list-unstyled d-flex align-items-center">
        <li class="pc-h-item header-mobile-collapse">
          <a href="#" class="pc-head-link head-link-secondary ms-0" id="sidebar-hide">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
        <!-- Dashboard Text Added -->
        <li class="ms-2 d-none d-md-block">
          <span class="text-white fw-bold">Dashboard</span>
        </li>
        <li class="pc-h-item pc-sidebar-popup">
          <a href="#" class="pc-head-link head-link-secondary ms-0" id="mobile-collapse">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
      </ul>
    </div>
    <!-- [Mobile Media Block end] -->
    <div class="ms-auto">
      <ul class="list-unstyled">
        <li class="dropdown pc-h-item">
          <a class="pc-head-link head-link-secondary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
            role="button" aria-haspopup="false" aria-expanded="false">
            <i class="ti ti-bell"></i>
          </a>
        </li>
        <li class="dropdown pc-h-item header-user-profile">
          <a class="pc-head-link head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
            role="button" aria-haspopup="false" aria-expanded="false">
            <img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="user-avtar" />
            <span>
              <i class="ti ti-settings"></i>
            </span>
          </a>
        </li>
        <li class="pc-h-item d-flex align-items-center ms-3">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="darkModeToggle" />
          </div>
        </li>
      </ul>
    </div>
  </div>
</header>