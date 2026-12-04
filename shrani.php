<?php
// Shrani rezervacijo in izbrano hrano iz košarice (piškotek "cart") v bazo
require_once "db.php";

$ime    = trim($_POST["ime"] ?? "");
$tel    = trim($_POST["tel"] ?? "");
$datum  = $_POST["datum"] ?? "";
$ura    = $_POST["ura"] ?? "";
$osebe  = (int)($_POST["osebe"] ?? 0);
$opomba = trim($_POST["opomba"] ?? "");

$veljavenDatum = preg_match('/^\d{4}-\d{2}-\d{2}$/', $datum);
$veljavnaUra   = preg_match('/^\d{2}:\d{2}$/', $ura) && $ura >= "11:00" && $ura <= "21:00";

if ($ime === "" || $tel === "" || !$veljavenDatum || !$veljavnaUra || $osebe < 1 || $osebe > 8) {
    http_response_code(400);
    exit("Neveljavni podatki. <a href='rezervacija.php'>Nazaj na rezervacijo</a>");
}

// Košarica iz piškotka: { "id_jedi": količina }
$kosarica = json_decode($_COOKIE["cart"] ?? "{}", true);
if (!is_array($kosarica)) {
    $kosarica = [];
}

// Preveri jedi v bazi in zapiši ceno ob naročilu
$izbrano = []; // id_jedi => ["ime", "kolicina", "cena"]
$poizvedba = $pdo->prepare("SELECT ime, cena FROM jedi WHERE id = ?");
foreach ($kosarica as $jid => $kol) {
    $kol = max(0, min(100, (int)$kol));
    if ($kol === 0) {
        continue;
    }
    $poizvedba->execute([(int)$jid]);
    $jed = $poizvedba->fetch(PDO::FETCH_ASSOC);
    if (!$jed) {
        continue; // neobstoječa jed
    }
    $izbrano[(int)$jid] = ["ime" => $jed["ime"], "kolicina" => $kol, "cena" => $jed["cena"]];
}

// Rezervacija in jedi se shranita skupaj
try {
    $pdo->beginTransaction();

    $pdo->prepare("INSERT INTO rezervacije (ime, tel, datum, ura, osebe, opomba) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$ime, $tel, $datum, $ura, $osebe, $opomba]);
    $rid = (int)$pdo->lastInsertId();

    $vstavi = $pdo->prepare("INSERT INTO rezervacija_jedi (rezervacija_id, jed_id, kolicina, cena) VALUES (?, ?, ?, ?)");
    foreach ($izbrano as $jid => $p) {
        $vstavi->execute([$rid, $jid, $p["kolicina"], $p["cena"]]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

// Košarico po uspešnem naročilu izbriši iz piškotka
setcookie("cart", "", time() - 3600, "/");

$skupaj = 0;
foreach ($izbrano as $p) {
    $skupaj += $p["kolicina"] * $p["cena"];
}
?>
<!DOCTYPE html>
<html lang="sl-SI">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Hvala</title>
</head>
<body>
    <main>
        <h1>Hvala!</h1>
        <p>Vaša rezervacija je shranjena.</p>

        <?php if ($izbrano): ?>
            <ul>
                <?php foreach ($izbrano as $p): ?>
                    <li>
                        <?= htmlspecialchars($p["ime"]) ?> × <?= $p["kolicina"] ?>
                        = <?= number_format($p["kolicina"] * $p["cena"], 2) ?> EUR
                    </li>
                <?php endforeach; ?>
            </ul>
            <p><b>Skupaj za hrano: <?= number_format($skupaj, 2) ?> EUR</b></p>
        <?php endif; ?>

        <a href="osnovna.html">Nazaj na domačo stran</a>
    </main>
</body>
</html>
