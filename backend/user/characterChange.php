<?php

$_SESSION["multi"] = $_POST["multi"] ?? null;

$referer = $_SERVER['HTTP_REFERER'] ?? '/';

Flight::redirect($referer);
return;