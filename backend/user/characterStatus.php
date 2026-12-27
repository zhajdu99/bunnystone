<?php

$statusNames = $_POST['statusName'] ?? [];
$statusOrders = $_POST['statusOrder'] ?? [];


if (!is_array($statusNames) || !is_array($statusOrders)) {

    $_SESSION["hiba"] = "Érvénytelen adatok.";

    Flight::redirect('/settings');
    return;
}


$stmt = $con->prepare(
    "UPDATE `karakter_statusz`
     SET `statuszNev` = ?,
         `sorrend` = ?
     WHERE `statuszID` = ?"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect('/settings');
    return;
}


foreach ($statusNames as $statusID => $statusName) {

    $statusID = (int)$statusID;
    $statusName = trim($statusName);

    if ($statusID <= 0 || $statusName === '') {
        continue;
    }

    $statusOrder = (int)($statusOrders[$statusID] ?? 0);

    $stmt->bind_param(
        "sii",
        $statusName,
        $statusOrder,
        $statusID
    );

    if (!$stmt->execute()) {

        $stmt->close();

        $_SESSION["hiba"] = "A státuszok mentése sikertelen.";

        Flight::redirect('/settings');
        return;
    }
}


$stmt->close();

$_SESSION["OK"] = "A karakter státuszok sikeresen módosítva.";

Flight::redirect('/settings');
return;