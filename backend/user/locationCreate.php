<?php

$locationName = trim($_POST['locationName'] ?? '');
$locationDesc = $_POST['locationDesc'] ?? '';


if ($locationName === '') {

    $_SESSION['hiba'] = 'A helyszín neve kötelező.';

    Flight::redirect('/location/new');
    return;
}


$stmt = $con->prepare(
    "INSERT INTO `location`
    (
        `locationName`,
        `locationDesc`
    )
    VALUES (?, ?)"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/location/new');
    return;
}


$stmt->bind_param(
    "ss",
    $locationName,
    $locationDesc
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A helyszín létrehozása sikertelen.';

    Flight::redirect('/location/new');
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A helyszín sikeresen létrehozva.';

Flight::redirect('/location');
return;