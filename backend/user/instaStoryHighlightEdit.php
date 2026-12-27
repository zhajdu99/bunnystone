<?php

$albumID = (int)($_POST['albumID'] ?? 0);
$characterID = (int)($_POST['characterID'] ?? 0);

$name = trim($_POST['name'] ?? '');
$coverURL = trim($_POST['coverURL'] ?? '');

$storyIDs = $_POST['storyIDs'] ?? [];


// Alapvető ellenőrzések

if ($albumID <= 0 || $characterID <= 0) {

    $_SESSION["hiba"] = "Érvénytelen kiemelés.";

    Flight::redirect('/protagonists');
    return;
}

if ($name === '') {

    $_SESSION["hiba"] = "A kiemelés neve nem lehet üres.";

    Flight::redirect(
        '/instaStory/highlight/' . $albumID . '/edit'
    );

    return;
}


// Highlight lekérése

$highlight = getInstagramStoryAlbumByID(
    $con,
    $albumID
);

if ($highlight === null) {

    $_SESSION["hiba"] = "A kiemelés nem található.";

    Flight::redirect('/protagonists');
    return;
}


// A Highlight karakterének ellenőrzése

if ((int)$highlight->multiID !== $characterID) {

    $_SESSION["hiba"] = "Érvénytelen karakter.";

    Flight::redirect('/protagonists');
    return;
}


// Story ID-k megtisztítása

$cleanStoryIDs = [];

foreach ($storyIDs as $storyID) {
    $storyID = (int)$storyID;

    if ($storyID > 0) {
        $cleanStoryIDs[] = $storyID;
    }
}

$cleanStoryIDs = array_values(array_unique($cleanStoryIDs));

/*
 * Ha nincs egyetlen kiválasztott sztori sem,
 * akkor a teljes kiemelést töröljük.
 */
if (empty($cleanStoryIDs)) {

    $stmt = $con->prepare(
        "DELETE FROM `instagram_sztori_album_elem`
         WHERE `instagramSztoriAlbumID` = ?"
    );
    $stmt->bind_param("i", $albumID);
    $stmt->execute();
    $stmt->close();

    $stmt = $con->prepare(
        "DELETE FROM `instagram_sztori_album`
         WHERE `instagramSztoriAlbumID` = ?"
    );
    $stmt->bind_param("i", $albumID);
    $stmt->execute();
    $stmt->close();

    Flight::redirect('/character/' . $characterID);
    return;
}

$coverURLValue = $coverURL !== '' ? $coverURL : null;


// Highlight adatainak frissítése

$coverURLValue = $coverURL !== ''
    ? $coverURL
    : null;

$stmt = $con->prepare(
    "UPDATE `instagram_sztori_album`
     SET
        `nev` = ?,
        `boritoURL` = ?
     WHERE `instagramSztoriAlbumID` = ?"
);

$stmt->bind_param(
    "ssi",
    $name,
    $coverURLValue,
    $albumID
);

$stmt->execute();

$stmt->close();


// A Highlight jelenlegi Story-jainak törlése

$stmt = $con->prepare(
    "DELETE FROM `instagram_sztori_album_elem`
     WHERE `instagramSztoriAlbumID` = ?"
);

$stmt->bind_param(
    "i",
    $albumID
);

$stmt->execute();

$stmt->close();


// Új Story-k hozzáadása

if (!empty($cleanStoryIDs)) {

    $stmt = $con->prepare(
        "INSERT INTO `instagram_sztori_album_elem`
            (`instagramSztoriAlbumID`, `instagramSztoriID`, `sorrend`)
         VALUES (?, ?, ?)"
    );

    foreach ($cleanStoryIDs as $index => $storyID) {

        $storyOrder = $index;

        $stmt->bind_param(
            "iii",
            $albumID,
            $storyID,
            $storyOrder
        );

        $stmt->execute();
    }

    $stmt->close();
}


// Vissza a karakter Instagram oldalára

Flight::redirect(
    '/character/' . $characterID
);