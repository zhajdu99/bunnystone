<?php

$plotName = trim($_POST['plotName'] ?? '');
$plotImage = trim($_POST['plotImage'] ?? '');

if ($plotName === '' || $plotImage === '') {

    $_SESSION['hiba'] = 'Kérjük, töltsd ki az összes mezőt.';

    Flight::redirect('/new-plot');
    return;
}


$stmt = $con->prepare(
    "INSERT INTO `téma` (
        `témaNév`,
        `témaKép`
    )
    VALUES (?, ?)"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/new-plot');
    return;
}


$stmt->bind_param(
    "ss",
    $plotName,
    $plotImage
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A téma létrehozása sikertelen.';

    Flight::redirect('/new-plot');
    return;
}


$plotID = $stmt->insert_id;

$stmt->close();

$_SESSION['OK'] = 'A téma sikeresen létrehozva.';

Flight::redirect('/plot/' . $plotID);
return;