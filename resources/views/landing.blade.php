<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relux - Achetez & Vendez en Afrique</title>
    <meta name="description" content="Relux est la marketplace numero 1 en Afrique. Achetez et vendez vos articles facilement avec paiement Mobile Money.">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://relux.iues-insambot.com/">
    <meta property="og:title" content="Relux - Achetez & Vendez en Afrique">
    <meta property="og:description" content="La marketplace qui connecte des millions d'acheteurs et vendeurs a travers l'Afrique. Paiement Mobile Money securise. MTN, Orange, Airtel.">
    <meta property="og:image" content="https://relux.iues-insambot.com/images/og-image.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Relux">
    <meta property="og:locale" content="fr_FR">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Relux - Achetez & Vendez en Afrique">
    <meta name="twitter:description" content="La marketplace qui connecte des millions d'acheteurs et vendeurs a travers l'Afrique. Paiement Mobile Money securise.">
    <meta name="twitter:image" content="https://relux.iues-insambot.com/images/og-image.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2B2D6E;
            --primary-dark: #1E1F4D;
            --secondary: #7B3FA0;
            --accent: #E84C8A;
            --accent-light: #FFF0F5;
            --primary-light: #F0EDF8;
            --green: #00875A;
            --dark: #1A1A2E;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', -apple-system, sans-serif; color: #1A1A2E; overflow-x: hidden; }

        /* Navbar */
        .navbar-relux {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,.05);
            padding: 16px 0;
            position: fixed; top: 0; width: 100%; z-index: 1000;
        }
        .navbar-relux .logo-img { height: 42px; width: auto; }
        .nav-links a { color: #495057; text-decoration: none; font-weight: 500; font-size: 15px; padding: 8px 16px; border-radius: 10px; transition: .2s; }
        .nav-links a:hover { background: var(--primary-light); color: var(--primary); }
        .btn-download { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; border: none; border-radius: 12px; padding: 10px 24px; font-weight: 700; font-size: 14px; transition: .2s; }
        .btn-download:hover { background: linear-gradient(135deg, var(--primary-dark), var(--primary)); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 15px rgba(43,45,110,.4); }

        /* Hero */
        .hero {
            padding: 160px 0 100px;
            background: linear-gradient(135deg, #F8F7FD 0%, #F0EDF8 50%, #FFF0F5 100%);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: ''; position: absolute; top: -200px; right: -200px;
            width: 600px; height: 600px; border-radius: 50%;
            background: radial-gradient(circle, rgba(123,63,160,.08) 0%, transparent 70%);
        }
        .hero::after {
            content: ''; position: absolute; bottom: -100px; left: -100px;
            width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(232,76,138,.06) 0%, transparent 70%);
        }
        .hero h1 {
            font-size: 56px; font-weight: 900; line-height: 1.1;
            background: linear-gradient(135deg, var(--dark) 0%, #333 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero h1 span {
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero p { font-size: 20px; color: #6C757D; line-height: 1.6; max-width: 500px; }
        .hero-badges { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 24px; }
        .hero-badges .badge-item {
            background: #fff; border-radius: 50px; padding: 8px 20px;
            font-size: 14px; font-weight: 600; color: #495057;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
            display: flex; align-items: center; gap: 8px;
        }
        .hero-badges .badge-item i { color: var(--secondary); }
        .store-buttons { display: flex; gap: 12px; margin-top: 32px; }
        .store-btn {
            display: flex; align-items: center; gap: 10px;
            background: var(--dark); color: #fff; padding: 14px 28px;
            border-radius: 14px; text-decoration: none; transition: .2s;
        }
        .store-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,.2); color: #fff; }
        .store-btn i { font-size: 28px; }
        .store-btn .text small { font-size: 11px; opacity: .7; display: block; }
        .store-btn .text span { font-size: 16px; font-weight: 700; }

        /* Phone mockups */
        .phone-showcase { position: relative; display: flex; justify-content: center; align-items: flex-end; gap: 20px; }
        .phone-frame {
            width: 280px; background: #1A1A2E; border-radius: 40px; padding: 12px;
            box-shadow: 0 25px 60px rgba(0,0,0,.15), 0 0 0 1px rgba(255,255,255,.1) inset;
            position: relative; z-index: 2;
        }
        .phone-frame.main { width: 300px; z-index: 3; }
        .phone-frame.side { transform: scale(.88); opacity: .85; z-index: 1; }
        .phone-frame img {
            width: 100%; border-radius: 28px; display: block;
        }
        .phone-notch {
            position: absolute; top: 12px; left: 50%; transform: translateX(-50%);
            width: 120px; height: 30px; background: #1A1A2E; border-radius: 0 0 20px 20px; z-index: 10;
        }

        /* Stats */
        .stats-section { padding: 60px 0; background: #fff; border-bottom: 1px solid #F1F3F5; }
        .stat-item { text-align: center; }
        .stat-item .number { font-size: 42px; font-weight: 900; color: var(--primary); }
        .stat-item .label { font-size: 15px; color: #868E96; font-weight: 500; margin-top: 4px; }

        /* Features */
        .features { padding: 100px 0; background: #fff; }
        .features .section-title { font-size: 40px; font-weight: 800; text-align: center; margin-bottom: 12px; }
        .features .section-sub { font-size: 18px; color: #868E96; text-align: center; max-width: 600px; margin: 0 auto 60px; }
        .feature-card {
            background: #FAFBFC; border-radius: 24px; padding: 40px 32px;
            text-align: center; transition: .3s; height: 100%; border: 1px solid transparent;
        }
        .feature-card:hover { background: #fff; border-color: rgba(123,63,160,.2); box-shadow: 0 10px 40px rgba(123,63,160,.08); transform: translateY(-4px); }
        .feature-icon {
            width: 64px; height: 64px; border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 28px; margin-bottom: 20px;
        }
        .feature-card h5 { font-weight: 700; font-size: 18px; margin-bottom: 12px; }
        .feature-card p { font-size: 15px; color: #6C757D; line-height: 1.6; margin: 0; }

        /* App Screens */
        .app-screens { padding: 100px 0; background: linear-gradient(180deg, #F8F7FD 0%, #fff 100%); }
        .screen-card {
            background: #fff; border-radius: 24px; overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,.06); transition: .3s;
        }
        .screen-card:hover { transform: translateY(-6px); box-shadow: 0 12px 40px rgba(0,0,0,.1); }
        .screen-card img { width: 100%; display: block; }
        .screen-card .screen-label {
            padding: 16px 20px; font-weight: 600; font-size: 15px;
            display: flex; align-items: center; gap: 8px;
        }
        .screen-card .screen-label i { color: var(--secondary); }

        /* How it works */
        .how-it-works { padding: 100px 0; background: var(--primary); color: #fff; }
        .how-it-works .section-title { color: #fff; }
        .how-it-works .section-sub { color: rgba(255,255,255,.5); }
        .step-card { text-align: center; position: relative; }
        .step-number {
            width: 60px; height: 60px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--secondary));
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 24px; font-weight: 800; color: #fff; margin-bottom: 20px;
        }
        .step-card h5 { color: #fff; font-weight: 700; font-size: 18px; margin-bottom: 10px; }
        .step-card p { color: rgba(255,255,255,.6); font-size: 15px; }
        .step-connector {
            position: absolute; top: 30px; left: 60%; width: 80%;
            border-top: 2px dashed rgba(255,255,255,.15);
        }

        /* Payment */
        .payment-section { padding: 100px 0; background: #fff; }
        .payment-grid { display: flex; flex-wrap: wrap; gap: 16px; justify-content: center; }
        .payment-item {
            background: #FAFBFC; border-radius: 16px; padding: 20px 28px;
            display: flex; align-items: center; gap: 12px;
            font-weight: 600; font-size: 15px; border: 1px solid #F1F3F5;
        }
        .payment-item i { font-size: 24px; color: var(--secondary); }
        .payment-countries {
            display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-top: 24px;
        }
        .payment-countries span {
            background: var(--primary-light); color: var(--primary); padding: 6px 16px;
            border-radius: 50px; font-size: 13px; font-weight: 600;
        }

        /* CTA */
        .cta-section {
            padding: 100px 0; text-align: center;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent-light) 100%);
        }
        .cta-section h2 { font-size: 44px; font-weight: 800; margin-bottom: 16px; }
        .cta-section p { font-size: 18px; color: #6C757D; margin-bottom: 40px; max-width: 500px; margin-left: auto; margin-right: auto; }

        /* Footer */
        .footer { background: var(--primary-dark); color: rgba(255,255,255,.6); padding: 60px 0 30px; }
        .footer h6 { color: #fff; font-weight: 700; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; }
        .footer a { color: rgba(255,255,255,.5); text-decoration: none; font-size: 14px; display: block; margin-bottom: 10px; transition: .2s; }
        .footer a:hover { color: var(--accent); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.08); padding-top: 24px; margin-top: 40px; text-align: center; font-size: 13px; }
        .social-links a { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,.08); margin: 0 4px; font-size: 18px; }
        .social-links a:hover { background: var(--accent); color: #fff; }

        /* Mobile menu */
        .mobile-toggle {
            display: none; background: none; border: none;
            font-size: 24px; color: var(--dark); cursor: pointer; padding: 4px;
        }
        .mobile-menu {
            display: none; position: fixed; top: 73px; left: 0; right: 0;
            background: #fff; padding: 16px 24px; box-shadow: 0 8px 30px rgba(0,0,0,.1);
            z-index: 999; border-bottom: 2px solid var(--primary-light);
        }
        .mobile-menu.open { display: block; }
        .mobile-menu a {
            display: block; padding: 12px 0; color: #495057; text-decoration: none;
            font-weight: 600; font-size: 16px; border-bottom: 1px solid #F1F3F5;
        }
        .mobile-menu a:last-child { border: none; }
        .mobile-menu a:hover { color: var(--secondary); }

        /* Responsive */
        @media (max-width: 992px) {
            .hero h1 { font-size: 40px; }
            .phone-frame.side { display: none; }
            .phone-frame.main { width: 260px; }
            .step-connector { display: none; }
        }
        @media (max-width: 768px) {
            .mobile-toggle { display: block; }
            .nav-links { display: none !important; }
            .btn-download.desktop-only { display: none !important; }
            .hero { padding: 110px 0 50px; text-align: center; }
            .hero p { margin: 0 auto; }
            .hero-badges { justify-content: center; }
            .store-buttons { justify-content: center; flex-wrap: wrap; }
            .store-btn { padding: 12px 20px; }
            .store-btn .text span { font-size: 14px; }
            .hero h1 { font-size: 32px; }
            .phone-showcase { margin-top: 40px; }
            .phone-frame.main { width: 220px; }
            .features, .app-screens, .how-it-works, .payment-section, .cta-section { padding: 60px 0; }
            .features .section-title, .cta-section h2, .app-screens .section-title { font-size: 28px; }
            .features .section-sub, .cta-section p { font-size: 15px; }
            .section-title { font-size: 28px !important; }
            .stat-item .number { font-size: 28px; }
            .stat-item .label { font-size: 13px; }
            .feature-card { padding: 28px 20px; }
            .payment-item { padding: 14px 18px; font-size: 13px; }
            .payment-countries span { font-size: 12px; padding: 5px 12px; }
            .footer { padding: 40px 0 20px; }
        }
        @media (max-width: 480px) {
            .hero h1 { font-size: 26px; }
            .hero p { font-size: 16px; }
            .hero-badges .badge-item { font-size: 12px; padding: 6px 14px; }
            .store-buttons { flex-direction: column; align-items: center; }
            .store-btn { width: 100%; max-width: 260px; justify-content: center; }
            .phone-frame.main { width: 200px; }
            .screen-card { border-radius: 16px; }
            .screen-card .screen-label { padding: 10px 14px; font-size: 13px; }
            .step-number { width: 48px; height: 48px; font-size: 20px; }
            .cta-section h2 { font-size: 24px; }
            .payment-grid { gap: 8px; }
            .payment-item { padding: 10px 14px; font-size: 12px; }
            .footer .row > div { margin-bottom: 16px; }
        }

        /* Animations */
        .fade-up { opacity: 0; transform: translateY(30px); transition: .6s ease; }
        .fade-up.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar-relux">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none">
            <img src="/images/logo-relux.png" alt="Relux" class="logo-img">
        </a>
        <div class="nav-links d-none d-md-flex align-items-center gap-1">
            <a href="#fonctionnalites">Fonctionnalites</a>
            <a href="#comment-ca-marche">Comment ca marche</a>
            <a href="#paiements">Paiements</a>
            <a href="#telecharger">Telecharger</a>
        </div>
        <a href="#telecharger" class="btn-download desktop-only">
            <i class="bi bi-download me-1"></i> Telecharger
        </a>
        <button class="mobile-toggle" onclick="document.getElementById('mobileMenu').classList.toggle('open')" aria-label="Menu">
            <i class="bi bi-list"></i>
        </button>
    </div>
</nav>
<div class="mobile-menu" id="mobileMenu">
    <a href="#fonctionnalites" onclick="document.getElementById('mobileMenu').classList.remove('open')">Fonctionnalites</a>
    <a href="#comment-ca-marche" onclick="document.getElementById('mobileMenu').classList.remove('open')">Comment ca marche</a>
    <a href="#paiements" onclick="document.getElementById('mobileMenu').classList.remove('open')">Paiements</a>
    <a href="#telecharger" onclick="document.getElementById('mobileMenu').classList.remove('open')">Telecharger l'app</a>
</div>

<!-- Hero -->
<section class="hero" id="accueil">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="mb-4">
                    Achetez & Vendez <span>partout en Afrique</span>
                </h1>
                <p>La marketplace qui connecte des millions d'acheteurs et vendeurs a travers l'Afrique. Simple, securise, avec paiement Mobile Money.</p>

                <div class="hero-badges">
                    <div class="badge-item"><i class="bi bi-shield-check"></i> Paiement securise</div>
                    <div class="badge-item"><i class="bi bi-phone"></i> Mobile Money</div>
                    <div class="badge-item"><i class="bi bi-globe-americas"></i> 12+ pays</div>
                </div>

                <div class="store-buttons">
                    <a href="#" class="store-btn">
                        <i class="bi bi-apple"></i>
                        <div class="text">
                            <small>Telecharger sur</small>
                            <span>App Store</span>
                        </div>
                    </a>
                    <a href="#" class="store-btn">
                        <i class="bi bi-google-play"></i>
                        <div class="text">
                            <small>Disponible sur</small>
                            <span>Google Play</span>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="phone-showcase">
                    <div class="phone-frame side">
                        <img src="/images/screenshots/messages.png" alt="Messages Relux">
                    </div>
                    <div class="phone-frame main">
                        <img src="/images/screenshots/home.png" alt="Accueil Relux">
                    </div>
                    <div class="phone-frame side">
                        <img src="/images/screenshots/profile.png" alt="Profil Relux">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="stat-item fade-up">
                    <div class="number">12+</div>
                    <div class="label">Pays couverts</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item fade-up">
                    <div class="number">50K+</div>
                    <div class="label">Utilisateurs</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item fade-up">
                    <div class="number">100K+</div>
                    <div class="label">Articles en vente</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item fade-up">
                    <div class="number">MTN/Orange</div>
                    <div class="label">Mobile Money</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="features" id="fonctionnalites">
    <div class="container">
        <h2 class="section-title">Tout ce dont vous avez besoin</h2>
        <p class="section-sub">Une experience complete pour acheter et vendre en toute confiance a travers l'Afrique.</p>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4 fade-up">
                <div class="feature-card">
                    <div class="feature-icon" style="background:var(--primary-light);color:var(--primary);">
                        <i class="bi bi-camera"></i>
                    </div>
                    <h5>Publiez en 30 secondes</h5>
                    <p>Prenez une photo, ajoutez un prix et votre article est en ligne. C'est aussi simple que ca.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#E8F5E9;color:var(--green);">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h5>Paiement Mobile Money</h5>
                    <p>Payez avec MTN MoMo, Orange Money, Airtel Money et bien plus. Direct depuis votre telephone.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#E3F2FD;color:#1976D2;">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <h5>Messagerie integree</h5>
                    <p>Discutez avec les vendeurs, negociez les prix et faites des offres directement dans l'app.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up">
                <div class="feature-card">
                    <div class="feature-icon" style="background:var(--accent-light);color:var(--accent);">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h5>Favoris & alertes</h5>
                    <p>Sauvegardez vos coups de coeur et recevez des alertes quand de nouveaux articles correspondent a vos gouts.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#FFF3E0;color:#FF9800;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Transactions securisees</h5>
                    <p>Protection acheteur et vendeur. Vos paiements sont securises a chaque etape de la transaction.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-up">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#F3E5F5;color:var(--secondary);">
                        <i class="bi bi-globe-americas"></i>
                    </div>
                    <h5>Multi-pays</h5>
                    <p>Cameroun, Senegal, Cote d'Ivoire, Gabon, Congo et plus. Achetez et vendez a travers les frontieres.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- App Screenshots -->
<section class="app-screens" id="apercu">
    <div class="container">
        <h2 class="section-title" style="font-size:40px;font-weight:800;">Decouvrez l'application</h2>
        <p class="section-sub">Une interface pensee pour l'Afrique. Rapide, intuitive et magnifique.</p>

        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3 fade-up">
                <div class="screen-card">
                    <img src="/images/screenshots/home.png" alt="Accueil">
                    <div class="screen-label"><i class="bi bi-house"></i> Accueil</div>
                </div>
            </div>
            <div class="col-6 col-md-3 fade-up">
                <div class="screen-card">
                    <img src="/images/screenshots/favorites.png" alt="Favoris">
                    <div class="screen-label"><i class="bi bi-heart"></i> Favoris</div>
                </div>
            </div>
            <div class="col-6 col-md-3 fade-up">
                <div class="screen-card">
                    <img src="/images/screenshots/messages.png" alt="Messages">
                    <div class="screen-label"><i class="bi bi-chat"></i> Messages</div>
                </div>
            </div>
            <div class="col-6 col-md-3 fade-up">
                <div class="screen-card">
                    <img src="/images/screenshots/profile.png" alt="Profil">
                    <div class="screen-label"><i class="bi bi-person"></i> Profil</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="how-it-works" id="comment-ca-marche">
    <div class="container">
        <h2 class="section-title">Comment ca marche ?</h2>
        <p class="section-sub">En 3 etapes simples, commencez a vendre ou acheter.</p>

        <div class="row g-4 mt-4">
            <div class="col-md-4 fade-up">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-connector"></div>
                    <h5>Creez votre compte</h5>
                    <p>Inscrivez-vous gratuitement en quelques secondes avec votre email ou numero de telephone.</p>
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-connector"></div>
                    <h5>Publiez ou parcourez</h5>
                    <p>Mettez vos articles en vente ou decouvrez des milliers de produits pres de chez vous.</p>
                </div>
            </div>
            <div class="col-md-4 fade-up">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h5>Payez par Mobile Money</h5>
                    <p>Finalisez l'achat en toute securite avec MTN MoMo, Orange Money ou tout autre operateur.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Payment Section -->
<section class="payment-section" id="paiements">
    <div class="container text-center">
        <h2 class="section-title" style="font-size:40px;font-weight:800;">Paiement Mobile Money</h2>
        <p class="section-sub">Payez avec l'operateur de votre choix, dans la devise de votre pays.</p>

        <div class="payment-grid mb-4">
            <div class="payment-item"><i class="bi bi-phone-fill"></i> MTN MoMo</div>
            <div class="payment-item"><i class="bi bi-phone-fill"></i> Orange Money</div>
            <div class="payment-item"><i class="bi bi-phone-fill"></i> Airtel Money</div>
            <div class="payment-item"><i class="bi bi-phone-fill"></i> M-Pesa</div>
            <div class="payment-item"><i class="bi bi-phone-fill"></i> Free Money</div>
            <div class="payment-item"><i class="bi bi-phone-fill"></i> Moov Money</div>
        </div>

        <div class="payment-countries">
            <span>Cameroun</span>
            <span>Senegal</span>
            <span>Cote d'Ivoire</span>
            <span>Gabon</span>
            <span>Congo</span>
            <span>RD Congo</span>
            <span>Benin</span>
            <span>Kenya</span>
            <span>Rwanda</span>
            <span>Ouganda</span>
            <span>Zambie</span>
            <span>Sierra Leone</span>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section" id="telecharger">
    <div class="container">
        <h2>Pret a rejoindre <span style="color:var(--secondary);">Relux</span> ?</h2>
        <p>Telechargez l'application gratuitement et commencez a acheter ou vendre des aujourd'hui.</p>

        <div class="store-buttons justify-content-center">
            <a href="#" class="store-btn">
                <i class="bi bi-apple"></i>
                <div class="text">
                    <small>Telecharger sur</small>
                    <span>App Store</span>
                </div>
            </a>
            <a href="#" class="store-btn">
                <i class="bi bi-google-play"></i>
                <div class="text">
                    <small>Disponible sur</small>
                    <span>Google Play</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="/images/logo-relux.png" alt="Relux" style="height:38px;width:auto;">
                </div>
                <p style="font-size:14px;max-width:300px;">La marketplace numero 1 en Afrique pour acheter et vendre tout type de produits.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Produit</h6>
                <a href="#fonctionnalites">Fonctionnalites</a>
                <a href="#paiements">Paiements</a>
                <a href="#telecharger">Telecharger</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Entreprise</h6>
                <a href="#">A propos</a>
                <a href="#">Carriere</a>
                <a href="#">Blog</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Support</h6>
                <a href="#">Centre d'aide</a>
                <a href="#">Contact</a>
                <a href="#">Securite</a>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Legal</h6>
                <a href="#">Conditions</a>
                <a href="#">Confidentialite</a>
                <a href="#">Cookies</a>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} Relux. Tous droits reserves. ESTUAIRE SERVICES SARL.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Scroll animations
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        const target = document.querySelector(a.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});
</script>
</body>
</html>
