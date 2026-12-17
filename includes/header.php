<header class="header-one bg-black text-white py-3 shadow-sm position-relative z-3">
    <div class="container">
        <div class="header-nav d-flex align-items-center justify-content-between">
            
            <!-- Mobile Menu Button -->
            <div class="navbar-header d-flex align-items-center">
                <a id="mobile_btn" href="javascript:void(0);" aria-label="Toggle navigation">
                    <span class="bar-icon text-white fs-3">
                        <i class="isax isax-menu"></i>
                    </span>
                </a>

                <!-- Logo -->
                <div class="navbar-logo ms-3">
                    <a class="header-logo" href="index.php">
<h3 style="
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  font-size: 40px;
  font-weight: 800;
  color: #0d47a1;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
">
  Exam<span style="color: #ff6f00; font-style: italic;">Yoddha</span>
</h3>




				</a>
                </div>
            </div>

            <!-- Main Menu -->
            <div class="main-menu-wrapper bg-black text-white d-none d-lg-block">
                <ul class="main-nav d-flex gap-4 mb-0">
                    <li class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                        <a href="index.php" class="nav-link-custom">Home</a>
                    </li>
                    <li class="<?= basename($_SERVER['PHP_SELF']) == 'tests.php' ? 'active' : '' ?>">
                        <a href="tests.php" class="nav-link-custom">Tests</a>
                    </li>
                    <li class="<?= basename($_SERVER['PHP_SELF']) == 'user_performance.php' ? 'active' : '' ?>">
                        <a href="user_performance.php" class="nav-link-custom">My Stats</a>
                    </li>
                </ul>
            </div>

            <!-- Mobile Login Buttons -->
            <div class="menu-login d-lg-none mt-3">
                <?php if (isset($_SESSION['u_id'])): ?>
                    <a href="controller/logout.php" class="btn btn-light w-100 mb-2">
                        <i class="isax isax-logout me-2"></i>Sign Out
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary w-100 mb-2">
                        <i class="isax isax-user me-2"></i>Sign In
                    </a>
                    <a href="register.php" class="btn btn-secondary w-100">
                        <i class="isax isax-user-edit me-2"></i>Register
                    </a>
                <?php endif; ?>
            </div>

            <!-- Desktop Login Buttons -->
            <div class="header-btn d-none d-lg-flex align-items-center">
                <?php if (isset($_SESSION['u_id'])): ?>
                    <a href="controller/logout.php" class="btn btn-outline-light d-inline-flex align-items-center me-2" onclick="return confirm('Are you sure you want to sign out?')">
                        <i class="isax isax-logout me-2"></i>Sign Out
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary d-inline-flex align-items-center me-2 shadow">
                        <i class="isax isax-user me-2"></i>Sign In
                    </a>
                    <a href="register.php" class="btn btn-outline-light d-inline-flex align-items-center shadow">
                        <i class="isax isax-user-edit me-2"></i>Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>


<style>.nav-link-custom {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 8px 12px;
    border-radius: 5px;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link-custom:hover,
.nav-link-custom:focus {
    background-color: #1a1a1a;
    color: #ffc107;
    text-decoration: none;
}

.main-nav .active a,
.nav-link-custom.active {
    color: #0d6efd !important;
    font-weight: bold;
    border-bottom: 2px solid #0d6efd;
}

.bar-icon i {
    font-size: 1.8rem;
    transition: transform 0.3s ease;
}

.bar-icon:hover i {
    transform: scale(1.1);
}

.btn-outline-light {
    border: 1px solid #fff;
    color: #fff;
    transition: all 0.3s ease;
}

.btn-outline-light:hover {
    background: #fff;
    color: #000;
}

.header-one {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.shadow-sm {
    box-shadow: 0 2px 4px rgba(255, 255, 255, 0.05);
}
.header-one {
    position: sticky;
    top: 0;
    z-index: 1030;
}

</style>