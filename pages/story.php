<?php

$story = $story ?? null;
$posts = $posts ?? [];

?>

<?php if ($story !== null): ?>

    <h1>
        <?php echo htmlspecialchars($story->szálNév); ?>
    </h1>

    <p>
        Téma:
        <a
            href="/plot/<?php echo (int)$story->témaID; ?>"
            class="text-darks">

            <?php echo htmlspecialchars($story->témaNév); ?>

        </a>
    </p>


    <a
        href="/post/new?story=<?php echo (int)$story->szálID; ?>"
        class="btn btn-dark m-3">

        + Új hozzászólás

    </a>


    <?php if (empty($posts)): ?>

        <p>Még nincs hozzászólás.</p>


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

                    <div class="poszt">
                        <?php echo $post->hszSzoveg; ?>
                    </div>



                    <?php if (!empty($post->signoBottom)): ?>

                        <?php echo $post->signoBottom; ?>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>


    <br>

    <a
        href="/post/signature/<?php echo (int)$story->szálID; ?>"
        class="text-darks">

        Egyedi címzés hozzáadása

    </a>


<?php endif; ?>