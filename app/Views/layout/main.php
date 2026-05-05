<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Perpustakaan Digital' ?> | LibraQuest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --lib-primary: #4f46e5;
            --lib-primary-soft: #eef2ff;
            --lib-dark: #1e293b;
            --lib-light: #f8fafc;
            --lib-border: #e2e8f0;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: var(--lib-dark);
            overflow-x: hidden;
            min-height: 100vh;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .lib-heading {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--lib-dark);
            color: white;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar-brand {
            padding: 2.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white !important;
        }

        .nav-custom {
            padding: 1rem 0;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.65);
            padding: 0.85rem 1.5rem;
            margin: 0.2rem 1rem;
            border-radius: 0.75rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: white;
            background: var(--lib-primary);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .nav-link i {
            font-size: 1.25rem;
        }

        /* Main Content Styling */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .top-navbar {
            height: 70px;
            background: #ffffff;
            border-bottom: 1px solid var(--lib-border);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .content-area {
            flex: 1;
            padding: 2.5rem;
        }

        /* Card & Component Refinement */
        .card {
            border: 1px solid var(--lib-border);
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            background: #ffffff;
        }

        .btn-pill {
            border-radius: 50rem;
            padding: 0.6rem 1.75rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-pill:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .form-control,
        .form-select {
            border-radius: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-color: var(--lib-border);
            background-color: var(--lib-light);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #fff;
            border-color: var(--lib-primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .badge-modern {
            padding: 0.6rem 1.25rem;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.8rem;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }

            .sidebar.active {
                left: 0;
            }

            .main-wrapper {
                margin-left: 0 !important;
            }
        }
    </style>

    <?= $this->renderSection('extra-css') ?>
</head>

<body>

    <?php if (session()->get('logged_in')): ?>
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="<?= base_url() ?>" class="sidebar-brand">
                    <i class="bi bi-book-half"></i>
                    <span>LibraQuest</span>
                </a>
            </div>

            <nav class="nav-custom">
                <a href="<?= base_url('dashboard') ?>"
                    class="nav-link <?= current_url() == base_url('dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a href="<?= base_url('books') ?>"
                    class="nav-link <?= strpos(current_url(), base_url('books')) !== false ? 'active' : '' ?>">
                    <i class="bi bi-journal-text"></i> Buku
                </a>
                <a href="<?= base_url('categories') ?>"
                    class="nav-link <?= strpos(current_url(), base_url('categories')) !== false ? 'active' : '' ?>">
                    <i class="bi bi-tags"></i> Kategori
                </a>
                <a href="<?= base_url('members') ?>"
                    class="nav-link <?= strpos(current_url(), base_url('members')) !== false ? 'active' : '' ?>">
                    <i class="bi bi-people"></i> Member
                </a>
                <a href="<?= base_url('borrowings') ?>"
                    class="nav-link <?= strpos(current_url(), base_url('borrowings')) !== false ? 'active' : '' ?>">
                    <i class="bi bi-arrow-left-right"></i> Peminjaman
                </a>
                <a href="<?= base_url('payments') ?>"
                    class="nav-link <?= strpos(current_url(), base_url('payments')) !== false ? 'active' : '' ?>">
                    <i class="bi bi-credit-card"></i> Pembayaran
                </a>

                <hr class="my-4 mx-3 opacity-10">

                <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </nav>
        </aside>

        <div class="main-wrapper">
            <header class="top-navbar">
                <button class="btn d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('active')">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="text-muted d-none d-md-block">Halo,
                        <strong><?= session()->get('username') ?></strong></span>
                    <div class="avatar bg-primary-soft rounded-circle px-2 py-1">
                        <i class="bi bi-person text-primary"></i>
                    </div>
                </div>
            </header>
        <?php else: ?>
            <div class="main-wrapper ms-0">
                <header class="top-navbar">
                    <a href="<?= base_url() ?>"
                        class="d-flex align-items-center gap-2 text-decoration-none text-dark me-auto">
                        <i class="bi bi-book-half text-primary fs-3"></i>
                        <span class="fw-bold fs-5 lib-heading">LibraQuest</span>
                    </a>
                    <div class="ms-auto">
                        <a href="<?= base_url('login') ?>" class="btn btn-outline-primary btn-pill btn-sm fw-bold">
                            Login
                        </a>
                    </div>
                </header>
            <?php endif; ?>

            <main class="content-area">
                <div class="container-fluid">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?= $this->renderSection('content') ?>
                </div>
            </main>

            <footer class="py-4 mt-auto border-top bg-white">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small text-muted">
                        <div>&copy; <?= date('Y') ?> LibraQuest Digital. All rights reserved.</div>
                        <div>
                            <a href="#" class="text-decoration-none me-3">Privacy Policy</a>
                            <a href="#" class="text-decoration-none">Terms & Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
        <?= $this->renderSection('extra-js') ?>
</body>

</html>