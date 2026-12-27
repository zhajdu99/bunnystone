<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="https://cdn.iconscout.com/icon/free/png-256/free-diamond-3674837-3071241.png">
    <title>BunnyMansion</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Halant&family=Nunito+Sans&display=swap" rel="stylesheet">
</head>

<body>

    <div class="kezdo">
        <div class="wrapper">
            <div class="login">

                <h1>Bunny Stone</h1>

                <?php

                if (isset($_SESSION["hiba"]) && !empty($_SESSION["hiba"])) {

                    echo "<span style='font-weight:bold;color:red'>"
                        . htmlspecialchars($_SESSION["hiba"])
                        . "</span>";

                    unset($_SESSION["hiba"]);
                }

                if (isset($_SESSION["OK"]) && !empty($_SESSION["OK"])) {

                    echo "<span style='font-weight:bold;color:green'>"
                        . htmlspecialchars($_SESSION["OK"])
                        . "</span>";

                    unset($_SESSION["OK"]);
                }

                ?>
                <form action="/login" method="post">
                    <label for="uName">Felhasználónév:</label>
                    <input
                        class="textInput"
                        type="text"
                        name="uName"
                        id="uName"
                        autocomplete="username"
                        required>
                    <br>
                    <label for="logpassword">Jelszó:</label>
                    <input
                        class="textInput"
                        type="password"
                        name="logpassword"
                        id="logpassword"
                        autocomplete="current-password"
                        required>
                    <br>
                    <input
                        type="submit"
                        value="Bejelentkezés"
                        class="btn-flat">
                </form>

                <br>
                <!-- <a href="/password-change" class="btn-flat">Jelszó módosítása</a> -->

            </div>
        </div>
    </div>

</body>

</html>
