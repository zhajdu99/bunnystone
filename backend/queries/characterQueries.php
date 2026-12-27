<?php
function getFajok($con)
{
    $result = $con->query(
        "SELECT `fajID`, `fajNév`
         FROM `faj`
         ORDER BY `fajNév` ASC"
    );

    if ($result === false) {
        return [];
    }

    $species = [];

    while ($row = $result->fetch_object()) {
        $species[] = $row;
    }

    return $species;
}

function getCharacter($con, $characterID, $userID)
{
    $stmt = $con->prepare(
        "SELECT *
         FROM `multi`
         WHERE `multiID` = ?
         AND `userID` = ?"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("ii", $characterID, $userID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $character = $result->fetch_object();

    $stmt->close();

    return $character ?: null;
}

function getCharactersByStatus($con, $statusID)
{
    $stmt = $con->prepare(
        "SELECT
            m.*,

            u.`felhasználóID`,
            u.`Felhasználónév`,

            f.`fajNév`,
            f.`fajSzín`,

            s.`statuszID`,
            s.`statuszKod`,
            s.`statuszNev`

        FROM `multi` m

        INNER JOIN `felhasználó` u
            ON u.`felhasználóID` = m.`userID`

        INNER JOIN `faj` f
            ON f.`fajID` = m.`fajID`

        INNER JOIN `karakter_statusz` s
            ON s.`statuszID` = m.`multiStatuszID`

        WHERE m.`multiStatuszID` = ?

        ORDER BY
            u.`Felhasználónév` ASC,
            m.`multiNev` ASC"
    );

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param("i", $statusID);

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $characters = [];

    while ($row = $result->fetch_object()) {
        $characters[] = $row;
    }

    $stmt->close();

    return $characters;
}

function getCharacterForView($con, $characterID)
{
    $stmt = $con->prepare(
        "SELECT
            m.*,
            u.`Felhasználónév`,
            f.`fajNév`,
            f.`fajSzín`,
            f.`kortalan`,
            s.`statuszKod`,
            s.`statuszNev`
        FROM `multi` m
        INNER JOIN `felhasználó` u
            ON u.`felhasználóID` = m.`userID`
        INNER JOIN `faj` f
            ON f.`fajID` = m.`fajID`
        INNER JOIN `karakter_statusz` s
            ON s.`statuszID` = m.`multiStatuszID`
        WHERE m.`multiID` = ?"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $characterID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $character = $result->fetch_object();

    $stmt->close();

    return $character ?: null;
}

function getCharacterPostCount($con, $characterID)
{
    $stmt = $con->prepare(
        "SELECT COUNT(`hszID`) AS `count`
         FROM `hsz`
         WHERE `multiID` = ?"
    );

    if ($stmt === false) {
        return 0;
    }

    $stmt->bind_param("i", $characterID);

    if (!$stmt->execute()) {
        $stmt->close();
        return 0;
    }

    $result = $stmt->get_result();
    $row = $result->fetch_object();

    $stmt->close();

    return (int)$row->count;
}

function getCharacterStatuses($con)
{
    $result = $con->query(
        "SELECT
            `statuszID`,
            `statuszKod`,
            `statuszNev`,
            `sorrend`
         FROM `karakter_statusz`
         ORDER BY `sorrend` ASC"
    );

    if ($result === false) {
        return [];
    }

    $statuses = [];

    while ($row = $result->fetch_object()) {
        $statuses[] = $row;
    }

    return $statuses;
}

function getCharacterForEdit($con, $characterID)
{
    $stmt = $con->prepare(
        "SELECT *
         FROM `multi`
         WHERE `multiID` = ?
         AND `userID` = ?"
    );

    if ($stmt === false) {
        return null;
    }

    $userID = (int)$_SESSION['userID'];

    $stmt->bind_param("ii", $characterID, $userID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $character = $result->fetch_object();

    $stmt->close();

    return $character ?: null;
}

function getUserCharactersByStatus($con, $userID)
{
    $stmt = $con->prepare(
        "SELECT
            m.`multiID`,
            m.`multiNev`,
            m.`multiKep`,
            m.`multiStatuszID`,
            s.`statuszID`,
            s.`statuszKod`,
            s.`statuszNev`
        FROM `multi` m
        INNER JOIN `karakter_statusz` s
            ON s.`statuszID` = m.`multiStatuszID`
        WHERE m.`userID` = ?
          AND s.`statuszKod` <> 'inaktiv'
        ORDER BY
            s.`statuszID` ASC,
            m.`multiNev` ASC"
    );

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param("i", $userID);

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $characters = [];

    while ($row = $result->fetch_object()) {
        $characters[] = $row;
    }

    $stmt->close();

    return $characters;
}