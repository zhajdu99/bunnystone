<?php

$character = $character ?? null;
$postCount = $postCount ?? 0;

$instagramProfile = $instagramProfile ?? null;
$instagramPosts = $instagramPosts ?? [];

$instagramStories = $instagramStories ?? [];

$instagramHighlights = $instagramHighlights ?? [];

$view = $view ?? 'classic';

if ($character === null) {
    return;
}


$birthDate = new DateTime($character->multiSzul);
$alternativeBirthDate = new DateTime($character->multiValt);
$today = new DateTime();


$age = 0;

if ((int)$birthDate->format('m') < 7) {
    $age = 1;
}

for (
    $year = (int)$birthDate->format('Y') + 1;
    $year < (int)$today->format('Y');
    $year++
) {
    $age += 2;
}

if ($today->format('m-d') > $birthDate->format('m-d')) {
    $age++;
}

if ($today->format('m-d') > $alternativeBirthDate->format('m-d')) {
    $age++;
}


$isAgeless = $character->kortalan === 'on';


$isOwner = isset($_SESSION['userID'])
    && (int)$_SESSION['userID'] === (int)$character->userID;

if ($instagramProfile === null) {
    $view = 'classic';
}

?>

<?php if ($isOwner): ?>

    <p class="text-right">
        <a
            href="/character/<?php echo (int)$character->multiID; ?>/edit"
            class="text-darks">
            Módosítás
        </a>
    </p>

<?php endif; ?>


<h1 class="text-center mb-4">
    <?php echo htmlspecialchars($character->multiNev); ?>
</h1>

<?php if ($instagramProfile !== null): ?>

    <div class="text-center mb-4">

        <a
            href="/character/<?php echo (int)$character->multiID; ?>"
            class="<?php echo $view === 'instagram' ? 'font-weight-bold' : ''; ?> text-darks">

            Instagram

        </a>

        <span class="mx-2">||</span>

        <a
            href="/character/<?php echo (int)$character->multiID; ?>?view=classic"
            class="<?php echo $view === 'classic' ? 'font-weight-bold' : ''; ?> text-darks">

            Karakter

        </a>

    </div>

<?php endif; ?>


