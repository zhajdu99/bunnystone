<?php
session_start();

require "backend/connect.php";
require "vendor/autoload.php";
require "backend/middleware/auth.php";
require "backend/queries/characterQueries.php";
require "backend/queries/plotQueries.php";
require "backend/queries/storyQueries.php";
require "backend/queries/loreQueries.php";
require "backend/queries/instagramQueries.php";


Flight::set('flight.views.path', 'pages');

Flight::map('renderWithLayout', function ($file, $data = []) {
    global $con;
    $data['con'] = $con;
    $headerImage = null;
    $headerMultiID = null;
    $userID = (int)$_SESSION["userID"];
    $userCharacters = getUserCharactersByStatus($con, $userID);
    if (isset($_SESSION["multi"]) && (int)$_SESSION["multi"] > 0) {
        foreach ($userCharacters as $character) {
            if ((int)$character->multiID === (int)$_SESSION["multi"]) {
                if (!empty($character->multiKep)) {
                    $headerImage = $character->multiKep;
                    $headerMultiID = (int)$character->multiID;
                }
                break;
            }
        }
    }
    if (empty($headerImage)) {
        $fejlec = "SELECT cssFejlec FROM css WHERE cssTipus = ? LIMIT 1";
        $stmt = $con->prepare($fejlec);
        $stmt->bind_param("s", $_SESSION["css"]);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($sor = $result->fetch_object()) {
            $headerImage = $sor->cssFejlec;
        }
        $stmt->close();
    }
    $data['headerImage'] = $headerImage;
    $data['headerMultiID'] = $headerMultiID;
    require "pages/includes/header.php";
    Flight::render($file, $data);
    require "pages/includes/footer.php";
});


// PUBLIKUS
Flight::route('GET /', function () {
    if ($_SESSION["bejelentkezett"] ?? false) {
        Flight::redirect('/main');
        return;
    }
    Flight::render('loginPage.php');
});
Flight::route('POST /login', function () {
    global $con;
    require "backend/user/login.php";
});
Flight::route('GET /password-change', function () {
    Flight::render('passwordChange.php');
});
Flight::route('POST /passwordChange', function () {
    global $con;
    require "backend/user/passwordChange.php";
});
Flight::route('GET /logout', function () {

    require "backend/user/logout.php";
});


// PRIVÁT
protectedRoute('GET', '/settings', function () use ($con) {
    $statuses = getCharacterStatuses($con);
    Flight::renderWithLayout('settings.php', [
        'statuses' => $statuses
    ]);
});
protectedRoute('POST', '/character-status-settings', function () {
    global $con;
    require "backend/user/characterStatus.php";
});
protectedRoute('POST', '/settingsChange', function () {
    global $con;
    require "backend/user/settingsChange.php";
});
protectedRoute('POST', '/layout-settings', function () {
    global $con;
    require "backend/user/settingsLayout.php";
});
protectedRoute('POST', '/characterChange', function () {
    require "backend/user/characterChange.php";
});


protectedRoute('GET', '/character/new', function () use ($con) {

    $species = getFajok($con);
    $statuses = getCharacterStatuses($con);

    Flight::renderWithLayout('characterModify.php', [
        'character' => null,
        'species' => $species,
        'statuses' => $statuses,
        'instagramProfile' => null
    ]);
});
protectedRoute('POST', '/newCharacter', function () {
    global $con;
    require "backend/character/create.php";
});
protectedRoute('GET', '/character/@id/edit', function ($id) use ($con) {
    $characterID = (int)$id;
    if ($characterID <= 0) {
        Flight::redirect('/protagonists');
        return;
    }
    $character = getCharacterForEdit($con, $characterID);
    if ($character === null) {
        $_SESSION["hiba"] = "A karakter nem található.";
        Flight::redirect('/protagonists');
        return;
    }
    $species = getFajok($con);
    $statuses = getCharacterStatuses($con);
    $instagramProfile = getInstagramProfile(
        $con,
        (int)$character->multiID
    );
    Flight::renderWithLayout('characterModify.php', [
        'character' => $character,
        'species' => $species,
        'statuses' => $statuses,
        'instagramProfile' => $instagramProfile
    ]);
});
protectedRoute('POST', '/modifyCharacter', function () {
    global $con;
    require "backend/character/update.php";
});


