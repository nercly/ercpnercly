<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #121212;
            --bg-card: #1e1e1e;
            --text-main: #e0e0e0;
            --accent-color: #3f51b5; /* Indigo */
        }
        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            height: 100vh;
            background-color: var(--bg-card);
            border-right: 1px solid #333;
            position: fixed;
            width: 250px;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            background-color: var(--bg-card);
            border: 1px solid #333;
            color: var(--text-main);
        }
        .nav-link {
            color: #b0b0b0;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff;
            background-color: var(--accent-color);
        }
        .navbar {
            background-color: var(--bg-card);
            border-bottom: 1px solid #333;
        }
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column p-3">
        <h3 class="text-center mb-4">Arterion ERP</h3>
        <ul class="nav nav-pills flex-column mb-auto">
            <?php
                $current_url = $_GET['url'] ?? '';
                $menu_items = [
                    'dashboard' => ['icon' => 'fa-tachometer-alt', 'label' => 'Dashboard'],
                    'crm' => ['icon' => 'fa-users', 'label' => 'CRM'],
                    'inventory' => ['icon' => 'fa-boxes', 'label' => 'Stok'],
                    'sales' => ['icon' => 'fa-file-invoice-dollar', 'label' => 'Satış & Teklif'],
                    'finance' => ['icon' => 'fa-wallet', 'label' => 'Finans'],
                    'projects' => ['icon' => 'fa-project-diagram', 'label' => 'Projeler']
                ];
                foreach($menu_items as $slug => $item):
                    $active = (strpos($current_url, $slug) === 0 || ($slug == 'dashboard' && empty($current_url))) ? 'active' : '';
            ?>
            <li class="nav-item">
                <a href="<?php echo URLROOT; ?>/<?php echo $slug; ?>" class="nav-link <?php echo $active; ?>">
                    <i class="fa <?php echo $item['icon']; ?> me-2"></i> <?php echo $item['label']; ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <hr>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://via.placeholder.com/32" alt="" width="32" height="32" class="rounded-circle me-2">
                <strong>Admin</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="#">Profil</a></li>
                <li><a class="dropdown-item" href="#">Ayarlar</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?php echo URLROOT; ?>/auth/logout">Çıkış Yap</a></li>
            </ul>
        </div>
    </div>
    <div class="main-content">
        <nav class="navbar navbar-expand-lg mb-4">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1 text-white"><?php echo $data['title'] ?? SITENAME; ?></span>
                <div class="ms-auto">
                    <button class="btn btn-outline-light position-relative">
                        <i class="fa fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            3
                        </span>
                    </button>
                </div>
            </div>
        </nav>
