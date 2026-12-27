<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelszó módosítása - BunnyMansion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Halant&family=Nunito+Sans&display=swap" rel="stylesheet">
</head>

<body>
    <div class="kezdo">
        <div class="wrapper">
            <div class="login">
                <h1>Új jelszó megadása</h1>
                <p> A korábbi jelszavad már nem használható. Kérjük, adj meg egy új jelszót. </p>
                <?php if (isset($_SESSION["hiba"]) && !empty($_SESSION["hiba"])) {
                    echo "<span style='font-weight:bold;color:red'>" . htmlspecialchars($_SESSION["hiba"]) . "</span>";
                    unset($_SESSION["hiba"]);
                } ?>
                <form action="/passwordChange" method="post">
                    <label for="uName">Felhasználónév:</label>
                    <input
                        class="textInput"
                        type="text"
                        name="uName"
                        id="uName"
                        autocomplete="username"
                        required>
                    <br>
                    <label for="newPassword">Új jelszó:</label>
                    <input class="textInput" type="password" name="newPassword" id="newPassword" autocomplete="new-password" required>
                    <br>
                    <label for="newPasswordAgain">Új jelszó ismét:</label>
                    <input
                        class="textInput"
                        type="password"
                        name="newPasswordAgain"
                        id="newPasswordAgain"
                        autocomplete="new-password"
                        required>
                    <br>
                    <input
                        type="submit"
                        value="Jelszó mentése"
                        class="btn-flat">
                </form>
            </div>
        </div>
    </div>
</body>

</html>