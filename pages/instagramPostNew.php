<?php

$characters = $characters ?? [];
$post = $post ?? null;

$isModify = $post !== null;

$selectedCharacterID = $isModify
    ? (int)$post->multiID
    : (
        isset($_SESSION['multi'])
            ? (int)$_SESSION['multi']
            : 0
    );

?>

<h1 class="text-center mb-4">
    <?php echo $isModify
        ? 'Instagram bejegyzés módosítása'
        : 'Új Instagram bejegyzés';
    ?>
</h1>


<form
    action="<?php echo $isModify ? '/updateFeed' : '/newFeed'; ?>"
    method="post">

    <?php if ($isModify): ?>

        <input
            type="hidden"
            name="postID"
            value="<?php echo (int)$post->instagramPosztID; ?>">

    <?php endif; ?>


    <label for="characterID">
        Karakter:
    </label>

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
                    $selectedCharacterID ===
                    (int)$character->multiID
                ) {
                    echo 'selected';
                }
                ?>>

                <?php echo htmlspecialchars($character->multiNev); ?>

            </option>

        <?php endforeach; ?>

    </select>

    <br>


    <label for="imageURL">
        Kép URL:
    </label>

    <input
        type="text"
        name="imageURL"
        id="imageURL"
        class="form-control"
        value="<?php echo $isModify
            ? htmlspecialchars($post->kepURL)
            : ''; ?>"
        required>

    <br>


    <label for="description">
        Leírás:
    </label>

    <textarea
        name="description"
        id="summernote"><?php
            echo $isModify
                ? $post->leiras
                : '';
        ?></textarea>

    <br>


    <label for="likes">
        Kedvelések száma:
    </label>

    <input
        type="number"
        name="likes"
        id="likes"
        class="form-control"
        min="0"
        value="<?php echo $isModify
            ? (int)$post->likeok
            : 0; ?>"
        required>

    <br>


    <input
        type="submit"
        value="<?php echo $isModify
            ? 'Bejegyzés mentése'
            : 'Bejegyzés közzététele'; ?>"
        class="btn btn-secondary">

</form>
