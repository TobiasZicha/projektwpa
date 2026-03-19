<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Napoli — Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --red: #C0392B; --dark: #1A0A00; --gold: #D4A017; --bg: #F8F4EF; --card: #FFFFFF; --border: #EDE0D4; --warm-gray: #8C7B6E; --green: #1E8449; --green-bg: #EAFAF1; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); min-height: 100vh; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: var(--dark); padding: 32px 0; flex-shrink: 0; display: flex; flex-direction: column; }
        .sidebar-logo { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 900; color: white; padding: 0 28px 32px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar-logo span { color: var(--gold); }
        .sidebar-label { font-size: 10px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: rgba(255,255,255,0.3); padding: 24px 28px 12px; }
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 12px 28px; color: rgba(255,255,255,0.6); text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s, background 0.2s; }
        .sidebar-link:hover, .sidebar-link.active { color: white; background: rgba(255,255,255,0.06); }
        .sidebar-link .icon { font-size: 18px; width: 22px; }
        .sidebar-footer { margin-top: auto; padding: 24px 28px; border-top: 1px solid rgba(255,255,255,0.08); }
        .sidebar-footer a { color: rgba(255,255,255,0.4); text-decoration: none; font-size: 13px; display: flex; align-items: center; gap: 8px; transition: color 0.2s; }
        .sidebar-footer a:hover { color: rgba(255,255,255,0.7); }
        .main { flex: 1; padding: 40px 48px; overflow: auto; }
        .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; }
        .page-title { font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 900; line-height: 1.1; margin-bottom: 4px; }
        .page-subtitle { color: var(--warm-gray); font-size: 14px; }
        .page-date { color: var(--warm-gray); font-size: 14px; text-align: right; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: var(--card); border-radius: 10px; padding: 24px; border: 1px solid var(--border); }
        .stat-card-label { font-size: 12px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--warm-gray); margin-bottom: 12px; }
        .stat-card-value { font-family: 'Playfair Display', serif; font-size: 34px; font-weight: 700; line-height: 1; margin-bottom: 6px; }
        .stat-card-sub { font-size: 13px; color: var(--warm-gray); }
        .table-card { background: var(--card); border-radius: 10px; border: 1px solid var(--border); overflow: hidden; }
        .table-header { padding: 24px 28px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .table-header h2 { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; }
        .badge-count { background: var(--red); color: white; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #FAF5EF; padding: 14px 20px; text-align: left; font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--warm-gray); border-bottom: 1px solid var(--border); }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #FAF5EF; }
        tbody td { padding: 16px 20px; font-size: 14px; vertical-align: middle; }
        .id-cell { font-family: 'Playfair Display', serif; font-weight: 700; color: var(--warm-gray); font-size: 16px; }
        .name-cell { font-weight: 600; }
        .email-cell { color: var(--warm-gray); font-size: 13px; }
        .food-badge { display: inline-block; background: #FEF0EE; color: var(--red); border-radius: 4px; padding: 4px 10px; font-size: 13px; font-weight: 500; }
        .doprava-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--warm-gray); }
        .price-cell { font-weight: 700; font-size: 16px; }
        .time-cell { color: var(--warm-gray); font-size: 13px; }
        .status-badge { display: inline-flex; align-items: center; gap: 6px; background: var(--green-bg); color: var(--green); padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-dot { width: 7px; height: 7px; background: var(--green); border-radius: 50%; }
        .empty-state { text-align: center; padding: 80px 40px; }
        .empty-state .empty-icon { font-size: 64px; margin-bottom: 16px; }
        .empty-state h3 { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 8px; }
        .empty-state p { color: var(--warm-gray); font-size: 14px; }
        @media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) { .sidebar { display: none; } .main { padding: 24px; } .stats-grid { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>

<?php
date_default_timezone_set('Europe/Prague');

// DB připojení — MAMP
$host = "127.0.0.1";
$port   = "8889";
$dbname = "foodora_db";
$user   = "root";
$pass   = "root";

try {
    $db = new PDO(
            "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
            $user, $pass
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = $db->query(
            "SELECT * FROM objednavky ORDER BY vytvoreno DESC"
    )->fetchAll(PDO::FETCH_ASSOC);

    $total       = count($data);
    $total_trzby = array_sum(array_column($data, 'celkem'));
    $dnes        = count(array_filter($data, fn($r) => date('Y-m-d', strtotime($r['vytvoreno'])) === date('Y-m-d')));
    $kuryr_count = count(array_filter($data, fn($r) => $r['doprava'] === 'Kuryr'));

} catch (PDOException $e) {
    $data = [];
    $total = $total_trzby = $dnes = $kuryr_count = 0;
    $db_error = $e->getMessage();
}
?>

<div class="layout">
    <div class="sidebar">
        <div class="sidebar-logo">Napoli<span>.</span></div>
        <div class="sidebar-label">Hlavní menu</div>
        <a href="index.php" class="sidebar-link"><span class="icon">🍕</span> Menu zákazníků</a>
        <a href="vypis.php" class="sidebar-link active"><span class="icon">📋</span> Objednávky</a>
        <div class="sidebar-footer">
            <a href="index.php">← Zpět na web</a>
        </div>
    </div>

    <div class="main">
        <div class="page-header">
            <div>
                <div class="page-title">Admin Panel</div>
                <div class="page-subtitle">Přehled všech objednávek</div>
            </div>
            <div class="page-date"><?= date('d. m. Y — H:i') ?></div>
        </div>

        <?php if (isset($db_error)): ?>
            <div style="background:#FDEDEC;border:1px solid #F1948A;border-radius:8px;padding:20px;margin-bottom:32px;color:#922B21;font-size:14px;">
                <strong>⚠ Chyba připojení k databázi:</strong> <?= htmlspecialchars($db_error) ?><br><br>
                Ujistěte se, že databáze <code>foodora_db</code> existuje a MAMP běží.
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-label">Celkem objednávek</div>
                <div class="stat-card-value"><?= $total ?></div>
                <div class="stat-card-sub">od spuštění</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label">Tržby celkem</div>
                <div class="stat-card-value"><?= number_format($total_trzby, 0, ',', ' ') ?></div>
                <div class="stat-card-sub">Kč</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label">Dnes</div>
                <div class="stat-card-value"><?= $dnes ?></div>
                <div class="stat-card-sub">objednávek</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-label">Kurýr</div>
                <div class="stat-card-value"><?= $kuryr_count ?></div>
                <div class="stat-card-sub">doručení kurýrem</div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h2>Seznam objednávek</h2>
                <span class="badge-count"><?= $total ?></span>
            </div>

            <?php if (empty($data)): ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h3>Zatím žádné objednávky</h3>
                    <p>Jakmile zákazník odešle objednávku, objeví se zde.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Zákazník</th>
                        <th>Jídlo</th>
                        <th>Doručení</th>
                        <th>Celkem</th>
                        <th>Čas</th>
                        <th>Stav</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($data as $r): ?>
                        <tr>
                            <td class="id-cell">#<?= str_pad($r['id'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <div class="name-cell"><?= htmlspecialchars($r['jmeno']) ?></div>
                                <div class="email-cell"><?= htmlspecialchars($r['email']) ?></div>
                            </td>
                            <td><span class="food-badge"><?= htmlspecialchars($r['jidlo']) ?></span></td>
                            <td>
                            <span class="doprava-badge">
                                <?= $r['doprava'] === 'Kuryr' ? '🛵' : '🏃' ?>
                                <?= htmlspecialchars($r['doprava']) ?>
                            </span>
                            </td>
                            <td class="price-cell"><?= isset($r['celkem']) ? htmlspecialchars($r['celkem']) . ' Kč' : '—' ?></td>
                            <td class="time-cell"><?= date('d.m.Y H:i', strtotime($r['vytvoreno'])) ?></td>
                            <td><span class="status-badge"><span class="status-dot"></span>Přijato</span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>