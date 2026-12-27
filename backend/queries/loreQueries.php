<?php
function getAllSpecies($con)
{
    $result = $con->query(
        "SELECT *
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

function getSpeciesByID($con, $speciesID)
{
    $stmt = $con->prepare(
        "SELECT *
         FROM `faj`
         WHERE `fajID` = ?
         LIMIT 1"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $speciesID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $species = $result->fetch_object();

    $stmt->close();

    return $species ?: null;
}

function getAllLocations($con)
{
    $result = $con->query(
        "SELECT *
         FROM `location`
         ORDER BY `locationName` ASC"
    );

    if ($result === false) {
        return [];
    }

    $locations = [];

    while ($row = $result->fetch_object()) {
        $locations[] = $row;
    }

    return $locations;
}

function getLocationByID($con, $locationID)
{
    $stmt = $con->prepare(
        "SELECT *
         FROM `location`
         WHERE `locationID` = ?
         LIMIT 1"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $locationID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $location = $result->fetch_object();

    $stmt->close();

    return $location ?: null;
}

function getAllTools($con)
{
    $result = $con->query(
        "SELECT *
         FROM `tool`
         ORDER BY `toolName` ASC"
    );

    if ($result === false) {
        return [];
    }

    $tools = [];

    while ($row = $result->fetch_object()) {
        $tools[] = $row;
    }

    return $tools;
}

function getToolByID($con, $toolID)
{
    $stmt = $con->prepare(
        "SELECT *
         FROM `tool`
         WHERE `toolID` = ?
         LIMIT 1"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $toolID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();
    $tool = $result->fetch_object();

    $stmt->close();

    return $tool ?: null;
}

function getCharactersByAstrology($con)
{
    $result = $con->query(
        "SELECT
            `multiID`,
            `multiNev`,
            `multiHoroszkop`
         FROM `multi`
         WHERE `multiHoroszkop` <> ''
         ORDER BY
            `multiHoroszkop` ASC,
            `multiNev` ASC"
    );

    if ($result === false) {
        return [];
    }

    $characters = [];

    while ($row = $result->fetch_object()) {
        $characters[] = $row;
    }

    return $characters;
}

function getCharactersByPlayby($con)
{
    $result = $con->query(
        "SELECT
            `multiID`,
            `multiNev`,
            `playby`
         FROM `multi`
         ORDER BY
            `playby` ASC,
            `multiNev` ASC"
    );

    if ($result === false) {
        return [];
    }

    $characters = [];

    while ($row = $result->fetch_object()) {
        $characters[] = $row;
    }

    return $characters;
}

function searchLore($con, $searchTerm)
{
    $search = '%' . $searchTerm . '%';

    $results = [];

    $stmt = $con->prepare(
        "SELECT
            `fajID`,
            `fajNév`,
            `fajLeiras`
         FROM `faj`
         WHERE `fajLeiras` LIKE ?"
    );

    if ($stmt !== false) {

        $stmt->bind_param("s", $search);

        if ($stmt->execute()) {

            $result = $stmt->get_result();

            while ($row = $result->fetch_object()) {

                $row->resultType = 'species';

                $results[] = $row;
            }
        }

        $stmt->close();
    }


    $stmt = $con->prepare(
        "SELECT
            `multiID`,
            `multiNev`,
            `multiET`
         FROM `multi`
         WHERE `multiET` LIKE ?"
    );

    if ($stmt !== false) {

        $stmt->bind_param("s", $search);

        if ($stmt->execute()) {

            $result = $stmt->get_result();

            while ($row = $result->fetch_object()) {

                $row->resultType = 'character';

                $results[] = $row;
            }
        }

        $stmt->close();
    }


    $stmt = $con->prepare(
        "SELECT
            `locationID`,
            `locationName`,
            `locationDesc`
         FROM `location`
         WHERE `locationDesc` LIKE ?"
    );

    if ($stmt !== false) {

        $stmt->bind_param("s", $search);

        if ($stmt->execute()) {

            $result = $stmt->get_result();

            while ($row = $result->fetch_object()) {

                $row->resultType = 'location';

                $results[] = $row;
            }
        }

        $stmt->close();
    }


    $stmt = $con->prepare(
        "SELECT
            `toolID`,
            `toolName`,
            `toolDesc`
         FROM `tool`
         WHERE `toolDesc` LIKE ?"
    );

    if ($stmt !== false) {

        $stmt->bind_param("s", $search);

        if ($stmt->execute()) {

            $result = $stmt->get_result();

            while ($row = $result->fetch_object()) {

                $row->resultType = 'tool';

                $results[] = $row;
            }
        }

        $stmt->close();
    }


    return $results;
}