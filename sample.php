<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Sample - Project Wala India</title>
    <?php include("partials/links_css.php"); ?>
    <style>
        .cta-section-custom {
            background-color: #df580a; /* Assuming orange accent, fallback */
            background-color: var(--accent-color, #df580a);
            padding: 80px 0;
            color: #ffffff;
            text-align: center;
        }
        
        .cta-section-custom h2 {
            color: #ffffff;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .cta-section-custom p {
            font-size: 1.1rem;
            margin-bottom: 40px;
        }

        .cta-section-custom .btn-custom-white {
            background-color: #ffffff;
            color: var(--accent-color, #df580a);
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: none;
        }

        .cta-section-custom .btn-custom-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            color: var(--accent-color, #c14b08);
        }
    </style>
</head>

<body>
    <?php include("partials/menu.php"); ?>

    <main class="main" id="app">
        <!-- CTA Section -->
        <section class="cta-section-custom">
            <div class="container">
                <h2>Need Your B.Tech Project Done Right?</h2>
                <p>Share your branch, topic & deadline — get a free quote within minutes.</p>
                <a href="#" class="btn-custom-white shadow-sm">
                    <i class="bi bi-rocket-takeoff"></i> Start Your Project Today
                </a>
            </div>
        </section>
    </main>

    <?php include __DIR__ . "/partials/footer.php"; ?>
    <?php include("partials/links_scripts.php"); ?>
</body>

</html>
