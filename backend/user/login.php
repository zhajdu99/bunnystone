<?php

$username = trim($_POST['uName'] ?? '');
$password = $_POST['logpassword'] ?? '';


if ($username === '') {
    $_SESSION["hiba"] = "Kérjük, add meg a felhasználóneved.";
    Flight::redirect('/');
    return;
}


$stmt = $con->prepare(
    "SELECT *
     FROM `felhasználó`
     WHERE `Felhasználónév` = ?"
);


if ($stmt === false) {
    $_SESSION["hiba"] = "Adatbázis hiba történt.";
    Flight::redirect('/');
    return;
}
$stmt->bind_param("s", $username);
if (!$stmt->execute()) {
    $stmt->close();
    $_SESSION["hiba"] = "Adatbázis hiba történt.";
    Flight::redirect('/');
    return;
}


$result = $stmt->get_result();


if ($result->num_rows === 0) {
    $stmt->close();
    $_SESSION["hiba"] = "Hibás bejelentkezési adatok.";
    Flight::redirect('/');
    return;
}


$row = $result->fetch_object();
$stmt->close();
if (!password_verify($password, $row->Jelszó)) {
    $_SESSION["hiba"] = "Hibás bejelentkezési adatok.";
    Flight::redirect('/');
    return;
}



$_SESSION["bejelentkezett"] = true;
$_SESSION["username"] = $row->Felhasználónév;
$_SESSION["userID"] = $row->felhasználóID;
$_SESSION["css"] = $row->css;
$_SESSION["rendezes"] = $row->rendezes;


Flight::redirect('/');
return;