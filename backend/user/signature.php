<?php

$storyID = (int)($_POST['storyID'] ?? 0);
$characterID = (int)($_POST['characterID'] ?? 0);
$signo = $_POST['signo'] ?? '';


if ($storyID <= 0 || $characterID <= 0) {

    $_SESSION['hiba'] = 'Hiányzó vagy hibás adatok.';

    Flight::redirect('/main');
    return;
}


$story = getStoryByID($con, $storyID);

if ($story === null) {

    $_SESSION['hiba'] = 'A megadott szál nem létezik.';

    Flight::redirect('/main');
    return;
}


$stmt = $con->prepare(
    "SELECT `multiID`
     FROM `multi`
     WHERE `multiID` = ?
       AND `userID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/post/signature/' . $storyID);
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

    Flight::redirect('/post/signature/' . $storyID);
    return;
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    $stmt->close();

    $_SESSION['hiba'] = 'A kiválasztott karakter nem használható.';

    Flight::redirect('/post/signature/' . $storyID);
    return;
}

$stmt->close();


$signoTop = $signo;
$signoBottom = '';

if (str_contains($signo, '<p>@</p>')) {

    $parts = explode('<p>@</p>', $signo, 2);

    $signoTop = $parts[0];
    $signoBottom = $parts[1];
}


if (!saveSigno(
    $con,
    $storyID,
    $characterID,
    $signoTop,
    $signoBottom
)) {

    $_SESSION['hiba'] = 'A címzés mentése sikertelen.';

    Flight::redirect('/post/signature/' . $storyID);
    return;
}


$_SESSION['OK'] = 'A címzés sikeresen mentve.';

Flight::redirect('/story/' . $storyID);
return;