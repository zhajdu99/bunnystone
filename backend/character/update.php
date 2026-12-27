<?php

$characterID = (int)($_POST['characterID'] ?? 0);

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
$statusID = (int)($_POST['multiStatuszID'] ?? 0);

$instagramName = trim($_POST['instagramNev'] ?? '');
$profileImage = trim($_POST['profilKep'] ?? '');
$followers = (int)($_POST['kovetok'] ?? 0);
$following = (int)($_POST['kovetettek'] ?? 0);
$instagramBio = trim($_POST['instagramBio'] ?? '');
$verified = isset($_POST['verified']) ? 1 : 0;

$switchedAstro = isset($_POST['valtottastro']) ? 'on' : 'off';

$userID = (int)$_SESSION['userID'];


if ($characterID <= 0) {

    $_SESSION["hiba"] = "Érvénytelen karakter.";

    Flight::redirect('/main');
    return;
}


$birthDateObject = DateTime::createFromFormat('Y-m-d', $birthDate);

if (
    !$birthDateObject ||
    $birthDateObject->format('Y-m-d') !== $birthDate
) {
    $_SESSION["hiba"] = "Érvénytelen születési dátum.";

    Flight::redirect("/character/$characterID/edit");
    return;
}


$alternativeDate = clone $birthDateObject;
$alternativeDate->modify('+6 months');

$alternativeDate = $alternativeDate->format('Y-m-d');


$stmt = $con->prepare(
    "UPDATE `multi`
     SET
        `multiNev` = ?,
        `multiKep` = ?,
        `multiET` = ?,
        `multiSzul` = ?,
        `multiValt` = ?,
        `fajID` = ?,
        `playby` = ?,
        `multiMagassag` = ?,
        `multiCsaladi` = ?,
        `multiHoroszkop` = ?,
        `multiSzex` = ?,
        `multiStatuszID` = ?,
        `valtottAstro` = ?
     WHERE `multiID` = ?
     AND `userID` = ?"
);


if ($stmt === false) {

    $_SESSION["hiba"] = "Adatbázis hiba történt.";

    Flight::redirect("/character/$characterID/edit");
    return;
}


$stmt->bind_param(
    "sssssisisssisii",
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
    $statusID,
    $switchedAstro,
    $characterID,
    $userID
);


if (!$stmt->execute()) {

    $stmt->close();

    $_SESSION["hiba"] = "A karakter módosítása sikertelen.";

    Flight::redirect("/character/$characterID/edit");
    return;
}


$affectedRows = $stmt->affected_rows;

$stmt->close();

$instagramProfile = getInstagramProfile(
    $con,
    $characterID
);

if ($instagramProfile === null) {

    if ($instagramName !== '') {

        createInstagramProfile(
            $con,
            $characterID,
            $instagramName,
            $profileImage,
            $instagramBio,
            $followers,
            $following,
            $verified
        );
    }
} else {

    updateInstagramProfile(
        $con,
        $characterID,
        $instagramName,
        $profileImage,
        $instagramBio,
        $followers,
        $following,
        $verified
    );
}


Flight::redirect("/character/$characterID");
return;
