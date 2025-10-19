<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maton Matcha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f7;
        }
        nav {
            background: #0b2d1a;
        backdrop-filter: blur(12px);       /* glass effect */
        -webkit-backdrop-filter: blur(12px);
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1030;
        }
        nav a {
            color: white !important;
        }
        .hero {
            background: radial-gradient(circle at center, #164d2f 0%, #0b2d1a 100%);
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        .hero img {
            width: 200px;
            border-radius: 50%;
        }
        .section-title {
            font-weight: 700;
            margin-bottom: 40px;
        }
        .product-card img {
            border-radius: 20px;
        }
        .footer {
            background: #0b2d1a;
            color: white;
            padding: 60px 0;
        }
        .btn-green {
            background-color: #84cc16;
            color: white;
            border: none;
        }
        .btn-green:hover {
            background-color: #6aaa12;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="#">ALVCA MATCHA</a>
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon text-white"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-3">
                    <li class="nav-item"><a href="/" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="/products" class="nav-link">Products</a></li>
                    <li class="nav-item"><a href="/about" class="nav-link">About</a></li>
                    <li class="nav-item"><a href="/contact" class="nav-link">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <?php echo $__env->yieldContent('content'); ?>

    <footer class="footer text-center">
        <div class="container">
            <h5>Save up to 50% or more on Matcha Powder</h5>
            <p class="mb-4">Enjoy special discounts and promotions on authentic Japanese matcha</p>
            <a href="#" class="btn btn-green px-4 py-2 rounded-pill mb-4">Subscribe</a>
            <p class="mb-1">+62 812 3456 7890 | maton@gmail.com</p>
            <p>© 2025 Maton Matcha. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\jap_j\Herd\afl2\resources\views/layouts/app.blade.php ENDPATH**/ ?>