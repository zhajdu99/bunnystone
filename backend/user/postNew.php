<?php

$storyID = (int)($_POST['storyID'] ?? 0);
$characterID = (int)($_POST['characterID'] ?? 0);
$postText = trim($_POST['postText'] ?? '');

if ($storyID <= 0 || $characterID <= 0 || $postText === '') {

    $_SESSION['hiba'] = 'Kérjük, töltsd ki az összes mezőt.';

    Flight::redirect('/story/' . $storyID);
    return;
}


// Ellenőrizzük, hogy a szál létezik-e
$story = getStoryByID($con, $storyID);

if ($story === null) {

    $_SESSION['hiba'] = 'A megadott szál nem létezik.';

    Flight::redirect('/main');
    return;
}


// Ellenőrizzük, hogy a kiválasztott karakter
// a bejelentkezett felhasználóhoz tartozik-e
$stmt = $con->prepare(
    "SELECT `multiID`
     FROM `multi`
     WHERE `multiID` = ?
       AND `userID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/story/' . $storyID);
    return;
}

$userID = (int)$_SESSION['userID'];

$stmt->bind_param(
    "ii",
    $characterID,
    $userID
);

if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/story/' . $storyID);
    return;
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    $stmt->close();

    $_SESSION['hiba'] = 'A kiválasztott karakter nem használható.';

    Flight::redirect('/story/' . $storyID);
    return;
}

$stmt->close();


// Hozzászólás létrehozása
$stmt = $con->prepare(
    "INSERT INTO `hsz` (
        `szálID`,
        `multiID`,
        `hszSzoveg`,
        `hszDatum`
    )
    VALUES (?, ?, ?, NOW())"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/story/' . $storyID);
    return;
}

$stmt->bind_param(
    "iis",
    $storyID,
    $characterID,
    $postText
);

if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A hozzászólás mentése sikertelen.';

    Flight::redirect('/story/' . $storyID);
    return;
}

$stmt->close();

$_SESSION['OK'] = 'A hozzászólás sikeresen elküldve.';

Flight::redirect('/story/' . $storyID);
return;