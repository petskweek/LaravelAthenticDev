<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $__env->yieldContent('title', 'AuthenticDev Product Management System'); ?></title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            :root {
                --brand-100: #eef2ff;
                --brand-500: #4f46e5;
                --brand-600: #4338ca;
                --brand-700: #3730a3;
                --surface: rgba(255, 255, 255, 0.92);
                --text: #111827;
                --muted: #4b5563;
                --border: rgba(79, 70, 229, 0.12);
            }

            * {
                box-sizing: border-box;
            }

            body {
                min-height: 100vh;
                margin: 0;
                display: flex;
                flex-direction: column;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background: radial-gradient(circle at top left, rgba(79, 70, 229, 0.16), transparent 18%),
                    radial-gradient(circle at bottom right, rgba(99, 102, 241, 0.14), transparent 20%),
                    linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
                color: var(--text);
            }

            .header-navbar {
                background: linear-gradient(90deg, rgba(79, 70, 229, 0.98), rgba(99, 102, 241, 0.92));
                border-bottom: 1px solid rgba(255, 255, 255, 0.18);
                backdrop-filter: blur(12px);
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
                padding: 0.85rem 0;
                position: sticky;
                top: 0;
                z-index: 999;
            }

            .navbar-brand {
                font-weight: 700;
                letter-spacing: -0.02em;
                color: #ffffff !important;
                font-size: 1.05rem;
            }

            .center-nav {
                position: absolute;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
                display: flex;
                gap: 1rem;
                align-items: center;
            }

            .header-navbar .nav-link {
                color: rgba(248, 250, 252, 0.92) !important;
                padding: 0.6rem 1rem;
                border-radius: 999px;
                transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
                font-weight: 500;
            }

            .header-navbar .nav-link:hover,
            .header-navbar .nav-link.active {
                background: rgba(255, 255, 255, 0.15);
                color: #ffffff !important;
                transform: translateY(-1px);
            }

            .header-navbar .nav-link:focus {
                outline: none;
                box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.22);
            }

            .nav-link:hover,
            .nav-link.active {
                color: #ffffff !important;
            }

            main {
                flex: 1;
                padding-top: 1.8rem;
                padding-bottom: 1.8rem;
                min-height: calc(100vh - 118px);
            }

            .content-card,
            .card,
            .hero-card {
                background: var(--surface);
                border: none;
                border-radius: 1.75rem;
                box-shadow: 0 30px 70px rgba(15, 23, 42, 0.1);
                position: relative;
            }

            .hero {
                min-height: 82vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 3rem 0;
            }

            .footer {
                background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
                color: #f8fafc;
                padding: 1.5rem 0;
            }

            .footer a {
                color: rgba(248, 250, 252, 0.85);
                text-decoration: none;
            }

            .footer a:hover {
                color: #ffffff;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--brand-500), var(--brand-600));
                border: none;
                box-shadow: 0 18px 32px rgba(79, 70, 229, 0.18);
            }

            .btn-primary:hover {
                background: linear-gradient(135deg, var(--brand-600), var(--brand-700));
            }

            .btn-outline-primary {
                color: var(--brand-600);
                border-color: rgba(79, 70, 229, 0.28);
            }

            .btn-outline-primary:hover {
                background: rgba(79, 70, 229, 0.08);
            }

            .form-control,
            .form-select {
                border-radius: 1rem;
                border-color: var(--border);
                box-shadow: none;
            }

            .form-control:focus,
            .form-select:focus {
                border-color: var(--brand-500);
                box-shadow: 0 0 0 0.15rem rgba(79, 70, 229, 0.16);
            }

            .table thead th {
                background: #eef2ff;
                border-bottom: 2px solid rgba(15, 23, 42, 0.08);
            }

            .table tbody tr:hover {
                background: #f7f8ff;
            }

            .hero-title {
                font-size: clamp(2.5rem, 4vw, 3.6rem);
                font-weight: 800;
                line-height: 1.05;
                margin-bottom: 1rem;
            }

            .hero-subtitle {
                color: var(--muted);
                line-height: 1.8;
                margin-bottom: 1.75rem;
                font-size: 1.05rem;
            }

            .btn-card {
                padding: 1rem 1.4rem;
                border-radius: 1rem;
                font-weight: 600;
                transition: transform 0.2s ease;
            }

            .btn-card:hover {
                transform: translateY(-2px);
            }

            .feature-box {
                border-radius: 1.5rem;
                background: rgba(255, 255, 255, 0.9);
                border: 1px solid rgba(79, 70, 229, 0.1);
                padding: 1.4rem;
                min-height: 170px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                box-shadow: 0 22px 50px rgba(15, 23, 42, 0.06);
            }

            .feature-box h5 {
                margin-bottom: 0.75rem;
                font-weight: 700;
            }

            .feature-box p {
                color: var(--muted);
                margin-bottom: 0;
            }
        </style>
    </head>
    <body class="bg-light">

    
    <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <main class="container mt-4">
        <?php echo $__env->yieldContent('content'); ?>
        </main>

        
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
</body>
</html><?php /**PATH C:\Users\DORVYN'S GAMING!\Documents\Product-Inventory-Management-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>