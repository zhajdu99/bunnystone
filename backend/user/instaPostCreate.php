<?php

$characterID = (int)($_POST['characterID'] ?? 0);

$imageURL = trim($_POST['imageURL'] ?? '');
$description = $_POST['description'] ?? '';
$likes = max(0, (int)($_POST['likes'] ?? 0));

$userID = (int)$_SESSION['userID'];


// Karakter ellenőrzése
if ($characterID <= 0) {

    $_SESSION["hiba"] = "Érvénytelen karakter.";

    Flight::redirect('/feed/new');
    return;
}


// Kép URL ellenőrzése
if ($imageURL === '') {

    $_SESSION["hiba"] = "A kép URL megadása kötelező.";

    Flight::redirect('/feed/new');
    return;
}


// Ellenőrizzük, hogy a karakter
// valóban a bejelentkezett felhasználóhoz tartozik.
$stmt = $con->prepare(
    "SELECT `multiID`
     FROM `multi`
     WHERE `multiID` = ?
       AND `userID` = ?"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect('/feed/new');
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

    Flight::redirect('/feed/new');
    return;
}


$result = $stmt->get_result();


if ($result === false || $result->num_rows === 0) {

    $stmt->close();

    $_SESSION["hiba"] = "Ez a karakter nem tartozik hozzád.";

    Flight::redirect('/feed/new');
    return;
}


$stmt->close();


// Ellenőrizzük, hogy a karakterhez tartozik-e Instagram-profil.
$instagramProfile = getInstagramProfile(
    $con,
    $characterID
);


if ($instagramProfile === null) {

    $_SESSION["hiba"] =
        "Ehhez a karakterhez még nincs Instagram profil.";

    Flight::redirect("/character/$characterID/edit");
    return;
}


// Instagram-bejegyzés létrehozása.
// Az instagram_poszt táblában a multiID kapcsolja
// a bejegyzést a karakterhez.
$stmt = $con->prepare(
    "INSERT INTO `instagram_poszt`
    (
        `multiID`,
        `kepURL`,
        `leiras`,
        `likeok`
    )
    VALUES (?, ?, ?, ?)"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect('/feed/new');
    return;
}


$stmt->bind_param(
    "issi",
    $characterID,
    $imageURL,
    $description,
    $likes
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION["hiba"] =
        "A bejegyzés létrehozása sikertelen.";

    Flight::redirect('/feed/new');
    return;
}


$stmt->close();


Flight::redirect("/feed");
return;