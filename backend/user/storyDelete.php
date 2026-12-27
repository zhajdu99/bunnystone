<?php

$storyID = (int)($_POST['storyID'] ?? 0);
$plotID = (int)($_POST['plotID'] ?? 0);

if ($storyID <= 0) {

    $_SESSION['hiba'] = 'Érvénytelen szál.';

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
    "DELETE FROM `hsz`
     WHERE `szálID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/plot/' . (int)$story->témaID);
    return;
}

$stmt->bind_param("i", $storyID);

if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A hozzászólások törlése sikertelen.';

    Flight::redirect('/plot/' . (int)$story->témaID);
    return;
}

$stmt->close();


$stmt = $con->prepare(
    "DELETE FROM `szál`
     WHERE `szálID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/plot/' . (int)$story->témaID);
    return;
}

$stmt->bind_param("i", $storyID);

if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A szál törlése sikertelen.';

    Flight::redirect('/plot/' . (int)$story->témaID);
    return;
}

$stmt->close();


$_SESSION['OK'] = 'A szál sikeresen törölve.';

Flight::redirect('/plot/' . (int)$story->témaID);
return;