protectedRoute('GET', '/protagonists/status/@id', function ($id) use ($con) {
    $statusID = (int)$id;
    if ($statusID <= 0) {
        Flight::redirect('/protagonists');
        return;
    }
    $statuses = getCharacterStatuses($con);
    $selectedStatus = null;
    foreach ($statuses as $status) {
        if ((int)$status->statuszID === $statusID) {
            $selectedStatus = $status;
            break;
        }
    }
    if ($selectedStatus === null) {
        Flight::redirect('/protagonists');
        return;
    }
    $characters = getCharactersByStatus(
        $con,
        $statusID
    );
    Flight::renderWithLayout('characterList.php', [
        'statuses' => $statuses,
        'selectedStatus' => $selectedStatus,
        'characters' => $characters
    ]);
});
protectedRoute('GET', '/protagonists', function () use ($con) {
    $statuses = getCharacterStatuses($con);
    $selectedStatus = $statuses[0] ?? null;
    if ($selectedStatus === null) {
        Flight::renderWithLayout('characterList.php', [
            'statuses' => $statuses,
            'selectedStatus' => null,
            'characters' => []
        ]);
        return;
    }
    $characters = getCharactersByStatus(
        $con,
        (int)$selectedStatus->statuszID
    );
    Flight::renderWithLayout('characterList.php', [
        'statuses' => $statuses,
        'selectedStatus' => $selectedStatus,
        'characters' => $characters
    ]);
});
protectedRoute('GET', '/character/@id', function ($id) use ($con) {
    $characterID = (int)$id;
    if ($characterID <= 0) {
        Flight::redirect('/protagonists');
        return;
    }
    $character = getCharacterForView($con, $characterID);
    if ($character === null) {
        $_SESSION["hiba"] = "A karakter nem található.";
        Flight::redirect('/protagonists');
        return;
    }
    $postCount = getCharacterPostCount($con, $characterID);
    $instagramProfile = getInstagramProfile(
        $con,
        $characterID
    );
    $instagramPosts = [];
    if ($instagramProfile !== null) {
        $instagramPosts = getInstagramPostsByCharacter(
            $con,
            $characterID
        );
    }
    $instagramStories = [];

    if ($instagramProfile !== null) {
        $instagramStories = getActiveInstagramStoriesByCharacter(
            $con,
            $characterID
        );
    }

    $instagramHighlights = [];

    if ($instagramProfile !== null) {

        $instagramHighlights = getInstagramStoryAlbumsByCharacter(
            $con,
            $characterID
        );

        foreach ($instagramHighlights as $highlight) {

            $highlight->stories = getInstagramStoryAlbumStories(
                $con,
                $highlight->instagramSztoriAlbumID
            );
        }
    }

    $view = $_GET['view'] ?? 'instagram';
    if ($instagramProfile === null) {
        $view = 'classic';
    }
    if ($view !== 'classic' && $view !== 'instagram') {
        $view = 'instagram';
    }
    Flight::renderWithLayout('characterPage.php', [
        'character' => $character,
        'postCount' => $postCount,
        'instagramProfile' => $instagramProfile,
        'instagramPosts' => $instagramPosts,
        'instagramStories' => $instagramStories,
        'instagramHighlights' => $instagramHighlights,
        'view' => $view
    ]);
});


protectedRoute('GET', '/main', function () use ($con) {
    $plots = getMainPlots($con);
    Flight::renderWithLayout('mainPlotList.php', [
        'plots' => $plots
    ]);
});
protectedRoute('GET', '/plotModify/@id', function ($id) use ($con) {

    $plotID = (int)$id;

    if ($plotID <= 0) {
        Flight::redirect('/main');
        return;
    }

    $plot = getPlotByID($con, $plotID);

    if ($plot === null) {
        Flight::redirect('/main');
        return;
    }

    Flight::renderWithLayout('plotModify.php', [
        'plot' => $plot
    ]);
});
protectedRoute('POST', '/plotModify', function () use ($con) {

    require "backend/user/plotModify.php";
});
protectedRoute('GET', '/plot/@id', function ($id) use ($con) {
    $plotID = (int)$id;
    $plot = getPlotByID($con, $plotID);
    if ($plot === null) {
        Flight::redirect('/main');
        return;
    }
    $stories = getStoriesByPlot(
        $con,
        (int)$plot->témaID,
        $_SESSION['rendezes'] ?? 'szálID ASC'
    );
    Flight::renderWithLayout('plotList.php', [
        'plot' => $plot,
        'stories' => $stories
    ]);
});
protectedRoute('GET', '/archive', function () use ($con) {

    $plot = getPlotByID($con, 3);

    if ($plot === null) {
        Flight::redirect('/main');
        return;
    }

    $stories = getStoriesByPlot(
        $con,
        (int)$plot->témaID,
        $_SESSION['rendezes'] ?? 'szálID ASC'
    );

    Flight::renderWithLayout('archive.php', [
        'plot' => $plot,
        'stories' => $stories
    ]);
});
protectedRoute('GET', '/bonuscontent', function () use ($con) {

    $plot = getPlotByID($con, 1);

    if ($plot === null) {
        Flight::redirect('/main');
        return;
    }

    $stories = getStoriesByPlot(
        $con,
        (int)$plot->témaID,
        $_SESSION['rendezes'] ?? 'szálID ASC'
    );

    Flight::renderWithLayout('bonusContent.php', [
        'plot' => $plot,
        'stories' => $stories
    ]);
});
protectedRoute('GET', '/new-plot', function () {
    Flight::renderWithLayout('plotNew.php');
});
protectedRoute('POST', '/newPlot', function () use ($con) {
    require "backend/user/plotNew.php";
});


