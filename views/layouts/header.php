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
            --bg-body: #0a0b0d;
            --bg-sidebar: #111418;
            --bg-card: #161b22;
            --bg-input: #0d1117;
            --text-main: #c9d1d9;
            --text-muted: #8b949e;
            --accent: #58a6ff; /* GitHub-like Blue */
            --accent-glow: rgba(88, 166, 255, 0.15);
            --border-color: #30363d;
            --glass-bg: rgba(22, 27, 34, 0.8);
        }
        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            letter-spacing: -0.01em;
        }
        .sidebar {
            height: 100vh;
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            position: fixed;
            width: 260px;
            z-index: 1000;
            box-shadow: 10px 0 30px rgba(0,0,0,0.2);
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }
        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-main);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .card:hover {
            box-shadow: 0 12px 20px rgba(0,0,0,0.3);
            transform: translateY(-2px);
            border-color: var(--accent);
        }
        .nav-link {
            color: var(--text-muted);
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 4px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .nav-link:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.05);
        }
        .nav-link.active {
            color: #fff;
            background-color: var(--accent);
            box-shadow: 0 0 15px var(--accent-glow);
        }
        .navbar {
            background-color: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            border-radius: 12px;
            margin-bottom: 25px;
            padding: 12px 20px;
        }
        .form-control, .form-select {
            background-color: var(--bg-input);
            border: 1px solid var(--border-color);
            color: #fff;
            border-radius: 8px;
        }
        .form-control:focus, .form-select:focus {
            background-color: var(--bg-input);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
            color: #fff;
        }
        .badge {
            font-weight: 600;
            padding: 0.5em 0.8em;
            border-radius: 6px;
        }
        .table {
            color: var(--text-main);
            border-color: var(--border-color);
        }
        .btn-primary {
            background-color: var(--accent);
            border: none;
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .btn-primary:hover {
            background-color: #4493f8;
            transform: translateY(-1px);
        }
        h2, h3, h4, h5 {
            font-weight: 700;
            color: #fff;
        }
        .text-muted {
            color: var(--text-muted) !important;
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
