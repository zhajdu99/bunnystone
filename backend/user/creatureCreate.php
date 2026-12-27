<?php

$speciesName = trim($_POST['fajNév'] ?? '');
$speciesColor = trim($_POST['fajSzín'] ?? '');
$speciesDescription = $_POST['fajLeiras'] ?? '';

$ageFree = isset($_POST['kortalan'])
    ? 'on'
    : 'off';


if ($speciesName === '') {

    $_SESSION['hiba'] = 'A faj neve kötelező.';

    Flight::redirect('/creature/new');
    return;
}


$stmt = $con->prepare(
    "INSERT INTO `faj`
    (
        `fajNév`,
        `fajSzín`,
        `fajLeiras`,
        `kortalan`
    )
    VALUES (?, ?, ?, ?)"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/creature/new');
    return;
}


$stmt->bind_param(
    "ssss",
    $speciesName,
    $speciesColor,
    $speciesDescription,
    $ageFree
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A faj létrehozása sikertelen.';

    Flight::redirect('/creature/new');
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A faj sikeresen létrehozva.';

Flight::redirect('/creature');
return;