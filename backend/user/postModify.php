<?php

$postID = (int)($_POST['postID'] ?? 0);
$postText = trim($_POST['postText'] ?? '');

if ($postID <= 0 || $postText === '') {

    $_SESSION['hiba'] = 'A hozzászólás nem lehet üres.';

    Flight::redirect('/main');
    return;
}


$post = getPostByID($con, $postID);

if ($post === null) {

    $_SESSION['hiba'] = 'A megadott hozzászólás nem létezik.';

    Flight::redirect('/main');
    return;
}


$stmt = $con->prepare(
    "UPDATE `hsz`
     SET `hszSzoveg` = ?
     WHERE `hszID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/postModify/' . $postID);
    return;
}


$stmt->bind_param(
    "si",
    $postText,
    $postID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A hozzászólás módosítása sikertelen.';

    Flight::redirect('/postModify/' . $postID);
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A hozzászólás sikeresen módosítva.';

Flight::redirect('/story/' . (int)$post->szálID);
return;