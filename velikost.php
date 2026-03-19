<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Napoli Pizza — Upravte si objednávku</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --red: #C0392B; --red-dark: #922B21; --cream: #FDF6EC; --dark: #1A0A00; --gold: #D4A017; --warm-gray: #8C7B6E; }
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
        .step-num { width: 26px; height: 26px; border-radius: 50%; border: 2px solid #E8DDD0; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; }
        .step.active .step-num { background: var(--dark); border-color: var(--dark); color: white; }
        .step.done .step-num { background: var(--red); border-color: var(--red); color: white; }
        .step-divider { flex: 1; height: 1px; background: #E8DDD0; margin: 0 16px; max-width: 60px; }
        .main { max-width: 1000px; margin: 0 auto; padding: 52px 24px; display: grid; grid-template-columns: 1fr 340px; gap: 40px; align-items: start; }
        .page-eyebrow { color: var(--red); font-size: 11px; letter-spacing: 3px; text-transform: uppercase; font-weight: 500; margin-bottom: 8px; }
        h1 { font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 900; margin-bottom: 32px; line-height: 1.1; }
        h1 em { font-style: italic; color: var(--red); }
        .section { margin-bottom: 36px; }
        .section-title { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--warm-gray); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #F0E8DC; }
        .size-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .size-card { border: 2px solid #E8DDD0; border-radius: 10px; padding: 24px 16px; cursor: pointer; transition: all 0.2s; position: relative; text-align: center; }
        .size-card:has(input:checked) { border-color: var(--red); background: #FEF8F7; }
        .size-card input { position: absolute; opacity: 0; width: 0; height: 0; }
        .size-check { position: absolute; top: 12px; right: 12px; width: 22px; height: 22px; border-radius: 50%; background: #E8DDD0; display: flex; align-items: center; justify-content: center; font-size: 11px; transition: all 0.2s; }
        .size-card:has(input:checked) .size-check { background: var(--red); color: white; }
        .size-emoji { display: block; margin-bottom: 12px; }
        .size-name { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .size-cm { color: var(--warm-gray); font-size: 13px; margin-bottom: 10px; }
        .size-price { font-weight: 700; font-size: 14px; }
        .size-price.free { color: var(--warm-gray); }
        .size-price.extra { color: var(--red); }
        .upravy-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .uprava-label { display: flex; align-items: center; gap: 12px; padding: 13px 16px; border: 1.5px solid #E8DDD0; border-radius: 8px; cursor: pointer; transition: all 0.2s; font-size: 14px; }
        .uprava-label:has(input:checked) { border-color: var(--red); background: #FEF0EE; }
        .uprava-label input { width: 17px; height: 17px; accent-color: var(--red); cursor: pointer; flex-shrink: 0; }
        .uprava-name { font-weight: 500; flex: 1; }
        .uprava-price { font-size: 12px; font-weight: 600; color: var(--warm-gray); background: #F0E8DC; padding: 2px 8px; border-radius: 20px; white-space: nowrap; }
        .uprava-price.placena { color: var(--red); background: #FEF0EE; }
        .btn-next { width: 100%; background: var(--red); color: white; border: none; padding: 18px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 17px; font-weight: 600; cursor: pointer; transition: background 0.2s, transform 0.2s; }
        .btn-next:hover { background: var(--red-dark); transform: translateY(-2px); }
        .sidebar-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.06); position: sticky; top: 32px; }
        .sidebar-img { width: 100%; height: 180px; object-fit: cover; }
        .sidebar-body { padding: 24px; }
        .sidebar-label { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--warm-gray); margin-bottom: 8px; }
        .sidebar-name { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; margin-bottom: 20px; }
        .price-row { display: flex; justify-content: space-between; font-size: 14px; color: var(--warm-gray); margin-bottom: 10px; }
        .price-row.total { font-size: 18px; font-weight: 700; color: var(--dark); border-top: 1px solid #F0E8DC; padding-top: 14px; margin-top: 4px; }
        .upravy-tags { margin-top: 16px; padding-top: 16px; border-top: 1px solid #F0E8DC; }
        .upravy-tags-title { font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--warm-gray); margin-bottom: 10px; }
        .uprava-tag { display: inline-block; background: #FEF0EE; color: var(--red); font-size: 12px; padding: 4px 10px; border-radius: 20px; margin: 2px 2px 2px 0; }
        .no-upravy { color: #C4B5A8; font-size: 13px; font-style: italic; }
        @media (max-width: 768px) { nav, .steps { padding-left: 20px; padding-right: 20px; } .main { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php
$jidlo      = htmlspecialchars($_GET['jidlo'] ?? 'Margherita');
$cena_param = intval($_GET['cena'] ?? 165);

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

// Kategorie jídel
$pizza_items  = ['Margherita','Quattro Formaggi','Salami Piccante','Diavola'];
$burger_items = ['Classic Beef Burger','Bacon & Cheese'];
$ostatni      = ['Caesar Salad','Smažák s hranolkami'];

if (in_array($jidlo, $pizza_items))  $kategorie = 'pizza';
elseif (in_array($jidlo, $burger_items)) $kategorie = 'burger';
else $kategorie = 'ostatni';

$img = $menu_images[$jidlo] ?? 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600&q=80';
?>

<nav>
    <a href="index.php" class="logo">Napoli<span>.</span></a>
    <a href="index.php" class="back-link">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Zpět na menu
    </a>
</nav>

<div class="steps">
    <div class="step done"><div class="step-num">✓</div><span>Výběr jídla</span></div>
    <div class="step-divider"></div>
    <div class="step active"><div class="step-num">2</div><span>Úpravy</span></div>
    <div class="step-divider"></div>
    <div class="step"><div class="step-num">3</div><span>Kontaktní údaje</span></div>
</div>

<div class="main">
    <div>
        <div class="page-eyebrow">Krok 2 ze 3</div>
        <h1>Upravte si <em><?= $kategorie === 'pizza' ? 'pizzu' : ($kategorie === 'burger' ? 'burger' : 'jídlo') ?></em></h1>

        <form action="objednat.php" method="GET">
            <input type="hidden" name="jidlo" value="<?= $jidlo ?>">
            <input type="hidden" name="cena"  value="<?= $cena_param ?>">

            <?php if ($kategorie === 'pizza'): ?>
                <!-- PIZZA: velikost + úpravy -->
                <div class="section">
                    <div class="section-title">Vyberte velikost</div>
                    <div class="size-grid">
                        <label class="size-card" onclick="setTimeout(calcTotal,10)">
                            <input type="radio" name="velikost" value="Malá (26cm)" checked>
                            <div class="size-check">✓</div>
                            <span class="size-emoji" style="font-size:44px">🍕</span>
                            <div class="size-name">Malá</div>
                            <div class="size-cm">průměr 26 cm</div>
                            <div class="size-price free">Základní cena</div>
                        </label>
                        <label class="size-card" onclick="setTimeout(calcTotal,10)">
                            <input type="radio" name="velikost" value="Velká (32cm)">
                            <div class="size-check">✓</div>
                            <span class="size-emoji" style="font-size:60px">🍕</span>
                            <div class="size-name">Velká</div>
                            <div class="size-cm">průměr 32 cm</div>
                            <div class="size-price extra">+ 40 Kč</div>
                        </label>
                    </div>
                </div>
                <div class="section">
                    <div class="section-title">Úpravy pizzy (volitelné)</div>
                    <div class="upravy-grid">
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Extra sýr">
                            <span class="uprava-name">🧀 Extra sýr</span>
                            <span class="uprava-price placena">+20 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Extra salami">
                            <span class="uprava-name">🍖 Extra salami</span>
                            <span class="uprava-price placena">+25 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Pikantní">
                            <span class="uprava-name">🌶 Pikantní</span>
                            <span class="uprava-price placena">+10 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Bez cibule">
                            <span class="uprava-name">🚫 Bez cibule</span>
                            <span class="uprava-price">zdarma</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Bez česneku">
                            <span class="uprava-name">🚫 Bez česneku</span>
                            <span class="uprava-price">zdarma</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Extra křupavé těsto">
                            <span class="uprava-name">✨ Extra křupavé</span>
                            <span class="uprava-price">zdarma</span>
                        </label>
                    </div>
                </div>

            <?php elseif ($kategorie === 'burger'): ?>
                <!-- BURGER: způsob přípravy -->
                <input type="hidden" name="velikost" value="Standardní">
                <div class="section">
                    <div class="section-title">Propečení masa</div>
                    <div class="size-grid">
                        <label class="size-card" onclick="setTimeout(calcTotal,10)">
                            <input type="radio" name="upravy[]" value="Medium" checked>
                            <div class="size-check">✓</div>
                            <span class="size-emoji" style="font-size:44px">🥩</span>
                            <div class="size-name">Medium</div>
                            <div class="size-cm">růžové středové</div>
                            <div class="size-price free">Základní</div>
                        </label>
                        <label class="size-card" onclick="setTimeout(calcTotal,10)">
                            <input type="radio" name="upravy[]" value="Well done">
                            <div class="size-check">✓</div>
                            <span class="size-emoji" style="font-size:44px">🍔</span>
                            <div class="size-name">Well done</div>
                            <div class="size-cm">plně propečené</div>
                            <div class="size-price free">Základní</div>
                        </label>
                    </div>
                </div>
                <div class="section">
                    <div class="section-title">Extras do burgeru (volitelné)</div>
                    <div class="upravy-grid">
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Extra sýr">
                            <span class="uprava-name">🧀 Extra sýr</span>
                            <span class="uprava-price placena">+20 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Extra bacon">
                            <span class="uprava-name">🥓 Extra bacon</span>
                            <span class="uprava-price placena">+25 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Jalapeños">
                            <span class="uprava-name">🌶 Jalapeños</span>
                            <span class="uprava-price placena">+10 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Bez cibule">
                            <span class="uprava-name">🚫 Bez cibule</span>
                            <span class="uprava-price">zdarma</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Bez salátů">
                            <span class="uprava-name">🚫 Bez salátů</span>
                            <span class="uprava-price">zdarma</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Hranolky navíc">
                            <span class="uprava-name">🍟 Hranolky navíc</span>
                            <span class="uprava-price placena">+30 Kč</span>
                        </label>
                    </div>
                </div>

            <?php else: ?>
                <!-- OSTATNÍ: jen doplňky -->
                <input type="hidden" name="velikost" value="Standardní">
                <div class="section">
                    <div class="section-title">Doplňky (volitelné)</div>
                    <div class="upravy-grid">
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Extra porce">
                            <span class="uprava-name">➕ Extra porce</span>
                            <span class="uprava-price placena">+40 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Bez dresinku">
                            <span class="uprava-name">🚫 Bez dresinku</span>
                            <span class="uprava-price">zdarma</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Tatarská omáčka navíc">
                            <span class="uprava-name">🫙 Tatarská navíc</span>
                            <span class="uprava-price placena">+10 Kč</span>
                        </label>
                        <label class="uprava-label" onclick="setTimeout(calcTotal,10)">
                            <input type="checkbox" name="upravy[]" value="Hranolky navíc">
                            <span class="uprava-name">🍟 Hranolky navíc</span>
                            <span class="uprava-price placena">+30 Kč</span>
                        </label>
                    </div>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-next">Pokračovat k doručení →</button>
        </form>
    </div>

    <!-- SIDEBAR -->
    <div>
        <div class="sidebar-card">
            <img src="<?= $img ?>" class="sidebar-img" alt="<?= $jidlo ?>">
            <div class="sidebar-body">
                <div class="sidebar-label">Vaše volba</div>
                <div class="sidebar-name"><?= $jidlo ?></div>
                <div class="price-row"><span>Jídlo</span><span><?= $cena_param ?> Kč</span></div>
                <div class="price-row"><span>Úpravy</span><span id="priceUpravy">0 Kč</span></div>
                <?php if ($kategorie === 'pizza'): ?>
                    <div class="price-row"><span>Velikost</span><span id="priceVelikost">Základní</span></div>
                <?php endif; ?>
                <div class="price-row total"><span>Mezisouhrn</span><span id="priceTotal"><?= $cena_param ?> Kč</span></div>
                <div class="upravy-tags">
                    <div class="upravy-tags-title">Vybrané úpravy</div>
                    <div id="upravyTags"><span class="no-upravy">Žádné úpravy</span></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const basePrice = <?= $cena_param ?>;
    const kategorie = '<?= $kategorie ?>';
    const upravyCeny = {
        'Extra sýr': 20, 'Extra salami': 25, 'Pikantní': 10,
        'Extra bacon': 25, 'Jalapeños': 10, 'Hranolky navíc': 30,
        'Extra porce': 40, 'Tatarská omáčka navíc': 10,
    };

    function calcTotal() {
        let extras = 0;

        // Velikost (jen pizza)
        if (kategorie === 'pizza') {
            const velka = document.querySelector('input[name="velikost"]:checked')?.value === 'Velká (32cm)';
            const priceVel = document.getElementById('priceVelikost');
            if (priceVel) priceVel.textContent = velka ? '+40 Kč' : 'Základní';
            if (velka) extras += 40;
        }

        // Checkboxy
        document.querySelectorAll('input[name="upravy[]"]:checked').forEach(u => {
            extras += upravyCeny[u.value] || 0;
        });

        document.getElementById('priceUpravy').textContent = extras + ' Kč';
        document.getElementById('priceTotal').textContent = (basePrice + extras) + ' Kč';

        const checked = [...document.querySelectorAll('input[name="upravy[]"]:checked')];
        const tagsEl = document.getElementById('upravyTags');
        tagsEl.innerHTML = checked.length === 0
            ? '<span class="no-upravy">Žádné úpravy</span>'
            : checked.map(u => `<span class="uprava-tag">${u.value}</span>`).join('');
    }

    calcTotal();
</script>
</body>
</html>