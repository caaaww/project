<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('dashboard', ['username' => $username])); ?>">
            <i class="bi bi-cake2-fill me-2"></i>Koleksi Resep Kue
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('dashboard', ['username' => $username])); ?>">
                        <i class="bi bi-house-fill me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('pengelolaan', ['username' => $username])); ?>">
                        <i class="bi bi-book-fill me-1"></i>Pengelolaan Resep
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('profile', ['username' => $username])); ?>">
                        <i class="bi bi-person-fill me-1"></i>Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning fw-bold" href="<?php echo e(route('login')); ?>">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php /**PATH D:\Kuliah\Semester 3\Pemrograman Berbasis Web\projectuas\project_web\resources\views/components/navbar.blade.php ENDPATH**/ ?>