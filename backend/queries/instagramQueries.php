<?php

function getInstagramProfile($con, $multiID)
{
    $stmt = $con->prepare(
        "SELECT
            p.*,
            m.`multiNev`
         FROM `instagram_profil` p
         INNER JOIN `multi` m
            ON m.`multiID` = p.`multiID`
         WHERE p.`multiID` = ?
         LIMIT 1"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $multiID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $profile = $result->fetch_object();

    $stmt->close();

    return $profile ?: null;
}


function getInstagramPostsByCharacter($con, $multiID)
{
    $stmt = $con->prepare(
        "SELECT
            p.*,
            m.`multiNev`,
            m.`multiKep`,
            i.`instagramNev`,
            i.`profilKep`,
            i.`bio`
         FROM `instagram_poszt` p
         INNER JOIN `multi` m
            ON m.`multiID` = p.`multiID`
         LEFT JOIN `instagram_profil` i
            ON i.`multiID` = p.`multiID`
         WHERE p.`multiID` = ?
         ORDER BY
            p.`datum` DESC,
            p.`instagramPosztID` DESC"
    );

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param("i", $multiID);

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


function getInstagramFeed($con, $limit, $offset)
{
    $stmt = $con->prepare(
        "SELECT
            p.*,
            m.`multiID`,
            m.`multiNev`,
            i.`instagramProfilID`,
            i.`instagramNev`,
            i.`profilKep`,
            i.`bio`,
            i.`verified`
         FROM `instagram_poszt` p
         INNER JOIN `multi` m
            ON m.`multiID` = p.`multiID`
         LEFT JOIN `instagram_profil` i
            ON i.`multiID` = p.`multiID`
         ORDER BY
            p.`datum` DESC,
            p.`instagramPosztID` DESC
         LIMIT ? OFFSET ?"
    );

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param(
        "ii",
        $limit,
        $offset
    );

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


function createInstagramProfile(
    $con,
    $multiID,
    $instagramNev,
    $profilKep,
    $bio,
    $kovetok,
    $kovetettek,
    $verified
) {
    $stmt = $con->prepare(
        "INSERT INTO `instagram_profil`
        (
            `multiID`,
            `instagramNev`,
            `profilKep`,
            `bio`,
            `kovetok`,
            `kovetettek`,
            `verified`
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    if ($stmt === false) {
        return false;
    }

    $stmt->bind_param(
        "isssiii",
        $multiID,
        $instagramNev,
        $profilKep,
        $bio,
        $kovetok,
        $kovetettek,
        $verified
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}


function updateInstagramProfile(
    $con,
    $multiID,
    $instagramNev,
    $profilKep,
    $bio,
    $kovetok,
    $kovetettek,
    $verified
) {
    $stmt = $con->prepare(
        "UPDATE `instagram_profil`
         SET
            `instagramNev` = ?,
            `profilKep` = ?,
            `bio` = ?,
            `kovetok` = ?,
            `kovetettek` = ?,
            `verified` = ?
         WHERE `multiID` = ?"
    );

    if ($stmt === false) {
        return false;
    }

    $stmt->bind_param(
        "sssiiii",
        $instagramNev,
        $profilKep,
        $bio,
        $kovetok,
        $kovetettek,
        $verified,
        $multiID
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

function getInstagramPostCount($con)
{
    $stmt = $con->prepare(
        "SELECT COUNT(*) AS postCount
         FROM `instagram_poszt`"
    );

    if ($stmt === false) {
        return 0;
    }

    if (!$stmt->execute()) {
        $stmt->close();
        return 0;
    }

    $result = $stmt->get_result();
    $row = $result->fetch_object();

    $stmt->close();

    return $row !== null
        ? (int)$row->postCount
        : 0;
}

function getInstagramPostByID($con, $postID)
{
    $stmt = $con->prepare(
        "SELECT
            p.*,
            m.`multiNev`,
            i.`instagramProfilID`,
            i.`instagramNev`,
            i.`profilKep`
         FROM `instagram_poszt` p
         INNER JOIN `multi` m
            ON m.`multiID` = p.`multiID`
         LEFT JOIN `instagram_profil` i
            ON i.`multiID` = p.`multiID`
         WHERE p.`instagramPosztID` = ?
         LIMIT 1"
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

function getActiveInstagramStories($con)
{
    $stmt = $con->prepare(
        "SELECT
            s.*,
            m.`multiNev`,
            m.`multiKep`,
            i.`instagramNev`,
            i.`profilKep`,
            i.`verified`
         FROM `instagram_sztori` s
         INNER JOIN `multi` m
            ON m.`multiID` = s.`multiID`
         LEFT JOIN `instagram_profil` i
            ON i.`multiID` = s.`multiID`
         WHERE s.`lejart` > NOW()
         ORDER BY
            s.`datum` DESC,
            s.`instagramSztoriID` DESC"
    );

    if ($stmt === false) {
        return [];
    }

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $stories = [];

    while ($row = $result->fetch_object()) {
        $stories[] = $row;
    }

    $stmt->close();

    return $stories;
}

function getActiveInstagramStoriesByCharacter($con, $multiID)
{
    $stmt = $con->prepare(
        "SELECT
            s.*,
            m.`multiNev`,
            m.`multiKep`,
            i.`instagramNev`,
            i.`profilKep`,
            i.`verified`
         FROM `instagram_sztori` s
         INNER JOIN `multi` m
            ON m.`multiID` = s.`multiID`
         LEFT JOIN `instagram_profil` i
            ON i.`multiID` = s.`multiID`
         WHERE s.`multiID` = ?
           AND s.`lejart` > NOW()
         ORDER BY
            s.`datum` ASC,
            s.`instagramSztoriID` ASC"
    );

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param("i", $multiID);

    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }

    $result = $stmt->get_result();

    $stories = [];

    while ($row = $result->fetch_object()) {
        $stories[] = $row;
    }

    $stmt->close();

    return $stories;
}

function getInstagramStoryAlbumsByCharacter($con, $multiID)
{
    $stmt = $con->prepare(
        "SELECT *
         FROM `instagram_sztori_album`
         WHERE `multiID` = ?
         ORDER BY
            `sorrend` ASC,
            `instagramSztoriAlbumID` ASC"
    );

    $stmt->bind_param("i", $multiID);
    $stmt->execute();

    $result = $stmt->get_result();

    $albums = [];

    while ($row = $result->fetch_object()) {
        $albums[] = $row;
    }

    $stmt->close();

    return $albums;
}

function getInstagramStoriesByCharacter($con, $multiID)
{
    $stmt = $con->prepare(
        "SELECT
            s.*,
            m.`multiNev`,
            m.`multiKep`,
            i.`instagramNev`,
            i.`profilKep`,
            i.`verified`
         FROM `instagram_sztori` s
         INNER JOIN `multi` m
            ON m.`multiID` = s.`multiID`
         LEFT JOIN `instagram_profil` i
            ON i.`multiID` = s.`multiID`
         WHERE s.`multiID` = ?
         ORDER BY
            s.`datum` DESC,
            s.`instagramSztoriID` DESC"
    );

    $stmt->bind_param("i", $multiID);
    $stmt->execute();

    $result = $stmt->get_result();

    $stories = [];

    while ($row = $result->fetch_object()) {
        $stories[] = $row;
    }

    $stmt->close();

    return $stories;
}

function getInstagramStoryAlbumStories($con, $albumID)
{
    $stmt = $con->prepare(
        "SELECT
            s.*,
            m.`multiNev`,
            m.`multiKep`,
            i.`instagramNev`,
            i.`profilKep`,
            i.`verified`
         FROM `instagram_sztori_album_elem` ae
         INNER JOIN `instagram_sztori` s
            ON s.`instagramSztoriID` = ae.`instagramSztoriID`
         INNER JOIN `multi` m
            ON m.`multiID` = s.`multiID`
         LEFT JOIN `instagram_profil` i
            ON i.`multiID` = s.`multiID`
         WHERE ae.`instagramSztoriAlbumID` = ?
         ORDER BY
            ae.`sorrend` ASC,
            ae.`instagramSztoriID` ASC"
    );

    $stmt->bind_param("i", $albumID);
    $stmt->execute();

    $result = $stmt->get_result();

    $stories = [];

    while ($row = $result->fetch_object()) {
        $stories[] = $row;
    }

    $stmt->close();

    return $stories;
}

function getInstagramStoryAlbumByID($con, $albumID)
{
    $stmt = $con->prepare(
        "SELECT *
         FROM `instagram_sztori_album`
         WHERE `instagramSztoriAlbumID` = ?"
    );

    $stmt->bind_param("i", $albumID);
    $stmt->execute();

    $result = $stmt->get_result();

    $album = $result->fetch_object();

    $stmt->close();

    return $album;
}

function getInstagramStoryAlbumStoryIDs($con, $albumID)
{
    $stmt = $con->prepare(
        "SELECT `instagramSztoriID`
         FROM `instagram_sztori_album_elem`
         WHERE `instagramSztoriAlbumID` = ?
         ORDER BY
            `sorrend` ASC,
            `instagramSztoriID` ASC"
    );

    $stmt->bind_param("i", $albumID);
    $stmt->execute();

    $result = $stmt->get_result();

    $storyIDs = [];

    while ($row = $result->fetch_object()) {
        $storyIDs[] = (int)$row->instagramSztoriID;
    }

    $stmt->close();

    return $storyIDs;
}