<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BunnyMansion</title>
    <link rel="icon" href="https://cdn.iconscout.com/icon/free/png-256/free-diamond-3674837-3071241.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=The+Nautigal&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Halant&family=Nunito+Sans&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Imperial+Script&family=Oi&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Italianno&family=Madimi+One&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/<?php echo htmlspecialchars($_SESSION['css']); ?>.css">
    <script>
        function lenyilo() {
            var x = document.getElementById("myDIV");
            if (x.style.display === "none") {
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }
    </script>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="/">Üdv <?php echo $_SESSION["username"]; ?> ||</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link " href="/settings">Beállítások</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="/character/new">Új karakter</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="/archive">Archívum</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="/search">Keresés</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="/logout">Kijelentkezés</a>
                </li>
            </ul>

            <?php
            $userCharacters = getUserCharactersByStatus(
                $con,
                (int)$_SESSION["userID"]
            );
            $groupedCharacters = [];

            foreach ($userCharacters as $character) {

                $statusID = (int)$character->statuszID;

                if (!isset($groupedCharacters[$statusID])) {
                    $groupedCharacters[$statusID] = [
                        'name' => $character->statuszNev,
                        'characters' => []
                    ];
                }

                $groupedCharacters[$statusID]['characters'][] = $character;
            }

            ?>

            <form class="d-flex" action="/characterChange" method="post">

                <select name="multi" id="multi">

                    <?php foreach ($groupedCharacters as $statusGroup): ?>

                        <optgroup
                            label="<?php echo htmlspecialchars($statusGroup['name']); ?>">

                            <?php foreach ($statusGroup['characters'] as $character): ?>

                                <option
                                    value="<?php echo (int)$character->multiID; ?>"
                                    <?php
                                    if (
                                        isset($_SESSION["multi"]) &&
                                        (int)$_SESSION["multi"] === (int)$character->multiID
                                    ) {
                                        echo 'selected';
                                    }
                                    ?>>
                                    <?php echo htmlspecialchars($character->multiNev); ?>
                                </option>

                            <?php endforeach; ?>

                        </optgroup>

                    <?php endforeach; ?>

                </select>

                <input
                    type="submit"
                    value="GO"
                    class="btn-multi btn-outline-light">

            </form>



        </div>
    </nav>

    <!-- BAL OLDAL || MENÜK -->
    <div class="balOldal">
        <?php if (!empty($headerImage)): ?>

            <?php if (!empty($headerMultiID)): ?>
                <a href="/character/<?php echo (int)$headerMultiID; ?>">
                <?php endif; ?>

                <img
                    src="<?php echo htmlspecialchars($headerImage, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="Fejléc"
                    class="d-none d-md-block header-img">

                <?php if (!empty($headerMultiID)): ?>
                </a>
            <?php endif; ?>

        <?php endif; ?>

        <div class="row justify-content-center foLista">
            <div class="mt-3">
                <div class="foListaElem m-2">
                    <p class="d-none d-lg-block"><a href="/protagonists">Protagonists</a></p>
                    <p class="d-lg-none"><a href="/protagonists"><span class="material-symbols-outlined"> cruelty_free </span></a></p>
                </div>
                <div class="foListaElem m-2">
                    <p class="d-none d-lg-block"><a href="/main">Main Plot</a></p>
                    <p class="d-lg-none"><a href="/main"><span class="material-symbols-outlined"> book_2 </span></a></p>
                </div>
                <div class="foListaElem m-2">
                    <p class="d-none d-lg-block"><a href="/bonuscontent">Bonus Content</a></p>
                    <p class="d-lg-none"><a href="/bonuscontent"><span class="material-symbols-outlined"> heart_plus </span></a></p>
                </div>
                <div class="foListaElem m-2">
                    <p class="d-none d-lg-block"><a href="/creature">Mythology</a></p>
                    <p class="d-lg-none"><a href="/creature"><span class="material-symbols-outlined"> diversity_1 </span></a></p>
                </div>
                <div class="foListaElem m-2">
                    <p class="d-none d-lg-block"><a href="/feed">Feed</a></p>
                    <p class="d-lg-none"><a href="/feed"><span class="material-symbols-outlined"> photo_camera </span></a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- JOBB OLDAL || CONTENT -->
    <div class="jobbOldal">
        <div class="content">