<?php

$character = $character ?? null;
$posts = $posts ?? [];

?>

<?php if ($character !== null): ?>

    <h1 class="text-center mb-4">
        <?php echo htmlspecialchars($character->multiNev); ?>
    </h1>

    <p class="text-center">
        Összes hozzászólás: <?php echo count($posts); ?>
    </p>


    <?php if (empty($posts)): ?>

        <p class="text-center">
            Ennek a karakternek még nincs hozzászólása.
        </p>

    <?php else: ?>


        <?php foreach ($posts as $post): ?>

            <div class="story-post">

                <div class="p-3 col-sm">
                    <div
                        style="
                            width: 200px;
                            height: 320px;
                            background-image: url('<?php echo htmlspecialchars($post->multiKep); ?>');
                            background-size: cover;
                        "
                        class="mx-auto">
                    </div>

                    <p class="text-center">

                        <a
                            class="text-darks"
                            href="/character/<?php echo (int)$post->multiID; ?>">

                            <?php echo htmlspecialchars($post->multiNev); ?>

                        </a>

                    </p>
                    <p class="text-center">

                        <a
                            href="/story/<?php echo (int)$post->szálID; ?>"
                            class="text-darks">

                            <?php echo htmlspecialchars($post->szálNév); ?>

                        </a>

                    </p>

                </div>


                <div class="poszt col-sm-8">

                    <div class="text-right post-actions">

                        <?php
                        $postDate = new DateTime($post->hszDatum);
                        echo $postDate->format('Y.m.d. H:i');
                        ?>

                        <a
                            href="/postModify/<?php echo (int)$post->hszID; ?>"
                            class="text-darks">
                            || Módosítás ||
                        </a>

                        <form
                            action="/postDelete"
                            method="post"
                            class="post-delete-form"
                            onsubmit="return confirm('Biztosan törölni szeretnéd ezt a hozzászólást?')">

                            <input
                                type="hidden"
                                name="postID"
                                value="<?php echo (int)$post->hszID; ?>">

                            <button
                                type="submit"
                                class="btn btn-link text-darks p-0">
                                Törlés
                            </button>

                        </form>

                    </div>


                    <?php if (!empty($post->signoTop)): ?>

                        <?php echo $post->signoTop; ?>

                    <?php endif; ?>


                    <?php echo $post->hszSzoveg; ?>


                    <?php if (!empty($post->signoBottom)): ?>

                        <?php echo $post->signoBottom; ?>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

<?php endif; ?>