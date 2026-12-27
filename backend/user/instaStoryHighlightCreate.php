<?php

$userID = (int)$_SESSION['userID'];

$characterID = (int)($_POST['characterID'] ?? 0);
$name = trim($_POST['name'] ?? '');
$coverURL = trim($_POST['coverURL'] ?? '');

$storyIDs = $_POST['storyIDs'] ?? [];


// Karakter ellenőrzése

$characters = getUserCharacters($con, $userID);

$characterExists = false;

foreach ($characters as $character) {

    if ((int)$character->multiID === $characterID) {
        $characterExists = true;
        break;
    }

}

if (!$characterExists) {

    $_SESSION["hiba"] =
        "Ehhez a karakterhez nem hozhatsz létre kiemelést.";

    Flight::redirect('/protagonists');
    return;

}


// Highlight neve

if ($name === '') {

    $_SESSION["hiba"] =
        "A kiemelés neve nem lehet üres.";

    Flight::redirect(
        '/instaStory/highlight/new?character=' . $characterID
    );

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

$cleanStoryIDs = array_values(
    array_unique($cleanStoryIDs)
);


// Következő sorrend

$stmt = $con->prepare(
    "SELECT COALESCE(MAX(`sorrend`), -1) + 1 AS `nextOrder`
     FROM `instagram_sztori_album`
     WHERE `multiID` = ?"
);

$stmt->bind_param("i", $characterID);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

$nextOrder = (int)$row['nextOrder'];

$stmt->close();


// Highlight létrehozása

$coverURLValue = $coverURL !== ''
    ? $coverURL
    : null;

$stmt = $con->prepare(
    "INSERT INTO `instagram_sztori_album`
        (`multiID`, `nev`, `boritoURL`, `sorrend`)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "issi",
    $characterID,
    $name,
    $coverURLValue,
    $nextOrder
);

$stmt->execute();

$albumID = $stmt->insert_id;

$stmt->close();


// Story-k hozzáadása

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


// Vissza a karakter oldalára

Flight::redirect(
    '/character/' . $characterID
);