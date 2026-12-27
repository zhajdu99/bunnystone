<?php

$post = $post ?? null;

?>

<?php if ($post !== null): ?>

    <h1 class="pb-4">Hozzászólás módosítása</h1>

    <p>
        Szál:
        <strong>
            <?php echo htmlspecialchars($post->szálNév); ?>
        </strong>
    </p>

    <p>
        Karakter:
        <strong>
            <?php echo htmlspecialchars($post->multiNev); ?>
        </strong>
    </p>


    <form action="/modifyPost" method="post">

        <input
            type="hidden"
            name="postID"
            value="<?php echo (int)$post->hszID; ?>">


        <label for="postText">Hozzászólás:</label>

        <textarea
            name="postText"
            id="summernote"><?php echo $post->hszSzoveg; ?></textarea>

        <br>


        <input
            type="submit"
            value="Mentés"
            class="btn btn-secondary">

    </form>

<?php endif; ?>