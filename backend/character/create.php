<?php

$multiName = trim($_POST['multiNév'] ?? '');
$multiImage = trim($_POST['multiKép'] ?? '');
$playby = trim($_POST['playby'] ?? '');
$height = (int)($_POST['multiMagassag'] ?? 0);
$sexuality = trim($_POST['multiSzex'] ?? '');
$relationshipStatus = trim($_POST['multiCsaladi'] ?? '');
$speciesID = (int)($_POST['faj'] ?? 0);
$birthDate = $_POST['szul'] ?? '';
$horoscope = trim($_POST['astro'] ?? '');
$background = $_POST['multiET'] ?? '';
$status = $_POST['multiStatuszID'] ?? 1;
$verified = isset($_POST['verified']) ? 1 : 0;

$switchedAstro = isset($_POST['valtottastro']) ? 'on' : 'off';

$userID = (int)$_SESSION['userID'];


$birthDateObject = DateTime::createFromFormat('Y-m-d', $birthDate);

if (
    !$birthDateObject ||
    $birthDateObject->format('Y-m-d') !== $birthDate
) {
    $_SESSION["hiba"] = "Érvénytelen születési dátum.";

    Flight::redirect('/character/new');
    return;
}


$alternativeDate = clone $birthDateObject;
$alternativeDate->modify('+6 months');

$alternativeDate = $alternativeDate->format('Y-m-d');


$stmt = $con->prepare(
    "INSERT INTO `multi`
    (
        `multiNev`,
        `multiKep`,
        `multiET`,
        `multiSzul`,
        `multiValt`,
        `fajID`,
        `playby`,
        `multiMagassag`,
        `multiCsaladi`,
        `multiHoroszkop`,
        `multiSzex`,
        `multiStatuszID`,
        `userID`,
        `valtottAstro`
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect('/character/new');
    return;
}


$stmt->bind_param(
    "sssssisisssiii",
    $multiName,
    $multiImage,
    $background,
    $birthDate,
    $alternativeDate,
    $speciesID,
    $playby,
    $height,
    $relationshipStatus,
    $horoscope,
    $sexuality,
    $status,
    $userID,
    $switchedAstro
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION["hiba"] = "A karakter létrehozása sikertelen.";

    Flight::redirect('/character/new');
    return;
}


$newCharacterID = $stmt->insert_id;

$instagramName = trim($_POST['instagramNev'] ?? '');
$profileImage = trim($_POST['profilKep'] ?? '');
$followers = (int)($_POST['kovetok'] ?? 0);
$following = (int)($_POST['kovetettek'] ?? 0);
$instagramBio = trim($_POST['instagramBio'] ?? '');


$stmt->close();


if ($instagramName !== '') {

    createInstagramProfile(
        $con,
        $newCharacterID,
        $instagramName,
        $profileImage,
        $instagramBio,
        $followers,
        $following,
        $verified
    );
}


Flight::redirect("/character/$newCharacterID");
return;
