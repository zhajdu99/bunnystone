<?php

function protectedRoute($method, $path, $callback)
{
    Flight::route($method . ' ' . $path, function (...$params) use ($callback) {

        if (!($_SESSION["bejelentkezett"] ?? false)) {
            Flight::redirect('/');
            return;
        }

        $callback(...$params);
    });
}