protectedRoute('GET', '/story/new', function () use ($con) {

    $plotID = (int)($_GET['plot'] ?? 0);

    if ($plotID <= 0) {
        Flight::redirect('/main');
        return;
    }

    $plot = getPlotByID($con, $plotID);

    if ($plot === null) {
        Flight::redirect('/main');
        return;
    }

    Flight::renderWithLayout('storyNew.php', [
        'plot' => $plot
    ]);
});
protectedRoute('POST', '/newStory', function () use ($con) {

    require "backend/user/storyNew.php";
});
protectedRoute('GET', '/storyModify/@id', function ($id) use ($con) {

    $storyID = (int)$id;

    if ($storyID <= 0) {
        Flight::redirect('/main');
        return;
    }

    $story = getStoryByID($con, $storyID);

    if ($story === null) {
        Flight::redirect('/main');
        return;
    }

    $plots = getPlots($con);

    Flight::renderWithLayout('storyModify.php', [
        'story' => $story,
        'plots' => $plots
    ]);
});
protectedRoute('POST', '/modifyStory', function () use ($con) {

    require "backend/user/storyModify.php";
});
protectedRoute('POST', '/storyDelete', function () use ($con) {

    require "backend/user/storyDelete.php";
});
protectedRoute('GET', '/story/@id', function ($id) use ($con) {

    $storyID = (int)$id;

    if ($storyID <= 0) {
        Flight::redirect('/main');
        return;
    }

    $story = getStoryByID($con, $storyID);

    if ($story === null) {
        Flight::redirect('/main');
        return;
    }

    $posts = getPostsByStory($con, $storyID);

    Flight::renderWithLayout('story.php', [
        'story' => $story,
        'posts' => $posts
    ]);
});


protectedRoute('GET', '/post/new', function () use ($con) {

    $storyID = (int)($_GET['story'] ?? 0);

    if ($storyID <= 0) {
        Flight::redirect('/main');
        return;
    }

    $story = getStoryByID($con, $storyID);

    if ($story === null) {
        Flight::redirect('/main');
        return;
    }

    $characters = getUserCharacters(
        $con,
        (int)$_SESSION['userID']
    );

    $posts = getPostsByStory(
        $con,
        $storyID
    );

    Flight::renderWithLayout('postNew.php', [
        'story' => $story,
        'characters' => $characters,
        'posts' => $posts
    ]);
});
protectedRoute('POST', '/newPost', function () use ($con) {

    require "backend/user/postNew.php";
});
protectedRoute('GET', '/postModify/@id', function ($id) use ($con) {

    $postID = (int)$id;

    if ($postID <= 0) {
        Flight::redirect('/main');
        return;
    }

    $post = getPostByID($con, $postID);

    if ($post === null) {
        Flight::redirect('/main');
        return;
    }

    Flight::renderWithLayout('postModify.php', [
        'post' => $post
    ]);
});
protectedRoute('POST', '/modifyPost', function () use ($con) {

    require "backend/user/postModify.php";
});
protectedRoute('POST', '/postDelete', function () use ($con) {

    require "backend/user/postDelete.php";
});
protectedRoute('GET', '/character/@id/posts', function ($id) use ($con) {

    $characterID = (int)$id;

    if ($characterID <= 0) {
        Flight::redirect('/protagonists');
        return;
    }

    $character = getCharacterByID(
        $con,
        $characterID
    );

    if ($character === null) {
        Flight::redirect('/protagonists');
        return;
    }

    $posts = getPostsByCharacter(
        $con,
        $characterID
    );

    Flight::renderWithLayout('characterPosts.php', [
        'character' => $character,
        'posts' => $posts
    ]);
});
protectedRoute('GET', '/post/signature/@id', function ($id) use ($con) {

    $storyID = (int)$id;

    if ($storyID <= 0) {
        Flight::redirect('/main');
        return;
    }

    $story = getStoryByID($con, $storyID);

    if ($story === null) {
        Flight::redirect('/main');
        return;
    }

    $characters = getUserCharacters(
        $con,
        (int)$_SESSION['userID']
    );

    $selectedCharacterID = (int)($_SESSION['multi'] ?? 0);

    $signo = null;

    if ($selectedCharacterID > 0) {

        $signo = getSigno(
            $con,
            $storyID,
            $selectedCharacterID
        );
    }

    Flight::renderWithLayout('signature.php', [
        'story' => $story,
        'characters' => $characters,
        'selectedCharacterID' => $selectedCharacterID,
        'signo' => $signo
    ]);
});
protectedRoute('POST', '/postSignature', function () use ($con) {

    require "backend/user/signature.php";
});


