<?php

$speciesID = (int)($_POST['speciesID'] ?? 0);
$speciesName = trim($_POST['fajNév'] ?? '');
$speciesColor = trim($_POST['fajSzín'] ?? '');
$speciesDescription = $_POST['fajLeiras'] ?? '';

$ageFree = isset($_POST['kortalan'])
    ? 'on'
    : 'off';


if ($speciesID <= 0 || $speciesName === '') {

    $_SESSION['hiba'] = 'Hiányzó vagy hibás adatok.';

    Flight::redirect('/creature');
    return;
}


$stmt = $con->prepare(
    "UPDATE `faj`
     SET
        `fajNév` = ?,
        `fajSzín` = ?,
        `fajLeiras` = ?,
        `kortalan` = ?
     WHERE `fajID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/creatureModify/' . $speciesID);
    return;
}


$stmt->bind_param(
    "ssssi",
    $speciesName,
    $speciesColor,
    $speciesDescription,
    $ageFree,
    $speciesID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A faj módosítása sikertelen.';

    Flight::redirect('/creatureModify/' . $speciesID);
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A faj sikeresen módosítva.';

Flight::redirect('/creature');
return;