<?php

function getMainPlots($con)
{
    $stmt = $con->prepare(
        "SELECT
            `témaID`,
            `témaNév`,
            `témaKép`
        FROM `téma`
        WHERE `témaID` > 1
          AND `témaID` <> 3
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

function getPlotByID($con, $plotID)
{
    $stmt = $con->prepare(
        "SELECT
            `témaID`,
            `témaNév`,
            `témaKép`
        FROM `téma`
        WHERE `témaID` = ?"
    );

    if ($stmt === false) {
        return null;
    }

    $stmt->bind_param("i", $plotID);

    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }

    $result = $stmt->get_result();

    $plot = $result->fetch_object();

    $stmt->close();

    return $plot ?: null;
}

function getStoriesByPlot($con, $plotID, $orderBy = 'szálID ASC')
{
    $allowedOrder = [
        'szálID ASC',
        'szálID DESC',
        'szálNév ASC',
        'szálNév DESC'
    ];

    if (!in_array($orderBy, $allowedOrder, true)) {
        $orderBy = 'szálID ASC';
    }

    $sql = "
        SELECT
            s.`szálID`,
            s.`szálNév`,
            COUNT(h.`hszID`) AS `postCount`,
            MAX(h.`hszDatum`) AS `lastPostDate`,
            m.`multiNev` AS `lastCharacterName`
        FROM `szál` s
        LEFT JOIN `hsz` h
            ON h.`szálID` = s.`szálID`
        LEFT JOIN `multi` m
            ON m.`multiID` = (
                SELECT h2.`multiID`
                FROM `hsz` h2
                WHERE h2.`szálID` = s.`szálID`
                ORDER BY h2.`hszDatum` DESC, h2.`hszID` DESC
                LIMIT 1
            )
        WHERE s.`témaID` = ?
        GROUP BY
            s.`szálID`,
            s.`szálNév`,
            m.`multiNev`
        ORDER BY $orderBy
    ";

    $stmt = $con->prepare($sql);

    if ($stmt === false) {
        return [];
    }

    $stmt->bind_param("i", $plotID);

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