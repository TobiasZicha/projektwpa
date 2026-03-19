<?php session_start(); ?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Napoli Pizza — Kontaktní údaje</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); min-height: 100vh; }

        nav { background: var(--dark); display: flex; justify-content: space-between; align-items: center; padding: 20px 60px; }
        .logo { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 900; color: white; text-decoration: none; }
        .logo span { color: var(--gold); }
        .back-link { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 8px; transition: color 0.2s; }
        .back-link:hover { color: white; }

        .steps { background: white; border-bottom: 1px solid #EDE0D4; padding: 16px 60px; display: flex; align-items: center; }
        .step { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 500; color: #C4B5A8; }
        .step.active { color: var(--dark); }
        .step.done { color: var(--red); }
        .step-num { width: 26px; height: 26px; border-radius: 50%; border: 2px solid #E8DDD0; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0; }
        .step.active .step-num { background: var(--dark); border-color: var(--dark); color: white; }
        .step.done .step-num { background: var(--red); border-color: var(--red); color: white; }
        .step-divider { flex: 1; height: 1px; background: #E8DDD0; margin: 0 16px; max-width: 60px; }

        .main { max-width: 1000px; margin: 0 auto; padding: 52px 24px; display: grid; grid-template-columns: 1fr 340px; gap: 40px; align-items: start; }

        .page-eyebrow { color: var(--red); font-size: 11px; letter-spacing: 3px; text-transform: uppercase; font-weight: 500; margin-bottom: 8px; }
        h1 { font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 900; margin-bottom: 32px; line-height: 1.1; }
        h1 em { font-style: italic; color: var(--red); }

        .form-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
        .form-body { padding: 36px; }

        .section { margin-bottom: 32px; }
        .section-title { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--warm-gray); margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #F0E8DC; }

        .field { margin-bottom: 18px; }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        label { display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 7px; }
        label .req { color: var(--red); }

        input[type="text"], input[type="email"], input[type="tel"], textarea {
            width: 100%; padding: 13px 16px; border: 1.5px solid #E8DDD0; border-radius: 6px;
            font-family: 'DM Sans', sans-serif; font-size: 15px; color: var(--dark);
            background: white; transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, textarea:focus { outline: none; border-color: var(--red); box-shadow: 0 0 0 3px rgba(192,57,43,0.1); }
        input::placeholder, textarea::placeholder { color: #C4B5A8; }

        .option-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .option-label { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border: 1.5px solid #E8DDD0; border-radius: 6px; cursor: pointer; transition: all 0.2s; font-size: 14px; }
        .option-label:has(input:checked) { border-color: var(--red); background: #FEF0EE; }
        .option-label input { width: 18px; height: 18px; accent-color: var(--red); cursor: pointer; flex-shrink: 0; }
        .opt-name { font-weight: 500; }
        .opt-price { color: var(--warm-gray); font-size: 13px; margin-top: 2px; }

        .checkbox-label { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border: 1.5px solid #E8DDD0; border-radius: 6px; cursor: pointer; transition: all 0.2s; font-size: 14px; margin-bottom: 10px; }
        .checkbox-label:has(input:checked) { border-color: var(--red); background: #FEF0EE; }
        .checkbox-label input { width: 18px; height: 18px; accent-color: var(--red); cursor: pointer; flex-shrink: 0; }

        .error-box { background: #FDEDEC; border: 1px solid #F1948A; border-radius: 6px; padding: 16px 20px; margin-bottom: 24px; }
        .error-box p { color: #922B21; font-size: 13px; font-weight: 600; margin-bottom: 8px; }
        .error-box ul { list-style: none; }
        .error-box ul li { color: #922B21; font-size: 13px; padding: 2px 0; }
        .error-box ul li::before { content: '— '; }

        .btn-submit { width: 100%; background: var(--red); color: white; border: none; padding: 18px; border-radius: 6px; font-family: 'DM Sans', sans-serif; font-size: 17px; font-weight: 600; cursor: pointer; transition: background 0.2s, transform 0.2s; }
        .btn-submit:hover { background: var(--red-dark); transform: translateY(-2px); }

        /* SIDEBAR */
        .sidebar-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06); position: sticky; top: 32px; }
        .sidebar-img { width: 100%; height: 170px; object-fit: cover; }
        .sidebar-body { padding: 24px; }
        .sidebar-label { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--warm-gray); margin-bottom: 8px; }
        .sidebar-name { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .sidebar-sub { color: var(--warm-gray); font-size: 13px; margin-bottom: 20px; }
        .price-row { display: flex; justify-content: space-between; font-size: 14px; color: var(--warm-gray); margin-bottom: 10px; }
        .price-row.total { font-size: 18px; font-weight: 700; color: var(--dark); border-top: 1px solid #F0E8DC; padding-top: 14px; margin-top: 4px; }
        .upravy-tags { margin-top: 14px; padding-top: 14px; border-top: 1px solid #F0E8DC; }
        .upravy-title { font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--warm-gray); margin-bottom: 8px; }
        .uprava-tag { display: inline-block; background: #FEF0EE; color: var(--red); font-size: 12px; padding: 3px 10px; border-radius: 20px; margin: 2px 2px 2px 0; }
        .trust-badges { margin-top: 20px; display: flex; flex-direction: column; gap: 10px; }
        .badge { display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--warm-gray); }
        .badge-icon { width: 30px; height: 30px; background: #F5EDE4; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }

        @media (max-width: 768px) {
            nav, .steps { padding-left: 20px; padding-right: 20px; }
            .main { grid-template-columns: 1fr; }
            .field-row, .option-grid { grid-template-columns: 1fr; }
            .form-body { padding: 20px; }
        }
    </style>
</head>
<body>

<?php
// Načti chyby ze session
$chyby = $_SESSION['chyby'] ?? [];
$old   = $_SESSION['old_data'] ?? [];
unset($_SESSION['chyby'], $_SESSION['old_data']);

// Parametry z URL (z velikost.php)
$jidlo    = htmlspecialchars($_GET['jidlo']    ?? ($old['jidlo']    ?? ''));
$cena     = intval($_GET['cena']               ?? ($old['cena']     ?? 0));
$velikost = htmlspecialchars($_GET['velikost'] ?? ($old['velikost'] ?? 'Malá (26cm)'));
$upravy   = $_GET['upravy'] ?? ($old['upravy_arr'] ?? []);
if (!is_array($upravy)) $upravy = [];

$menu_images = [
        'Margherita'          => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=600&q=80',
        'Quattro Formaggi'    => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600&q=80',
        'Salami Piccante'     => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&q=80',
        'Diavola'             => 'https://images.unsplash.com/photo-1528137871618-79d2761e3fd5?w=600&q=80',
        'Classic Beef Burger' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80',
        'Bacon & Cheese'      => 'https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=600&q=80',
        'Caesar Salad'        => 'https://images.unsplash.com/photo-1551248429-40975aa4de74?w=600&q=80',
        'Smažák s hranolkami' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=600&q=80',
];
$img = $menu_images[$jidlo] ?? 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600&q=80';

// Výpočet ceny pro sidebar
$upravyCeny = ['Extra sýr' => 20, 'Extra salami' => 25, 'Pikantní' => 10];
$cena_velikost = ($velikost === 'Velká (32cm)') ? 40 : 0;
$cena_upravy = array_sum(array_map(fn($u) => $upravyCeny[$u] ?? 0, $upravy));
$mezisouhhrn = $cena + $cena_velikost + $cena_upravy;
?>

<nav>
    <a href="index.php" class="logo">Napoli<span>.</span></a>
    <a href="javascript:history.back()" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Zpět
    </a>
</nav>

<div class="steps">
    <div class="step done"><div class="step-num">✓</div><span>Výběr jídla</span></div>
    <div class="step-divider"></div>
    <div class="step done"><div class="step-num">✓</div><span>Velikost a úpravy</span></div>
    <div class="step-divider"></div>
    <div class="step active"><div class="step-num">3</div><span>Kontaktní údaje</span></div>
</div>

<div class="main">
    <div>
        <div class="page-eyebrow">Krok 3 ze 3</div>
        <h1>Kam to <em>doručíme?</em></h1>

        <div class="form-card">
            <div class="form-body">

                <?php if (!empty($chyby)): ?>
                    <div class="error-box">
                        <p>⚠ Opravte prosím tyto chyby:</p>
                        <ul>
                            <?php foreach ($chyby as $c): ?>
                                <li><?= htmlspecialchars($c) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="zpracuj.php" method="POST">
                    <!-- Skryté hodnoty z předchozích kroků -->
                    <input type="hidden" name="jidlo"    value="<?= $jidlo ?>">
                    <input type="hidden" name="cena"     value="<?= $cena ?>">
                    <input type="hidden" name="velikost" value="<?= $velikost ?>">
                    <?php foreach ($upravy as $u): ?>
                        <input type="hidden" name="upravy[]" value="<?= htmlspecialchars($u) ?>">
                    <?php endforeach; ?>

                    <!-- OSOBNÍ ÚDAJE -->
                    <div class="section">
                        <div class="section-title">Osobní údaje</div>
                        <div class="field-row">
                            <div class="field">
                                <label for="jmeno">Jméno a příjmení <span class="req">*</span></label>
                                <input type="text" id="jmeno" name="jmeno"
                                       placeholder="Petr Novák"
                                       value="<?= htmlspecialchars($old['jmeno'] ?? '') ?>" required>
                            </div>
                            <div class="field">
                                <label for="telefon">Telefon <span class="req">*</span></label>
                                <input type="tel" id="telefon" name="telefon"
                                       placeholder="+420 777 123 456"
                                       value="<?= htmlspecialchars($old['telefon'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="field">
                            <label for="email">E-mailová adresa <span class="req">*</span></label>
                            <input type="email" id="email" name="email"
                                   placeholder="petr@email.cz"
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                        </div>
                    </div>

                    <!-- ADRESA -->
                    <div class="section">
                        <div class="section-title">Adresa doručení</div>
                        <div class="field">
                            <label for="ulice">Ulice a číslo popisné <span class="req">*</span></label>
                            <input type="text" id="ulice" name="ulice"
                                   placeholder="Náměstí Míru 12"
                                   value="<?= htmlspecialchars($old['ulice'] ?? '') ?>">
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="mesto">Město <span class="req">*</span></label>
                                <input type="text" id="mesto" name="mesto"
                                       placeholder="Praha"
                                       value="<?= htmlspecialchars($old['mesto'] ?? '') ?>">
                            </div>
                            <div class="field">
                                <label for="psc">PSČ</label>
                                <input type="text" id="psc" name="psc"
                                       placeholder="110 00"
                                       value="<?= htmlspecialchars($old['psc'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- ZPŮSOB DORUČENÍ -->
                    <div class="section">
                        <div class="section-title">Způsob doručení</div>
                        <div class="option-grid">
                            <label class="option-label">
                                <input type="radio" name="doprava" value="Kuryr" checked>
                                <div>
                                    <div class="opt-name">🛵 Kurýr</div>
                                    <div class="opt-price">+ 49 Kč</div>
                                </div>
                            </label>
                            <label class="option-label">
                                <input type="radio" name="doprava" value="Osobne">
                                <div>
                                    <div class="opt-name">🏃 Osobní odběr</div>
                                    <div class="opt-price">Zdarma</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- EXTRAS -->
                    <div class="section">
                        <div class="section-title">Extras</div>
                        <label class="checkbox-label">
                            <input type="checkbox" name="pribor" value="Ano">
                            <div>🥢 Chci přibalit eko příbor <span style="color:var(--warm-gray)">(+ 5 Kč)</span></div>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" name="bezgluten" value="Ano">
                            <div>🌾 Těsto bez lepku <span style="color:var(--warm-gray)">(+ 30 Kč)</span></div>
                        </label>
                    </div>

                    <!-- POZNÁMKA -->
                    <div class="section">
                        <div class="section-title">Poznámka</div>
                        <div class="field">
                            <label for="poznamka">Poznámka k objednávce</label>
                            <textarea id="poznamka" name="poznamka" rows="3"
                                      placeholder="Patro, kód od brány, alergie..."><?= htmlspecialchars($old['poznamka'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">Potvrdit objednávku →</button>
                </form>
            </div>
        </div>
    </div>

    <!-- SIDEBAR SHRNUTÍ -->
    <div>
        <div class="sidebar-card">
            <img src="<?= $img ?>" class="sidebar-img" alt="<?= $jidlo ?>">
            <div class="sidebar-body">
                <div class="sidebar-label">Shrnutí objednávky</div>
                <div class="sidebar-name"><?= $jidlo ?></div>
                <div class="sidebar-sub"><?= $velikost ?></div>

                <div class="price-row"><span>Jídlo</span><span><?= $cena ?> Kč</span></div>
                <?php if ($cena_velikost > 0): ?>
                    <div class="price-row"><span>Velká pizza</span><span>+<?= $cena_velikost ?> Kč</span></div>
                <?php endif; ?>
                <?php if ($cena_upravy > 0): ?>
                    <div class="price-row"><span>Úpravy</span><span>+<?= $cena_upravy ?> Kč</span></div>
                <?php endif; ?>
                <div class="price-row"><span>Doručení</span><span>dle výběru</span></div>
                <div class="price-row total"><span>Od</span><span><?= $mezisouhhrn ?> Kč</span></div>

                <?php if (!empty($upravy)): ?>
                    <div class="upravy-tags">
                        <div class="upravy-title">Úpravy</div>
                        <?php foreach ($upravy as $u): ?>
                            <span class="uprava-tag"><?= htmlspecialchars($u) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="trust-badges">
                    <div class="badge"><div class="badge-icon">🕐</div><span>Doručení do 30 minut</span></div>
                    <div class="badge"><div class="badge-icon">💳</div><span>Platba při převzetí</span></div>
                    <div class="badge"><div class="badge-icon">🔒</div><span>Bezpečné zpracování</span></div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>