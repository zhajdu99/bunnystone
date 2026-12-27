<?php

$characterID = (int)($_POST['characterID'] ?? 0);

$imageURL = trim($_POST['imageURL'] ?? '');
$description = $_POST['description'] ?? '';

$userID = (int)$_SESSION['userID'];


if ($characterID <= 0) {

    $_SESSION["hiba"] = "Érvénytelen karakter.";

    Flight::redirect('/instaStory/new');
    return;
}


if ($imageURL === '') {

    $_SESSION["hiba"] = "A kép URL megadása kötelező.";

    Flight::redirect('/instaStory/new');
    return;
}


$stmt = $con->prepare(
    "SELECT `multiID`
     FROM `multi`
     WHERE `multiID` = ?
       AND `userID` = ?"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect('/instaStory/new');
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

    Flight::redirect('/instaStory/new');
    return;
}


$result = $stmt->get_result();


if ($result === false || $result->num_rows === 0) {

    $stmt->close();

    $_SESSION["hiba"] = "Ez a karakter nem tartozik hozzád.";

    Flight::redirect('/instaStory/new');
    return;
}


$stmt->close();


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


$datum = date('Y-m-d H:i:s');
$lejart = date('Y-m-d H:i:s', strtotime('+24 hours'));


// Instagram-sztori létrehozása.
$stmt = $con->prepare(
    "INSERT INTO `instagram_sztori`
    (
        `multiID`,
        `kepURL`,
        `leiras`,
        `datum`,
        `lejart`
    )
    VALUES (?, ?, ?, ?, ?)"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect('/instaStory/new');
    return;
}


$stmt->bind_param(
    "issss",
    $characterID,
    $imageURL,
    $description,
    $datum,
    $lejart
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION["hiba"] =
        "A sztori létrehozása sikertelen.";

    Flight::redirect('/instaStory/new');
    return;
}


$stmt->close();


Flight::redirect("/feed");
return;