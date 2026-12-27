<?php

$story = $story ?? null;
$characters = $characters ?? [];
$posts = $posts ?? [];

?>

<?php if ($story !== null): ?>

    <h1 class="pb-4">Új hozzászólás</h1>

    <p>
        Szál:
        <strong>
            <?php echo htmlspecialchars($story->szálNév); ?>
        </strong>
    </p>


    <form action="/newPost" method="post">

        <input
            type="hidden"
            name="storyID"
            value="<?php echo (int)$story->szálID; ?>">


        <label for="characterID">Karakter:</label>

        <select
            name="characterID"
            id="characterID"
            class="form-control"
            required>

            <?php foreach ($characters as $character): ?>

                <option
                    value="<?php echo (int)$character->multiID; ?>"
                    <?php
                    if (
                        isset($_SESSION['multi']) &&
                        (int)$_SESSION['multi'] === (int)$character->multiID
                    ) {
                        echo 'selected';
                    }
                    ?>>

                    <?php echo htmlspecialchars($character->multiNev); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br>


        <label for="postText">Hozzászólás:</label>

        <textarea
            name="postText"
            id="summernote"
            required></textarea>

        <br>


        <input
            type="submit"
            value="Hozzászólás küldése"
            class="btn btn-secondary">

    </form>

    <br>

    <h3>Korábbi hozzászólások</h3>

    <?php if (empty($posts)): ?>

        <p>Még nincs hozzászólás ebben a szálban.</p>

    <?php else: ?>

        <?php foreach ($posts as $post): ?>

            <div class="row p-3 m-2 b-1 projektek">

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

                    <p class="text-right">

                        <?php echo htmlspecialchars($post->hszDatum); ?>

                    </p>

                    <p class="text-justify">

                        <?php echo $post->hszSzoveg; ?>

                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

<?php endif; ?>