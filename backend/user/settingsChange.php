<?php
$username = trim($_POST['felhasználóNév'] ?? '');
$css = $_POST['css'] ?? '';
$rendezes = $_POST['rendezes'] ?? '';

if ($username === '') {
    $_SESSION["hiba"] = "A felhasználónév nem lehet üres.";
    Flight::redirect('/settings');
    return;
}

$allowedRendezes = [
    'szálID ASC',
    'szálID DESC',
    'szálNév ASC',
    'szálNév DESC'
];

if (!in_array($rendezes, $allowedRendezes, true)) {
    $_SESSION["hiba"] = "Érvénytelen rendezési beállítás.";
    Flight::redirect('/settings');
    return;
}

$stmt = $con->prepare(
    "UPDATE `felhasználó`
     SET `Felhasználónév` = ?,
         `css` = ?,
         `rendezes` = ?
     WHERE `felhasználóID` = ?"
);

if ($stmt === false) {
    $_SESSION["hiba"] = "Adatbázis hiba történt.";
    Flight::redirect('/settings');
    return;
}

$userID = $_SESSION["userID"];
$stmt->bind_param(
    "sssi",
    $username,
    $css,
    $rendezes,
    $userID
);

if (!$stmt->execute()) {
    $stmt->close();
    $_SESSION["hiba"] = "A beállítások mentése sikertelen.";
    Flight::redirect('/settings');
    return;
}

$stmt->close();

$_SESSION["username"] = $username;
$_SESSION["rendezes"] = $rendezes;
$_SESSION["css"] = $css;


Flight::redirect('/settings');
return;