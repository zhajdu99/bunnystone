<?php

$storyID = (int)($_POST['storyID'] ?? 0);
$storyName = trim($_POST['storyName'] ?? '');
$plotID = (int)($_POST['plotID'] ?? 0);

if ($storyID <= 0 || $storyName === '' || $plotID <= 0) {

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


$plot = getPlotByID($con, $plotID);

if ($plot === null) {

    $_SESSION['hiba'] = 'A megadott téma nem létezik.';

    Flight::redirect('/storyModify/' . $storyID);
    return;
}


$stmt = $con->prepare(
    "UPDATE `szál`
     SET
        `szálNév` = ?,
        `témaID` = ?
     WHERE `szálID` = ?"
);

if ($stmt === false) {

    $_SESSION['hiba'] = 'Adatbázis hiba történt.';

    Flight::redirect('/storyModify/' . $storyID);
    return;
}


$stmt->bind_param(
    "sii",
    $storyName,
    $plotID,
    $storyID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION['hiba'] = 'A szál módosítása sikertelen.';

    Flight::redirect('/storyModify/' . $storyID);
    return;
}


$stmt->close();

$_SESSION['OK'] = 'A szál sikeresen módosítva.';

Flight::redirect('/story/' . $storyID);
return;