protectedRoute('GET', '/creature', function () use ($con) {

    $species = getAllSpecies($con);

    Flight::renderWithLayout('creature.php', [
        'species' => $species
    ]);
});
protectedRoute('GET', '/creature/new', function () {

    Flight::renderWithLayout('creatureModify.php', [
        'species' => null
    ]);
});
protectedRoute('POST', '/newCreature', function () use ($con) {

    require "backend/user/creatureCreate.php";
});
protectedRoute('GET', '/creatureModify/@id', function ($id) use ($con) {

    $speciesID = (int)$id;

    if ($speciesID <= 0) {
        Flight::redirect('/creature');
        return;
    }

    $species = getSpeciesByID($con, $speciesID);

    if ($species === null) {
        Flight::redirect('/creature');
        return;
    }

    Flight::renderWithLayout('creatureModify.php', [
        'species' => $species
    ]);
});
protectedRoute('POST', '/modifyCreature', function () use ($con) {

    require "backend/user/creatureUpdate.php";
});

protectedRoute('GET', '/astro', function () use ($con) {

    $astrology = getCharactersByAstrology($con);

    Flight::renderWithLayout('astrology.php', [
        'astrology' => $astrology
    ]);
});

protectedRoute('GET', '/avatar', function () use ($con) {

    $characters = getCharactersByPlayby($con);

    Flight::renderWithLayout('avatar.php', [
        'characters' => $characters
    ]);
});

protectedRoute('GET', '/location', function () use ($con) {

    $locations = getAllLocations($con);

    Flight::renderWithLayout('location.php', [
        'locations' => $locations
    ]);
});
protectedRoute('GET', '/location/new', function () {

    Flight::renderWithLayout('locationModify.php', [
        'location' => null
    ]);
});
protectedRoute('POST', '/newLocation', function () use ($con) {

    require "backend/user/locationCreate.php";
});
protectedRoute('GET', '/locationModify/@id', function ($id) use ($con) {

    $locationID = (int)$id;

    if ($locationID <= 0) {
        Flight::redirect('/location');
        return;
    }

    $location = getLocationByID($con, $locationID);

    if ($location === null) {
        Flight::redirect('/location');
        return;
    }

    Flight::renderWithLayout('locationModify.php', [
        'location' => $location
    ]);
});
protectedRoute('POST', '/modifyLocation', function () use ($con) {

    require "backend/user/locationUpdate.php";
});

protectedRoute('GET', '/tool', function () use ($con) {

    $tools = getAllTools($con);

    Flight::renderWithLayout('tool.php', [
        'tools' => $tools
    ]);
});
protectedRoute('GET', '/tool/new', function () {

    Flight::renderWithLayout('toolModify.php', [
        'tool' => null
    ]);
});
protectedRoute('POST', '/newTool', function () use ($con) {

    require "backend/user/toolCreate.php";
});
protectedRoute('GET', '/toolModify/@id', function ($id) use ($con) {

    $toolID = (int)$id;

    if ($toolID <= 0) {
        Flight::redirect('/tool');
        return;
    }

    $tool = getToolByID($con, $toolID);

    if ($tool === null) {
        Flight::redirect('/tool');
        return;
    }

    Flight::renderWithLayout('toolModify.php', [
        'tool' => $tool
    ]);
});
protectedRoute('POST', '/modifyTool', function () use ($con) {

    require "backend/user/toolUpdate.php";
});

