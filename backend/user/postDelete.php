<?php

$postID = (int)($_POST['postID'] ?? 0);

if ($postID <= 0) {

    $_SESSION['hiba'] = 'Érvénytelen hozzászólás.';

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
    "DELETE FROM `hsz`
     WHERE `hszID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/story/' . (int)$post->szálID);
    return;
}


$stmt->bind_param("i", $postID);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A hozzászólás törlése sikertelen.';

    Flight::redirect('/story/' . (int)$post->szálID);
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A hozzászólás sikeresen törölve.';

Flight::redirect('/story/' . (int)$post->szálID);
return;