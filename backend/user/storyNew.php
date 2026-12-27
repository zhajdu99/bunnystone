<?php

$plotID = (int)($_POST['plotID'] ?? 0);
$storyName = trim($_POST['storyName'] ?? '');

if ($plotID <= 0 || $storyName === '') {

    $_SESSION['hiba'] = 'Kérjük, add meg a szál nevét.';

    Flight::redirect('/main');
    return;
}


$plot = getPlotByID($con, $plotID);

if ($plot === null) {

    $_SESSION['hiba'] = 'A megadott téma nem létezik.';

    Flight::redirect('/main');
    return;
}


$stmt = $con->prepare(
    "INSERT INTO `szál` (
        `szálNév`,
        `témaID`
    )
    VALUES (?, ?)"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/plot/' . $plotID);
    return;
}


$stmt->bind_param(
    "si",
    $storyName,
    $plotID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A szál létrehozása sikertelen.';

    Flight::redirect('/plot/' . $plotID);
    return;
}


$storyID = $stmt->insert_id;

$stmt->close();

$_SESSION['OK'] = 'A szál sikeresen létrehozva.';

Flight::redirect('/story/' . $storyID);
return;