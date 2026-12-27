<?php

$postID = (int)($_POST['postID'] ?? 0);

$characterID = (int)($_POST['characterID'] ?? 0);

$imageURL = trim($_POST['imageURL'] ?? '');
$description = $_POST['description'] ?? '';
$likes = max(0, (int)($_POST['likes'] ?? 0));

$userID = (int)$_SESSION['userID'];


// Poszt ID ellenőrzése
if ($postID <= 0) {

    $_SESSION["hiba"] = "Érvénytelen bejegyzés.";

    Flight::redirect('/feed');
    return;
}


// Karakter ellenőrzése
if ($characterID <= 0) {

    $_SESSION["hiba"] = "Érvénytelen karakter.";

    Flight::redirect("/feed/post/$postID/edit");
    return;
}


// Kép URL ellenőrzése
if ($imageURL === '') {

    $_SESSION["hiba"] = "A kép URL megadása kötelező.";

    Flight::redirect("/feed/post/$postID/edit");
    return;
}


// Ellenőrizzük, hogy a karakter
// a bejelentkezett felhasználóhoz tartozik-e.
$stmt = $con->prepare(
    "SELECT `multiID`
     FROM `multi`
     WHERE `multiID` = ?
       AND `userID` = ?"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect("/feed/post/$postID/edit");
    return;
}


$stmt->bind_param(
    "ii",
    $characterID,
    $userID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION["hiba"] = "A karakter ellenőrzése sikertelen.";

    Flight::redirect("/feed/post/$postID/edit");
    return;
}


$result = $stmt->get_result();


if ($result === false || $result->num_rows === 0) {

    $stmt->close();

    $_SESSION["hiba"] = "Ez a karakter nem tartozik hozzád.";

    Flight::redirect("/feed/post/$postID/edit");
    return;
}


$stmt->close();


// Ellenőrizzük, hogy a poszt valóban
// ehhez a felhasználóhoz tartozó karakterhez tartozik-e.
$stmt = $con->prepare(
    "SELECT p.`instagramPosztID`
     FROM `instagram_poszt` p
     INNER JOIN `multi` m
        ON m.`multiID` = p.`multiID`
     WHERE p.`instagramPosztID` = ?
       AND p.`multiID` = ?
       AND m.`userID` = ?"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect('/feed');
    return;
}


$stmt->bind_param(
    "iii",
    $postID,
    $characterID,
    $userID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION["hiba"] = "A bejegyzés ellenőrzése sikertelen.";

    Flight::redirect('/feed');
    return;
}


$result = $stmt->get_result();


if ($result === false || $result->num_rows === 0) {

    $stmt->close();

    $_SESSION["hiba"] =
        "Ez a bejegyzés nem tartozik a kiválasztott karakterhez.";

    Flight::redirect('/feed');
    return;
}


$stmt->close();


// Instagram-poszt módosítása
$stmt = $con->prepare(
    "UPDATE `instagram_poszt`
     SET
        `multiID` = ?,
        `kepURL` = ?,
        `leiras` = ?,
        `likeok` = ?
     WHERE `instagramPosztID` = ?"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect("/feed/post/$postID/edit");
    return;
}


$stmt->bind_param(
    "issii",
    $characterID,
    $imageURL,
    $description,
    $likes,
    $postID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION["hiba"] =
        "A bejegyzés módosítása sikertelen.";

    Flight::redirect("/feed/post/$postID/edit");
    return;
}


$stmt->close();


Flight::redirect("/character/$characterID");

return;