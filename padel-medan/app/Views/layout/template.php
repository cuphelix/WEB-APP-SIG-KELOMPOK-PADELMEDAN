<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body {
            background-color: #FFF7E2;
            color: #4F633D;
        }

        .navbar {
            background-color: #4F633D !important;
            border-bottom: 3px solid #8BA194;
        }

        .nav-link {
            color: #FFF7E2 !important;
            font-weight: 500;
        }

        .nav-link.active {
            color: #8BA194 !important;
            font-weight: bold;
        }

        .footer {
            background-color: #4F633D;
            color: #FFF7E2;
            padding: 20px 0;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">🎾 PadelZone Medan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($title == 'Home - Padel Medan') ? 'active' : ''; ?>" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($title, 'List') !== false) ? 'active' : ''; ?>" href="/list">List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($title, 'Maps') !== false) ? 'active' : ''; ?>" href="/maps">Maps</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($title == 'About Us - Developer') ? 'active' : ''; ?>" href="/about">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?= $this->renderSection('content'); ?>

    <footer class="footer">
        <div class="container">
            <small>&copy; 2026 TRPL Politeknik Negeri Medan. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <?= $this->renderSection('scripts'); ?>
</body>

</html>