<?php
function getStoryByID($con, $storyID)
{
    $stmt = $con->prepare(
        "SELECT
            s.`szálID`,
            s.`szálNév`,
            s.`témaID`,
            t.`témaNév`
        FROM `szál` s
        INNER JOIN `téma` t
            ON t.`témaID` = s.`témaID`
        WHERE s.`szálID` = ?"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $storyID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $story = $result->fetch_object();

    $stmt->close();

    return $story ?: null;
}

function getPlots($con)
{
    $stmt = $con->prepare(
        "SELECT
            `témaID`,
            `témaNév`,
            `témaKép`
        FROM `téma`
        ORDER BY `témaNév` ASC"
    );

    if ($stmt === false) {
        return [];
    }

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $plots = [];

    while ($row = $result->fetch_object()) {
        $plots[] = $row;
    }

    $stmt->close();

    return $plots;
}

function getPostsByStory($con, $storyID)
{
    $stmt = $con->prepare(
        "SELECT
            h.`hszID`,
            h.`szálID`,
            h.`multiID`,
            h.`hszSzoveg`,
            h.`hszDatum`,
            m.`multiNev`,
            m.`multiKep`,
            s.`signoTop`,
            s.`signoBottom`
        FROM `hsz` h
        INNER JOIN `multi` m
            ON m.`multiID` = h.`multiID`
        LEFT JOIN `signo` s
            ON s.`multiID` = h.`multiID`
            AND s.`szálID` = h.`szálID`
        WHERE h.`szálID` = ?
        ORDER BY h.`hszID` DESC"
    );

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param("i", $storyID);

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $posts = [];

    while ($row = $result->fetch_object()) {
        $posts[] = $row;
    }

    $stmt->close();

    return $posts;
}

function getUserCharacters($con, $userID)
{
    $stmt = $con->prepare(
        "SELECT
            m.`multiID`,
            m.`multiNev`,
            m.`multiStatuszID`,
            s.`statuszNev`,
            s.`statuszKod`
        FROM `multi` m
        INNER JOIN `karakter_statusz` s
            ON s.`statuszID` = m.`multiStatuszID`
        WHERE m.`userID` = ?
          AND s.`statuszKod` <> 'inaktiv'
        ORDER BY m.`multiNev` ASC"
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

function getPostByID($con, $postID)
{
    $stmt = $con->prepare(
        "SELECT
            h.`hszID`,
            h.`szálID`,
            h.`multiID`,
            h.`hszSzoveg`,
            h.`hszDatum`,
            m.`multiNev`,
            m.`multiKep`,
            s.`szálNév`
        FROM `hsz` h
        INNER JOIN `multi` m
            ON m.`multiID` = h.`multiID`
        INNER JOIN `szál` s
            ON s.`szálID` = h.`szálID`
        WHERE h.`hszID` = ?"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $postID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $post = $result->fetch_object();

    $stmt->close();

    return $post ?: null;
}

function getSigno($con, $storyID, $characterID)
{
    $stmt = $con->prepare(
        "SELECT
            `signoID`,
            `multiID`,
            `signoTop`,
            `signoBottom`,
            `szálID`
        FROM `signo`
        WHERE `szálID` = ?
          AND `multiID` = ?
        LIMIT 1"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("ii", $storyID, $characterID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $signo = $result->fetch_object();

    $stmt->close();

    return $signo ?: null;
}

function saveSigno($con, $storyID, $characterID, $signoTop, $signoBottom)
{
    $stmt = $con->prepare(
        "SELECT `signoID`
         FROM `signo`
         WHERE `szálID` = ?
           AND `multiID` = ?
         LIMIT 1"
    );

    if ($stmt === false) {
        return false;
    }

    $stmt->bind_param("ii", $storyID, $characterID);

    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }

    $result = $stmt->get_result();
    $existing = $result->fetch_object();

    $stmt->close();


    if ($existing !== null) {

        $stmt = $con->prepare(
            "UPDATE `signo`
             SET
                `signoTop` = ?,
                `signoBottom` = ?
             WHERE `signoID` = ?"
        );

        if ($stmt === false) {
            return false;
        }

        $stmt->bind_param(
            "ssi",
            $signoTop,
            $signoBottom,
            $existing->signoID
        );

    } else {

        $stmt = $con->prepare(
            "INSERT INTO `signo` (
                `multiID`,
                `signoTop`,
                `signoBottom`,
                `szálID`
            )
            VALUES (?, ?, ?, ?)"
        );

        if ($stmt === false) {
            return false;
        }

        $stmt->bind_param(
            "issi",
            $characterID,
            $signoTop,
            $signoBottom,
            $storyID
        );
    }


    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

function getPostsByCharacter($con, $characterID)
{
    $stmt = $con->prepare(
        "SELECT
            h.`hszID`,
            h.`szálID`,
            h.`multiID`,
            h.`hszSzoveg`,
            h.`hszDatum`,
            m.`multiNev`,
            m.`multiKep`,
            s.`szálNév`,
            t.`témaID`,
            t.`témaNév`,
            sg.`signoTop`,
            sg.`signoBottom`
        FROM `hsz` h

        INNER JOIN `multi` m
            ON m.`multiID` = h.`multiID`

        INNER JOIN `szál` s
            ON s.`szálID` = h.`szálID`

        INNER JOIN `téma` t
            ON t.`témaID` = s.`témaID`

        LEFT JOIN `signo` sg
            ON sg.`multiID` = h.`multiID`
            AND sg.`szálID` = h.`szálID`

        WHERE h.`multiID` = ?

        ORDER BY h.`hszDatum` DESC"
    );

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param("i", $characterID);

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $posts = [];

    while ($row = $result->fetch_object()) {
        $posts[] = $row;
    }

    $stmt->close();

    return $posts;
}

function getCharacterByID($con, $characterID)
{
    $stmt = $con->prepare(
        "SELECT
            m.*,
            f.`fajNév`,
            f.`fajSzín`,
            f.`kortalan`
        FROM `multi` m
        INNER JOIN `faj` f
            ON f.`fajID` = m.`fajID`
        WHERE m.`multiID` = ?
        LIMIT 1"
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