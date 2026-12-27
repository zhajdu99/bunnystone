<?php

$characters = $characters ?? [];

?>

<h1 class="text-center mb-4">
    Új Instagram sztori
</h1>


<form
    action="/newInstaStory"
    method="post">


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
                    isset($_SESSION['multi']) &&
                    (int)$_SESSION['multi'] ===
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
        Kép/GIF URL:
    </label>

    <input
        type="text"
        name="imageURL"
        id="imageURL"
        class="form-control"
        required>

    <br>


    <label for="description">
        Leírás:
    </label>

    <textarea
        name="description"
        id="summernote"></textarea>

    <br>


    <input
        type="submit"
        value="Sztori közzététele"
        class="btn btn-secondary">

</form>