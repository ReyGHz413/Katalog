<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - PT Indonesia Solusindo</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --dark-gradient: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
            --accent-color: #6366f1;
        }

        body { 
            background-color: #f3f4f7; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #333;
            min-height: 100vh;
        }

        /* Navbar dengan Gradasi Elegan */
        .navbar-custom {
            background: var(--dark-gradient);
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
            color: #ffffff !important;
        }

        /* Container Styling */
        .main-wrapper {
            padding-top: 40px;
            padding-bottom: 60px;
        }

        /* Glassmorphism Background Decoration */
        .bg-decoration {
            position: fixed;
            top: 0;
            right: 0;
            width: 100%;
            height: 300px;
            background: var(--dark-gradient);
            z-index: -1;
            border-bottom-left-radius: 50% 20%;
            border-bottom-right-radius: 50% 20%;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: rgb(55, 53, 62);
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="bg-decoration"></div>

    <nav class="navbar navbar-expand-lg navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-layers-half me-2"></i>
                INDONESIA <span class="fw-light">SOLUSINDO</span>
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link text-white-50 small">Sistem Manajemen Katalog v1.0</span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-wrapper">
        <div class="row justify-content-center">
            <div class="col-12">
                @yield('content')
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-auto">
        <p class="text-muted small">
            &copy; {{ date('Y') }} PT Indonesia Solusindo. All rights reserved.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>