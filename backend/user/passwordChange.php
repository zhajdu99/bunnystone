<?php

$username = trim($_POST['uName'] ?? '');
$newPassword = $_POST['newPassword'] ?? '';


if ($username === '') {

    $_SESSION["hiba"] = "Kérjük, add meg a felhasználónevet.";

    Flight::redirect('/password-change');
    return;
}


$stmt = $con->prepare(
    "SELECT `felhasználóID`, `Felhasználónév`
     FROM `felhasználó`
     WHERE `Felhasználónév` = ?"
);


if ($stmt === false) {
    $_SESSION["hiba"] = "Adatbázis hiba történt.";
    Flight::redirect('/password-change');
    return;
}
$stmt->bind_param("s", $username);
if (!$stmt->execute()) {
    $stmt->close();
    $_SESSION["hiba"] = "Adatbázis hiba történt.";
    Flight::redirect('/password-change');
    return;
}
$result = $stmt->get_result();


if ($result->num_rows === 0) {
    $stmt->close();
    $_SESSION["hiba"] = "A megadott felhasználónév nem található.";
    Flight::redirect('/password-change');
    return;
}
$row = $result->fetch_object();
$stmt->close();


$passwordHash = password_hash(
    $newPassword,
    PASSWORD_DEFAULT
);


$stmt = $con->prepare(
    "UPDATE `felhasználó`
     SET `Jelszó` = ?
     WHERE `felhasználóID` = ?"
);


if ($stmt === false) {
    $_SESSION["hiba"] = "Adatbázis hiba történt.";
    Flight::redirect('/password-change');
    return;
}


$stmt->bind_param(
    "si",
    $passwordHash,
    $row->felhasználóID
);


if (!$stmt->execute()) {
    $stmt->close();
    $_SESSION["hiba"] = "A jelszó módosítása sikertelen.";
    Flight::redirect('/password-change');
    return;
}


$stmt->close();


$_SESSION["OK"] = "A jelszavad sikeresen megváltozott.";
Flight::redirect('/');
return;
