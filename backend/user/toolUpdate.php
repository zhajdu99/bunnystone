<?php

$toolID = (int)($_POST['toolID'] ?? 0);
$toolName = trim($_POST['toolName'] ?? '');
$toolDesc = $_POST['toolDesc'] ?? '';


if ($toolID <= 0 || $toolName === '') {

    $_SESSION['hiba'] = 'Hiányzó vagy hibás adatok.';

    Flight::redirect('/tool');
    return;
}


$stmt = $con->prepare(
    "UPDATE `tool`
     SET
        `toolName` = ?,
        `toolDesc` = ?
     WHERE `toolID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/toolModify/' . $toolID);
    return;
}


$stmt->bind_param(
    "ssi",
    $toolName,
    $toolDesc,
    $toolID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A tárgy módosítása sikertelen.';

    Flight::redirect('/toolModify/' . $toolID);
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A tárgy sikeresen módosítva.';

Flight::redirect('/tool');
return;