<?php if ($view === 'instagram' && $instagramProfile !== null): ?>

    <div class="instagram-profile">

        <div class="row justify-content-center mb-5">

            <div class="col-md-3 text-center">

                <?php if (!empty($instagramStories)): ?>

                    <div
                        class="instagram-character-story-trigger"
                        data-instagram-story-trigger
                        data-multi-id="<?php echo (int)$character->multiID; ?>">
                        <img
                            src="<?php echo htmlspecialchars(
                                        $instagramProfile->profilKep,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>"
                            class="instagram-profile-image"
                            alt="<?php echo htmlspecialchars(
                                        $instagramProfile->instagramNev,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>">
                    </div>

                <?php else: ?>

                    <img
                        src="<?php echo htmlspecialchars(
                                    $instagramProfile->profilKep,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"
                        class="instagram-profile-image"
                        alt="<?php echo htmlspecialchars(
                                    $instagramProfile->instagramNev,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>">

                <?php endif; ?>

            </div>


            <div class="col-md-5 my-auto">

                <h3>
                    <?php echo htmlspecialchars($instagramProfile->instagramNev); ?>
                    <?php if ((int)$instagramProfile->verified === 1): ?>
                        <span class="instagram-verified" aria-label="Hitelesített profil">✓</span>
                    <?php endif; ?>
                </h3>

                <p>
                    <?php
                    function formatInstagramNumber($number)
                    {
                        $number = (int)$number;

                        if ($number >= 1000000) {
                            return rtrim(rtrim(number_format($number / 1000000, 1, '.', ''), '0'), '.') . 'M';
                        }

                        if ($number >= 1000) {
                            return rtrim(rtrim(number_format($number / 1000, 1, '.', ''), '0'), '.') . 'K';
                        }

                        return number_format($number, 0, '', ' ');
                    }
                    ?>
                    <strong>
                        <?php echo formatInstagramNumber($instagramProfile->kovetok); ?>
                    </strong>
                    követő
                    &nbsp;&nbsp;

                    <strong>
                        <?php echo formatInstagramNumber($instagramProfile->kovetettek); ?>
                    </strong>
                    követett
                </p>

                <?php if (!empty($instagramProfile->bio)): ?>

                    <p>
                        <?php echo nl2br(htmlspecialchars($instagramProfile->bio)); ?>
                    </p>

                <?php endif; ?>

            </div>

        </div>
        <?php if (!empty($instagramHighlights) || $isOwner): ?>

            <div class="instagram-highlights">

                <?php foreach ($instagramHighlights as $highlight): ?>

                    <div class="instagram-highlight-wrapper">

                        <div
                            class="instagram-highlight"
                            data-instagram-highlight-trigger
                            data-highlight-id="<?php echo (int)$highlight->instagramSztoriAlbumID; ?>">

                            <?php if (!empty($highlight->boritoURL)): ?>

                                <img
                                    src="<?php echo htmlspecialchars(
                                                $highlight->boritoURL,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>"
                                    class="instagram-highlight-image"
                                    alt="<?php echo htmlspecialchars(
                                                $highlight->nev,
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>">

                            <?php else: ?>

                                <div class="instagram-highlight-image instagram-highlight-placeholder">
                                    <span class="material-symbols-outlined">
                                        photo_library
                                    </span>
                                </div>

                            <?php endif; ?>

                            <div class="instagram-highlight-name">
                                <?php echo htmlspecialchars(
                                    $highlight->nev,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>
                            </div>

                        </div>

                        <?php if ($isOwner): ?>

                            <a
                                href="/instaStory/highlight/<?php echo (int)$highlight->instagramSztoriAlbumID; ?>/edit"
                                class="instagram-highlight-edit">
                                Módosítás
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>


                <?php if ($isOwner): ?>

                    <a
                        href="/instaStory/highlight/new?character=<?php echo (int)$character->multiID; ?>"
                        class="instagram-highlight instagram-highlight-new"
                        aria-label="Új kiemelés létrehozása">

                        <div class="instagram-highlight-image instagram-highlight-new-image">
                            <span class="material-symbols-outlined">
                                add
                            </span>
                        </div>

                        <div class="instagram-highlight-name">
                            Új
                        </div>

                    </a>

                <?php endif; ?>

            </div>


        <?php endif; ?>
        <?php if ($isOwner): ?>

            <p class="text-center mb-4">

                <a
                    href="/feed/new"
                    class="text-darks">

                    + Új bejegyzés

                </a>

                &nbsp;&nbsp;

                <a
                    href="/instaStory/new"
                    class="text-darks">

                    + Új sztori

                </a>

            </p>

        <?php endif; ?>
        <?php if (!empty($instagramPosts)): ?>

            <div class="row">

                <?php foreach ($instagramPosts as $post): ?>

                    <div class="col-4 p-1">

                        <a
                            href="#instagramPost<?php echo (int)$post->instagramPosztID; ?>"
                            data-toggle="modal">

                            <div
                                class="instagram-grid-image"
                                style="
                                    background-image: url('<?php echo htmlspecialchars($post->kepURL); ?>');
                                ">
                            </div>

                        </a>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="text-center">
                Még nincs bejegyzés.
            </p>

        <?php endif; ?>

    </div>

    <?php foreach ($instagramPosts as $post): ?>

        <div
            class="modal fade"
            id="instagramPost<?php echo (int)$post->instagramPosztID; ?>"
            tabindex="-1"
            role="dialog"
            aria-hidden="true">

            <div
                class="modal-dialog modal-lg modal-dialog-centered"
                role="document">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <?php echo htmlspecialchars($instagramProfile->instagramNev); ?>

                        </h5>


                        <button
                            type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Bezárás">

                            <span aria-hidden="true">&times;</span>

                        </button>

                    </div>


                    <div class="modal-body">

                        <img
                            src="<?php echo htmlspecialchars($post->kepURL); ?>"
                            class="img-fluid w-100"
                            alt="Instagram bejegyzés">


                        <div class="mt-3">

                            <p>
                                <strong>
                                    <?php echo formatInstagramNumber($post->likeok); ?>
                                </strong>
                                kedvelés
                            </p>


                            <?php if (!empty($post->leiras)): ?>

                                <div>
                                    <?php echo $post->leiras; ?>
                                </div>


                            <?php endif; ?>


                            <p class="text-muted mt-3">

                                <a
                                    href="/feed/post/<?php echo (int)$post->instagramPosztID; ?>/edit"
                                    class="text-darks ml-auto">

                                    Módosítás

                                </a>

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

    </div>

    <?php
    $storyViewerStories = $instagramStories;
    $storyViewerHighlights = $instagramHighlights;

    require __DIR__ . '/includes/instagramStoryViewer.php';
    ?>

<?php elseif ($view === 'classic'): ?>
    <div class="row justify-content-center mt-5 mb-3">

        <div class="col-lg-3 ml-3">

            <div
                style="
                width: 200px;
                height: 320px;
                background-image: url('<?php echo htmlspecialchars($character->multiKep); ?>');
                background-size: cover;
                background-position: center;
            "
                class="mx-auto">
            </div>

        </div>


        <div class="col-lg-4 my-auto">

            <p class="text-center">

                <strong>Kor:</strong>

                <?php if ($isAgeless): ?>

                    Kortalan

                    <?php if ((int)$character->fajID === 14): ?>
                        (<?php echo $age; ?>)
                    <?php endif; ?>

                <?php else: ?>

                    <?php echo $age; ?>

                <?php endif; ?>


                <br>


                <strong>Szülinap:</strong>

                <?php
                echo $birthDate->format('n.d.');
                ?>

                (<?php echo $alternativeBirthDate->format('n.d.'); ?>)


                <br>


                <strong>Horoszkóp:</strong>

                <?php echo htmlspecialchars($character->multiHoroszkop); ?>


                <br>


                <strong>Faj:</strong>

                <span
                    style="color: <?php echo htmlspecialchars($character->fajSzín); ?>">
                    <?php echo htmlspecialchars($character->fajNév); ?>
                </span>


                <br>


                <strong>Magasság:</strong>

                <?php echo (int)$character->multiMagassag; ?> cm


                <br>


                <strong>Kapcsolati státusz:</strong>

                <?php echo htmlspecialchars($character->multiCsaladi); ?>


                <br>


                <strong>Szexualitás:</strong>

                <?php echo htmlspecialchars($character->multiSzex); ?>


                <br>


                <strong>Play by:</strong>

                <?php echo htmlspecialchars($character->playby); ?>


                <br>


                <strong>Státusz:</strong>

                <?php echo htmlspecialchars($character->statuszNev); ?>


                <br>


                <a
                    href="/character/<?php echo (int)$character->multiID; ?>/posts"
                    class="text-darks kicsiLink">

                    <strong>Összes hozzászólás:</strong>

                    <?php echo $postCount; ?>

                </a>

            </p>

        </div>

    </div>


    <div class="p-3">

        <?php echo $character->multiET; ?>

    </div>
<?php endif; ?>