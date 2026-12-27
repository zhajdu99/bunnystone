<?php

$toolName = trim($_POST['toolName'] ?? '');
$toolDesc = $_POST['toolDesc'] ?? '';


if ($toolName === '') {

    $_SESSION['hiba'] = 'A tárgy neve kötelező.';

    Flight::redirect('/tool/new');
    return;
}


$stmt = $con->prepare(
    "INSERT INTO `tool`
    (
        `toolName`,
        `toolDesc`
    )
    VALUES (?, ?)"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/tool/new');
    return;
}


$stmt->bind_param(
    "ss",
    $toolName,
    $toolDesc
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A tárgy létrehozása sikertelen.';

    Flight::redirect('/tool/new');
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A tárgy sikeresen létrehozva.';

Flight::redirect('/tool');
return;