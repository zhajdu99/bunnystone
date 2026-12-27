<?php

$locationID = (int)($_POST['locationID'] ?? 0);
$locationName = trim($_POST['locationName'] ?? '');
$locationDesc = $_POST['locationDesc'] ?? '';


if ($locationID <= 0 || $locationName === '') {

    $_SESSION['hiba'] = 'Hiányzó vagy hibás adatok.';

    Flight::redirect('/location');
    return;
}


$stmt = $con->prepare(
    "UPDATE `location`
     SET
        `locationName` = ?,
        `locationDesc` = ?
     WHERE `locationID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/locationModify/' . $locationID);
    return;
}


$stmt->bind_param(
    "ssi",
    $locationName,
    $locationDesc,
    $locationID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A helyszín módosítása sikertelen.';

    Flight::redirect('/locationModify/' . $locationID);
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A helyszín sikeresen módosítva.';

Flight::redirect('/location');
return;