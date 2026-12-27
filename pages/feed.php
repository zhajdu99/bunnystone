<?php

$posts = $posts ?? [];
$page = $page ?? 1;
$totalPages = $totalPages ?? 1;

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


$stories = $stories ?? [];

$storyCharacters = [];

foreach ($stories as $story) {
    $multiID = (int)$story->multiID;

    // Egy karakter csak egyszer jelenjen meg.
    if (isset($storyCharacters[$multiID])) {
        continue;
    }

    $storyCharacters[$multiID] = $story;
}

?>

<h1 class="text-center mb-4">
    Feed
</h1>

<?php if (!empty($storyCharacters)): ?>

    <div class="instagram-stories">

        <?php foreach ($storyCharacters as $story): ?>

            <div
                class="instagram-story"
                data-instagram-story-trigger
                data-multi-id="<?php echo (int)$story->multiID; ?>">

                <?php if (!empty($story->profilKep)): ?>

                    <img
                        src="<?php echo htmlspecialchars($story->profilKep, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($story->multiNev, ENT_QUOTES, 'UTF-8'); ?>"
                        class="instagram-story-profile-image">

                <?php else: ?>

                    <div class="instagram-story-profile-image instagram-story-profile-placeholder">
                        <span class="material-symbols-outlined">person</span>
                    </div>

                <?php endif; ?>

                <div class="instagram-story-name">
                    <?php echo htmlspecialchars($story->multiNev, ENT_QUOTES, 'UTF-8'); ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<?php
$storyViewerStories = $stories;

require __DIR__ . '/includes/instagramStoryViewer.php';
?>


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


<?php if (empty($posts)): ?>

    <p class="text-center">
        Még nincsenek bejegyzések.
    </p>

<?php else: ?>

    <div class="instagram-feed">

        <?php foreach ($posts as $post): ?>

            <div class="instagram-post">

                <div class="instagram-post-header">

                    <a
                        href="/character/<?php echo (int)$post->multiID; ?>"
                        class="text-darks">

                        <?php if (!empty($post->profilKep)): ?>

                            <img
                                src="<?php echo htmlspecialchars($post->profilKep); ?>"
                                class="instagram-post-profile-image"
                                alt="">

                        <?php endif; ?>

                        <strong>
                            <?php echo htmlspecialchars($post->instagramNev); ?>
                            <?php if ((int)$post->verified === 1): ?>
                                <span class="instagram-verified" aria-label="Hitelesített profil">✓</span>
                            <?php endif; ?>
                        </strong>

                    </a>

                </div>


                <img
                    src="<?php echo htmlspecialchars($post->kepURL); ?>"
                    class="instagram-post-image"
                    alt="Instagram bejegyzés">


                <div class="instagram-post-content">

                    <p class="mb-2">

                        <strong>
                            <?php
                            echo formatInstagramNumber($post->likeok); ?>
                        </strong>

                        kedvelés

                    </p>


                    <?php if (!empty($post->leiras)): ?>

                        <div class="instagram-post-description">

                            <strong>
                                <?php echo htmlspecialchars($post->instagramNev); ?>
                            </strong>

                            <?php echo $post->leiras; ?>

                        </div>

                    <?php endif; ?>


                    <p class="text-muted mt-2 mb-0">

                        <a
                            href="/feed/post/<?php echo (int)$post->instagramPosztID; ?>/edit"
                            class="text-darks">

                            Módosítás

                        </a>

                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<?php if ($totalPages > 1): ?>

    <nav class="mt-4">

        <ul class="pagination justify-content-center">

            <?php if ($page > 1): ?>

                <li class="page-item">

                    <a
                        class="page-link"
                        href="/feed?page=<?php echo $page - 1; ?>">

                        &laquo;

                    </a>

                </li>

            <?php endif; ?>


            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <li
                    class="page-item <?php echo $i === $page ? 'active' : ''; ?>">

                    <a
                        class="page-link"
                        href="/feed?page=<?php echo $i; ?>">

                        <?php echo $i; ?>

                    </a>

                </li>

            <?php endfor; ?>


            <?php if ($page < $totalPages): ?>

                <li class="page-item">

                    <a
                        class="page-link"
                        href="/feed?page=<?php echo $page + 1; ?>">

                        &raquo;

                    </a>

                </li>

            <?php endif; ?>

        </ul>

    </nav>

<?php endif; ?>