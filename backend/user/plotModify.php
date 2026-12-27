<?php

$plotID = (int)($_POST['plotID'] ?? 0);
$plotName = trim($_POST['plotName'] ?? '');
$plotImage = trim($_POST['plotImage'] ?? '');

if ($plotID <= 0 || $plotName === '' || $plotImage === '') {

    $_SESSION['hiba'] = 'Hiányzó vagy hibás adatok.';

    Flight::redirect('/main');
    return;
}


$stmt = $con->prepare(
    "UPDATE `téma`
     SET
        `témaNév` = ?,
        `témaKép` = ?
     WHERE `témaID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/main');
    return;
}


$stmt->bind_param(
    "ssi",
    $plotName,
    $plotImage,
    $plotID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A téma módosítása sikertelen.';

    Flight::redirect('/main');
    return;
}


$stmt->close();


Flight::redirect('/plot/' . $plotID);
return;