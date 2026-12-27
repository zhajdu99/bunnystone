<?php
$fejlec = "SELECT `cssTipus` FROM `css`";
$fejlecResult = $con->query($fejlec);

if ($fejlecResult === false) {
    $_SESSION["hiba"] = "Nem sikerült lekérni a fejléc beállításokat.";
    Flight::redirect('/settings');
    return;
}


$stmt = $con->prepare(
    "UPDATE `css`
     SET `cssFejlec` = ?
     WHERE `cssTipus` = ?"
);


if ($stmt === false) {
    $_SESSION["hiba"] = "Adatbázis hiba történt.";
    Flight::redirect('/settings');
    return;
}

while ($sor = $fejlecResult->fetch_object()) {
    $cssTipus = $sor->cssTipus;
    if (!isset($_POST[$cssTipus])) {
        continue;
    }
    $cssFejlec = trim($_POST[$cssTipus]);
    $stmt->bind_param(
        "ss",
        $cssFejlec,
        $cssTipus
    );
    $stmt->execute();
}

$stmt->close();

Flight::redirect('/settings');
return;