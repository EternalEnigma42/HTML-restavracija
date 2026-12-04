<?php
// Obrazec za rezervacijo z izbiro hrane (košarica se hrani v piškotku "cart")
require_once "db.php";

$jedi = $pdo->query("SELECT id, ime, kategorija, cena FROM jedi ORDER BY kategorija, ime")
            ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="sl-SI">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Rezervacija</title>
</head>
<body>
    <header>
        <h1 id="naslov">HRANA</h1>
        <nav id="kazalo">
            <a href="osnovna.html"><button id="domov">DOMOV</button></a>
            <a href="jedilink.html"><button id="jedilnik">JEDILNIK</button></a>
            <a href="oNas.html"><button id="oNas">O NAS</button></a>
            <a href="kontakt.html"><button id="kontakt">KONTAKT</button></a>
            <button id="rezervacija"><b>REZERVACIJA</b></button>
        </nav>
    </header>
    <main>
        <section class="besedilo">
            <h2>REZERVACIJA</h2>
            <p>Izberite hrano in izpolnite obrazec.</p>

            <h3>Izbira hrane</h3>
            <div id="jedi">
                <?php foreach ($jedi as $j): ?>
                    <div class="jed" data-id="<?= $j["id"] ?>" data-cena="<?= $j["cena"] ?>">
                        <span class="jed-ime">
                            <?= htmlspecialchars($j["ime"]) ?>
                            (<?= htmlspecialchars($j["kategorija"]) ?>)
                            – <?= number_format($j["cena"], 2) ?> EUR
                        </span>
                        <span class="kolicina-kontrola">
                            <button type="button" class="minus" data-id="<?= $j["id"] ?>">−</button>
                            <span class="kolicina">0</span>
                            <button type="button" class="plus" data-id="<?= $j["id"] ?>">+</button>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
            <p>Skupaj za hrano: <b id="skupaj">0.00</b> EUR</p>

            <form action="shrani.php" method="post">
                <label for="ime">Ime in priimek</label>
                <input type="text" id="ime" name="ime" required>

                <label for="tel">Telefon</label>
                <input type="tel" id="tel" name="tel" required>

                <label for="datum">Datum</label>
                <input type="date" id="datum" name="datum" required>

                <label for="ura">Ura</label>
                <input type="time" id="ura" name="ura" min="11:00" max="21:00" required>

                <label for="osebe">Število oseb</label>
                <select id="osebe" name="osebe">
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <option><?= $i ?></option>
                    <?php endfor; ?>
                </select>

                <label for="opomba">Opomba</label>
                <textarea id="opomba" name="opomba" rows="3"></textarea>

                <button type="submit" class="glavni">Rezerviraj</button>
            </form>
        </section>
    </main>

    <script>
        // Košarica v piškotku "cart": { "id_jedi": količina }
        function preberiKosarico() {
            const m = document.cookie.match(/(?:^|;\s*)cart=([^;]*)/);
            if (!m) return {};
            try {
                return JSON.parse(decodeURIComponent(m[1])) || {};
            } catch (e) {
                return {};
            }
        }

        function zapisiKosarico(k) {
            document.cookie = "cart=" + encodeURIComponent(JSON.stringify(k))
                + "; path=/; max-age=" + (60 * 60 * 24 * 30);
        }

        function osvezi() {
            const k = preberiKosarico();
            let skupaj = 0;
            document.querySelectorAll("#jedi .jed").forEach(function (el) {
                const kol = k[el.dataset.id] || 0;
                el.querySelector(".kolicina").textContent = kol;
                skupaj += kol * parseFloat(el.dataset.cena);
            });
            document.getElementById("skupaj").textContent = skupaj.toFixed(2);
        }

        document.querySelectorAll("#jedi button").forEach(function (btn) {
            btn.addEventListener("click", function () {
                const k = preberiKosarico();
                const id = btn.dataset.id;
                let kol = (k[id] || 0) + (btn.classList.contains("plus") ? 1 : -1);
                kol = Math.max(0, Math.min(100, kol));
                if (kol === 0) {
                    delete k[id];
                } else {
                    k[id] = kol;
                }
                zapisiKosarico(k);
                osvezi();
            });
        });

        osvezi();
    </script>
</body>
</html>
