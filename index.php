<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Napoli Pizza — Pravá italská pizza</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --red: #C0392B;
            --red-dark: #922B21;
            --cream: #FDF6EC;
            --dark: #1A0A00;
            --gold: #D4A017;
            --warm-gray: #8C7B6E;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--dark);
            overflow-x: hidden;
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            background: var(--dark);
            position: relative;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?w=1400&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.35;
        }

        .hero-grain {
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.08'/%3E%3C/svg%3E");
            opacity: 0.4;
        }

        .hero-gradient {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to bottom, transparent, var(--dark));
        }

        /* NAV */
        nav {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 28px 60px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 900;
            color: white;
            letter-spacing: -0.5px;
        }

        .logo span { color: var(--gold); }

        .nav-links { display: flex; gap: 36px; }
        .nav-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: white; }

        /* HERO CONTENT */
        .hero-content {
            position: relative;
            z-index: 10;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 60px;
            padding-bottom: 80px;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--gold);
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .hero-eyebrow::before {
            content: '';
            display: block;
            width: 40px;
            height: 1px;
            background: var(--gold);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(52px, 8vw, 96px);
            line-height: 1;
            color: white;
            font-weight: 900;
            max-width: 700px;
            margin-bottom: 24px;
        }

        h1 em {
            font-style: italic;
            color: var(--gold);
        }

        .hero-desc {
            color: rgba(255,255,255,0.65);
            font-size: 18px;
            font-weight: 300;
            max-width: 420px;
            line-height: 1.7;
            margin-bottom: 48px;
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--red);
            color: white;
            text-decoration: none;
            padding: 18px 40px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 4px;
            transition: background 0.2s, transform 0.2s;
            letter-spacing: 0.3px;
            align-self: flex-start;
        }

        .hero-cta:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
        }

        .hero-cta svg { transition: transform 0.2s; }
        .hero-cta:hover svg { transform: translateX(4px); }

        .hero-stats {
            position: absolute;
            bottom: 40px;
            right: 60px;
            display: flex;
            gap: 48px;
            z-index: 10;
        }

        .stat { text-align: right; }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: white;
            line-height: 1;
        }
        .stat-label {
            color: rgba(255,255,255,0.5);
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        /* MENU SECTION */
        .menu-section {
            background: var(--cream);
            padding: 100px 60px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 64px;
        }

        .section-eyebrow {
            color: var(--red);
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 5vw, 56px);
            font-weight: 900;
            line-height: 1.05;
            color: var(--dark);
        }

        .section-title em {
            font-style: italic;
            color: var(--red);
        }

        /* CATEGORY TABS */
        .category-tabs {
            display: flex;
            gap: 4px;
            margin-bottom: 48px;
            background: #E8DDD0;
            padding: 4px;
            border-radius: 6px;
            width: fit-content;
        }

        .tab-btn {
            padding: 10px 24px;
            border: none;
            background: transparent;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: var(--warm-gray);
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .tab-btn.active {
            background: white;
            color: var(--dark);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        /* MENU GRID */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }

        .menu-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
        }

        .menu-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .menu-card-body { padding: 24px; }

        .menu-card-tag {
            display: inline-block;
            background: #FEF0EE;
            color: var(--red);
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 3px;
            margin-bottom: 10px;
        }

        .menu-card-name {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .menu-card-desc {
            font-size: 13px;
            color: var(--warm-gray);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .menu-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .menu-card-price {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
        }

        .menu-card-price span {
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 400;
            color: var(--warm-gray);
        }

        .add-btn {
            background: var(--red);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 22px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s, transform 0.2s;
            text-decoration: none;
        }

        .add-btn:hover {
            background: var(--red-dark);
            transform: scale(1.1);
        }

        /* HIDDEN CATEGORIES */
        .category-group { display: none; }
        .category-group.active { display: contents; }

        /* HOW IT WORKS */
        .how-section {
            background: var(--dark);
            padding: 100px 60px;
        }

        .how-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .how-text .section-title { color: white; }
        .how-text .section-title em { color: var(--gold); }
        .how-text .section-eyebrow { color: var(--gold); }

        .how-desc {
            color: rgba(255,255,255,0.6);
            font-size: 16px;
            line-height: 1.8;
            margin: 24px 0 40px;
            font-weight: 300;
        }

        .how-steps { display: flex; flex-direction: column; gap: 32px; }

        .how-step {
            display: flex;
            gap: 24px;
            align-items: flex-start;
        }

        .step-num {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            font-weight: 900;
            color: rgba(255,255,255,0.1);
            line-height: 1;
            min-width: 60px;
        }

        .step-content {}
        .step-title {
            color: white;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 6px;
        }
        .step-desc {
            color: rgba(255,255,255,0.45);
            font-size: 14px;
            line-height: 1.6;
        }

        .how-image-wrap {
            position: relative;
        }

        .how-image-wrap img {
            width: 100%;
            border-radius: 8px;
            display: block;
        }

        .how-image-badge {
            position: absolute;
            bottom: -20px;
            left: -20px;
            background: var(--red);
            color: white;
            padding: 20px 28px;
            border-radius: 6px;
        }

        .badge-num {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            line-height: 1;
        }

        .badge-text {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 4px;
        }

        /* CTA BANNER */
        .cta-banner {
            background: var(--red);
            padding: 80px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
        }

        .cta-banner-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 900;
            color: white;
            margin-bottom: 12px;
        }

        .cta-banner-text p {
            color: rgba(255,255,255,0.75);
            font-size: 16px;
        }

        .cta-banner-btn {
            background: white;
            color: var(--red);
            text-decoration: none;
            padding: 18px 48px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 4px;
            white-space: nowrap;
            transition: transform 0.2s;
        }

        .cta-banner-btn:hover { transform: translateY(-2px); }

        /* FOOTER */
        footer {
            background: #0D0500;
            padding: 40px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 900;
            color: white;
        }

        .footer-logo span { color: var(--gold); }

        footer p {
            color: rgba(255,255,255,0.3);
            font-size: 13px;
        }

        footer a {
            color: rgba(255,255,255,0.3);
            text-decoration: none;
            font-size: 13px;
        }

        footer a:hover { color: rgba(255,255,255,0.6); }

        /* SUCCESS BANNER */
        .success-banner {
            position: fixed;
            top: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: #1E8449;
            color: white;
            padding: 16px 32px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 500;
            z-index: 1000;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateX(-50%) translateY(-20px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }

        @media (max-width: 900px) {
            nav, .hero-content, .menu-section, .how-section, .cta-banner, footer { padding-left: 24px; padding-right: 24px; }
            .hero-stats { right: 24px; gap: 28px; }
            .how-grid { grid-template-columns: 1fr; }
            .how-image-wrap { display: none; }
            .cta-banner { flex-direction: column; text-align: center; }
            .section-header { flex-direction: column; align-items: flex-start; gap: 20px; }
        }
    </style>
</head>
<body>

<?php if(isset($_GET['success'])): ?>
    <div class="success-banner">✓ Vaše objednávka byla přijata! Brzy ji doručíme.</div>
    <script>setTimeout(() => document.querySelector('.success-banner').remove(), 4000);</script>
<?php endif; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-grain"></div>
    <div class="hero-gradient"></div>

    <nav>
        <div class="logo">Napoli<span>.</span></div>
        <div class="nav-links">
            <a href="#menu">Menu</a>
            <a href="#jak-to-funguje">Jak to funguje</a>
            <a href="vypis.php">Admin</a>
        </div>
    </nav>

    <div class="hero-content">
        <div class="hero-eyebrow">Pravá italská pizza od 1994</div>
        <h1>Chuť <em>Neapole</em><br>až ke vašim dveřím</h1>
        <p class="hero-desc">Ručně hnětené těsto, rajčata San Marzano, pec na dřevo. Žádné kompromisy.</p>
        <a href="#menu" class="hero-cta">
            Prohlédnout menu
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </div>

    <div class="hero-stats">
        <div class="stat">
            <div class="stat-num">30'</div>
            <div class="stat-label">Doručení</div>
        </div>
        <div class="stat">
            <div class="stat-num">12+</div>
            <div class="stat-label">Druhů pizzy</div>
        </div>
        <div class="stat">
            <div class="stat-num">4.9</div>
            <div class="stat-label">Hodnocení</div>
        </div>
    </div>
</section>

<!-- MENU -->
<section class="menu-section" id="menu">
    <div class="section-header">
        <div>
            <div class="section-eyebrow">Naše nabídka</div>
            <h2 class="section-title">Vyberte si <em>oblíbenou</em></h2>
        </div>
    </div>

    <div class="category-tabs">
        <button class="tab-btn active" onclick="showCategory('pizza', this)">🍕 Pizza</button>
        <button class="tab-btn" onclick="showCategory('burgery', this)">🍔 Burgery</button>
        <button class="tab-btn" onclick="showCategory('ostatni', this)">🥗 Ostatní</button>
    </div>

    <div class="menu-grid">
        <!-- PIZZA -->
        <div class="category-group active" id="cat-pizza">
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=600&q=80" alt="Margherita">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Klasika</span>
                    <div class="menu-card-name">Margherita</div>
                    <div class="menu-card-desc">Rajčatová omáčka San Marzano, mozzarella fior di latte, čerstvá bazalka</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">165 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Margherita&cena=165" class="add-btn">+</a>
                    </div>
                </div>
            </div>
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600&q=80" alt="Quattro Formaggi">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Oblíbená</span>
                    <div class="menu-card-name">Quattro Formaggi</div>
                    <div class="menu-card-desc">Čtyři druhy sýrů: mozzarella, gorgonzola, parmazán, ricotta</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">210 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Quattro+Formaggi&cena=210" class="add-btn">+</a>
                    </div>
                </div>
            </div>
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&q=80" alt="Salami">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Bestseller</span>
                    <div class="menu-card-name">Salami Piccante</div>
                    <div class="menu-card-desc">Pikantní italské salami, rajčatová omáčka, mozzarella, oregano</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">195 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Salami+Piccante&cena=195" class="add-btn">+</a>
                    </div>
                </div>
            </div>
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1528137871618-79d2761e3fd5?w=600&q=80" alt="Diavola">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Pálivá</span>
                    <div class="menu-card-name">Diavola</div>
                    <div class="menu-card-desc">Pikantní salami nduja, chilli, mozzarella, med, cherry rajčata</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">225 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Diavola&cena=225" class="add-btn">+</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- BURGERY -->
        <div class="category-group" id="cat-burgery">
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80" alt="Beef Burger">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Klasika</span>
                    <div class="menu-card-name">Classic Beef Burger</div>
                    <div class="menu-card-desc">180g hovězí patty, cheddar, ledový salát, rajče, domácí omáčka</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">230 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Classic+Beef+Burger&cena=230" class="add-btn">+</a>
                    </div>
                </div>
            </div>
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=600&q=80" alt="Bacon Cheese">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Bestseller</span>
                    <div class="menu-card-name">Bacon &amp; Cheese</div>
                    <div class="menu-card-desc">Dvojitý cheddar, crispy bacon, karamelizovaná cibule, BBQ omáčka</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">255 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Bacon+%26+Cheese&cena=255" class="add-btn">+</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- OSTATNÍ -->
        <div class="category-group" id="cat-ostatni">
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1551248429-40975aa4de74?w=600&q=80" alt="Caesar Salad">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Lehký</span>
                    <div class="menu-card-name">Caesar Salad</div>
                    <div class="menu-card-desc">Římský salát, parmazán, krutony, grilované kuřecí, caesar dressing</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">180 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Caesar+Salad&cena=180" class="add-btn">+</a>
                    </div>
                </div>
            </div>
            <div class="menu-card">
                <img class="menu-card-img" src="https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=600&q=80" alt="Smažák">
                <div class="menu-card-body">
                    <span class="menu-card-tag">Česká klasika</span>
                    <div class="menu-card-name">Smažák s hranolkami</div>
                    <div class="menu-card-desc">Smažený hermelín, domácí tatarská omáčka, zlatavé hranolky</div>
                    <div class="menu-card-footer">
                        <div class="menu-card-price">170 <span>Kč</span></div>
                        <a href="velikost.php?jidlo=Smažák+s+hranolkami&cena=170" class="add-btn">+</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-section" id="jak-to-funguje">
    <div class="how-grid">
        <div class="how-text">
            <div class="section-eyebrow">Jak to funguje</div>
            <h2 class="section-title" style="color:white">Jednoduše<br><em>ve třech krocích</em></h2>
            <p class="how-desc">Od výběru po doručení — celý proces jsme zjednodušili na minimum. Vy se staráte jen o to, kde sednete.</p>
            <div class="how-steps">
                <div class="how-step">
                    <div class="step-num">01</div>
                    <div class="step-content">
                        <div class="step-title">Vyberte si jídlo</div>
                        <div class="step-desc">Procházejte naše menu a klikněte na jídlo, které vás láká.</div>
                    </div>
                </div>
                <div class="how-step">
                    <div class="step-num">02</div>
                    <div class="step-content">
                        <div class="step-title">Vyplňte objednávku</div>
                        <div class="step-desc">Zadejte adresu doručení, jméno a kontaktní e-mail. Trvá to 60 sekund.</div>
                    </div>
                </div>
                <div class="how-step">
                    <div class="step-num">03</div>
                    <div class="step-content">
                        <div class="step-title">Čekejte a jezte</div>
                        <div class="step-desc">Váš kurýr dorazí do 30 minut. Platba hotově nebo kartou při převzetí.</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="how-image-wrap">
            <img src="https://images.unsplash.com/photo-1571997478779-2adcbbe9ab2f?w=700&q=80" alt="Pizza delivery">
            <div class="how-image-badge">
                <div class="badge-num">30'</div>
                <div class="badge-text">Garantované doručení</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<div class="cta-banner">
    <div class="cta-banner-text">
        <h2>Máte hlad teď hned?</h2>
        <p>Objednávky přijímáme každý den 11:00 – 22:00</p>
    </div>
    <a href="#menu" class="cta-banner-btn">Objednat nyní →</a>
</div>

<!-- FOOTER -->
<footer>
    <div class="footer-logo">Napoli<span>.</span></div>
    <p>© 2025 Napoli Pizza. Školní projekt.</p>
    <a href="vypis.php">Admin panel</a>
</footer>

<script>
    function showCategory(cat, btn) {
        document.querySelectorAll('.category-group').forEach(g => g.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('cat-' + cat).classList.add('active');
        btn.classList.add('active');
    }
</script>

</body>
</html>