protectedRoute('GET', '/feed', function () use ($con) {

    $page = max(
        1,
        (int)($_GET['page'] ?? 1)
    );

    $perPage = 12;

    $totalPosts = getInstagramPostCount($con);

    $totalPages = max(
        1,
        (int)ceil($totalPosts / $perPage)
    );

    if ($page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;

    $posts = getInstagramFeed(
        $con,
        $perPage,
        $offset
    );

    $stories = getActiveInstagramStories($con);

    Flight::renderWithLayout('feed.php', [
        'posts' => $posts,
        'stories' => $stories,
        'page' => $page,
        'totalPages' => $totalPages
    ]);
});
protectedRoute('GET', '/feed/new', function () use ($con) {

    $userID = (int)$_SESSION['userID'];

    $characters = getUserCharactersByStatus($con, $userID);

    Flight::renderWithLayout('instagramPostNew.php', [
        'characters' => $characters,
        'post' => null
    ]);
});
protectedRoute('POST', '/newFeed', function () use ($con) {

    require "backend/user/instaPostCreate.php";
});
protectedRoute('GET', '/feed/post/@id/edit', function ($id) use ($con) {

    $postID = (int)$id;

    if ($postID <= 0) {
        Flight::redirect('/feed');
        return;
    }

    $post = getInstagramPostByID($con, $postID);

    if ($post === null) {
        $_SESSION["hiba"] = "A bejegyzés nem található.";
        Flight::redirect('/feed');
        return;
    }

    $characters = getUserCharacters(
        $con,
        (int)$_SESSION['userID']
    );

    Flight::renderWithLayout('instagramPostNew.php', [
        'characters' => $characters,
        'post' => $post
    ]);
});
protectedRoute('POST', '/updateFeed', function () use ($con) {

    require "backend/user/instaPostUpdate.php";
});
protectedRoute('GET', '/instaStory/new', function () use ($con) {
    $userID = (int)$_SESSION['userID'];
    $characters = getUserCharacters($con, $userID);

    Flight::renderWithLayout('instagramStoryNew.php', [
        'characters' => $characters,
        'story' => null
    ]);
});
protectedRoute('POST', '/newInstaStory', function () use ($con) {
    require "backend/user/instaStoryCreate.php";
});
protectedRoute('GET', '/instaStory/highlight/new', function () use ($con) {

    $userID = (int)$_SESSION['userID'];
    $characterID = (int)($_GET['character'] ?? 0);

    if ($characterID <= 0) {
        Flight::redirect('/protagonists');
        return;
    }

    $characters = getUserCharacters($con, $userID);

    $selectedCharacter = null;

    foreach ($characters as $character) {
        if ((int)$character->multiID === $characterID) {
            $selectedCharacter = $character;
            break;
        }
    }

    if ($selectedCharacter === null) {
        $_SESSION["hiba"] = "Ehhez a karakterhez nem hozhatsz létre kiemelést.";
        Flight::redirect('/protagonists');
        return;
    }

    $stories = getInstagramStoriesByCharacter(
        $con,
        $characterID
    );

    Flight::renderWithLayout('instagramStoryHighlightNew.php', [
        'character' => $selectedCharacter,
        'stories' => $stories
    ]);
});
protectedRoute('POST', '/newInstaStoryHighlight', function () use ($con) {

    require "backend/user/instaStoryHighlightCreate.php";
});
protectedRoute('GET', '/instaStory/highlight/@albumID/edit', function ($albumID) use ($con) {

    $albumID = (int)$albumID;

    if ($albumID <= 0) {
        Flight::redirect('/protagonists');
        return;
    }

    $highlight = getInstagramStoryAlbumByID(
        $con,
        $albumID
    );

    if ($highlight === null) {
        $_SESSION["hiba"] = "A kiemelés nem található.";
        Flight::redirect('/protagonists');
        return;
    }

    $characterID = (int)$highlight->multiID;

    $character = getCharacterForView(
        $con,
        $characterID
    );

    if ($character === null) {
        $_SESSION["hiba"] = "A karakter nem található.";
        Flight::redirect('/protagonists');
        return;
    }

    $stories = getInstagramStoriesByCharacter(
        $con,
        $characterID
    );

    $selectedStoryIDs = getInstagramStoryAlbumStoryIDs(
        $con,
        $albumID
    );

    Flight::renderWithLayout('instagramStoryHighlightNew.php', [
        'character' => $character,
        'highlight' => $highlight,
        'stories' => $stories,
        'selectedStoryIDs' => $selectedStoryIDs
    ]);
});
protectedRoute('POST', '/editInstaStoryHighlight', function () use ($con) {

    require "backend/user/instaStoryHighlightEdit.php";

});


protectedRoute('GET', '/search', function () use ($con) {

    $searchTerm = trim($_GET['q'] ?? '');

    $results = [];

    if ($searchTerm !== '') {
        $results = searchLore($con, $searchTerm);
    }

    Flight::renderWithLayout('search.php', [
        'searchTerm' => $searchTerm,
        'results' => $results
    ]);
});

Flight::start();
