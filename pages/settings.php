<h1 class="pb-4">Beállítások</h1>
<h3>Profil</h3>
<?php
if (isset($_SESSION["hiba"]) && !empty($_SESSION["hiba"])) {
    echo "<span style='font-weight:bold;color:red'>"
        . htmlspecialchars($_SESSION["hiba"])
        . "</span>";

    unset($_SESSION["hiba"]);
} ?>
<form action="/settingsChange" method="post">
    <label for="felhasználóNév">Felhasználónév:</label>
    <input
        type="text"
        class="form-control"
        name="felhasználóNév"
        id="felhasználóNév"
        value="<?php echo htmlspecialchars($_SESSION['username']); ?>"> <br>

    <label for="rendezes">Szálak rendezése: </label>
    <select name="rendezes" id="rendezes" class="form-control">

        <option
            value="szálID ASC"
            <?php echo $_SESSION['rendezes'] === 'szálID ASC' ? 'selected' : ''; ?>>
            Dátum szerint növekvő
        </option>

        <option
            value="szálID DESC"
            <?php echo $_SESSION['rendezes'] === 'szálID DESC' ? 'selected' : ''; ?>>
            Dátum szerint csökkenő
        </option>

        <option
            value="szálNév ASC"
            <?php echo $_SESSION['rendezes'] === 'szálNév ASC' ? 'selected' : ''; ?>>
            Név szerint növekvő
        </option>

        <option
            value="szálNév DESC"
            <?php echo $_SESSION['rendezes'] === 'szálNév DESC' ? 'selected' : ''; ?>>
            Név szerint csökkenő
        </option>

    </select><br>

    <label for="css">Téma:</label>

    <select name="css" id="css" class="form-control">

        <option value="alap" <?php echo $_SESSION['css'] === 'alap' ? 'selected' : ''; ?>>
            Világos
        </option>

        <option value="dark" <?php echo $_SESSION['css'] === 'dark' ? 'selected' : ''; ?>>
            Sötét
        </option>

    </select>

    <input type="submit" value="Mentés" class="btn btn-secondary m-4">
</form>
<hr>
<h3>Oldal</h3>
<form action="/layout-settings" method="post">
    <label for="fejlec">Fejléc:</label><br>
    <?php
    $fejlec = "SELECT * FROM css";
    $fejlecResult = $con->query($fejlec);
    while ($csssor = $fejlecResult->fetch_object()) {
        if ($_SESSION["css"] == $csssor->cssTipus) {
            echo '<div class="row p-2"><label for="alap" class="col-auto p-2 ml-3">Világos fejléc:</label>';
            echo '<input class="form-control col" type="text" name="' . $csssor->cssTipus . '" id="' . $csssor->cssTipus . '" value="' . $csssor->cssFejlec . '" ></div>';
        }
    }
    ?>
    <input type="submit" value="Mentés" class="btn btn-secondary m-4">
</form>
<hr>

<h3>Karakter státuszok</h3>

<?php

$statuses = $statuses ?? [];

?>

<form action="/character-status-settings" method="post">

    <?php foreach ($statuses as $status): ?>

        <div class="row align-items-center mb-2">

            <div class="col-lg-2">
                <strong>
                    <?php echo htmlspecialchars($status->statuszKod); ?>
                </strong>
            </div>

            <div class="col-lg-6">

                <input
                    type="text"
                    class="form-control"
                    name="statusName[<?php echo (int)$status->statuszID; ?>]"
                    value="<?php echo htmlspecialchars($status->statuszNev); ?>"
                    required>

            </div>

            <div class="col-lg-2">

                <input
                    type="number"
                    class="form-control"
                    name="statusOrder[<?php echo (int)$status->statuszID; ?>]"
                    value="<?php echo (int)$status->sorrend; ?>"
                    min="0"
                    required>

            </div>

        </div>

    <?php endforeach; ?>

    <input
        type="submit"
        value="Mentés"
        class="btn btn-secondary m-4">

</form>