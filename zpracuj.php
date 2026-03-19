<?php
/**
 * zpracuj.php — Zpracování objednávkového formuláře
 * Zadání: bod 4 (zpracování), 5 (DB), 6 (validace)
 */

session_start();

// 1. PŘIPOJENÍ K DATABÁZI
$host   = "127.0.0.1";
$port   = "8889";
$dbname = "foodora_db";
$user   = "root";
$pass   = "root";

try {
    $db = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Chyba připojení k databázi: " . $e->getMessage());
}

// 2. KONTROLA METODY
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 3. NAČTENÍ A OŠETŘENÍ DAT
$jmeno    = trim($_POST['jmeno']    ?? '');
$email    = trim($_POST['email']    ?? '');
$telefon  = trim($_POST['telefon']  ?? '');
$ulice    = trim($_POST['ulice']    ?? '');
$mesto    = trim($_POST['mesto']    ?? '');
$psc      = trim($_POST['psc']      ?? '');
$jidlo    = trim($_POST['jidlo']    ?? '');
$doprava  = trim($_POST['doprava']  ?? 'Kuryr');
$pribor   = isset($_POST['pribor'])   ? 'Ano' : 'Ne';
$bezgluten= isset($_POST['bezgluten'])? 'Ano' : 'Ne';
$poznamka = htmlspecialchars(trim($_POST['poznamka'] ?? ''), ENT_QUOTES, 'UTF-8');

// 4. VALIDACE (povinný bod — 20 bodů)
$chyby = [];

if (empty($jmeno)) {
    $chyby[] = "Jméno a příjmení je povinné.";
} elseif (strlen($jmeno) < 3) {
    $chyby[] = "Jméno musí mít alespoň 3 znaky.";
}

if (empty($email)) {
    $chyby[] = "E-mailová adresa je povinná.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $chyby[] = "E-mailová adresa nemá správný formát (příklad: jmeno@email.cz).";
}

if (empty($telefon)) {
    $chyby[] = "Telefonní číslo je povinné.";
} elseif (!preg_match('/^[+]?[0-9\s\-]{9,15}$/', $telefon)) {
    $chyby[] = "Telefonní číslo má nesprávný formát.";
}

if (empty($ulice)) {
    $chyby[] = "Ulice a číslo popisné jsou povinné pro doručení.";
}

if (empty($mesto)) {
    $chyby[] = "Město je povinné.";
}

if (empty($jidlo)) {
    $chyby[] = "Vyberte prosím jídlo z menu.";
}

// Pokud jsou chyby — vrátíme zpět na formulář (POST/Redirect/GET pattern)
if (!empty($chyby)) {
    $_SESSION['chyby']    = $chyby;
    $_SESSION['old_data'] = $_POST;
    header("Location: objednat.php");
    exit;
}

// 5. VÝPOČET CENY
$ceny = [
    'Margherita'         => 165,
    'Quattro Formaggi'   => 210,
    'Salami Piccante'    => 195,
    'Diavola'            => 225,
    'Classic Beef Burger'=> 230,
    'Bacon & Cheese'     => 255,
    'Caesar Salad'       => 180,
    'Smažák s hranolkami'=> 170,
];

$cena_jidla   = $ceny[$jidlo] ?? 0;
$cena_dopravy = ($doprava === 'Kuryr') ? 49 : 0;
$cena_pribor  = ($pribor  === 'Ano')   ? 5  : 0;
$cena_bezglut = ($bezgluten === 'Ano') ? 30 : 0;
$celkem       = $cena_jidla + $cena_dopravy + $cena_pribor + $cena_bezglut;

// 6. ULOŽENÍ DO DATABÁZE (povinný bod — 20 bodů)
try {
    $sql = "INSERT INTO objednavky
                (jmeno, email, telefon, ulice, mesto, psc, jidlo, doprava, pribor, bezgluten, poznamka, celkem)
            VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $db->prepare($sql);
    $stmt->execute([
        $jmeno, $email, $telefon,
        $ulice, $mesto, $psc,
        $jidlo, $doprava, $pribor, $bezgluten,
        $poznamka, $celkem
    ]);

    // Přesměrování zpět s potvrzením
    header("Location: index.php?success=1");
    exit;

} catch (PDOException $e) {
    die("Chyba při ukládání objednávky: " . $e->getMessage());
}