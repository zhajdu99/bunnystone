<?php

$story = $story ?? null;
$characters = $characters ?? [];
$selectedCharacterID = $selectedCharacterID ?? 0;
$signo = $signo ?? null;

$signoValue = '';

if ($signo !== null) {
    $signoValue = $signo->signoTop;

    if ($signo->signoBottom !== '') {
        $signoValue .= '<p>@</p>' . $signo->signoBottom;
    }
}

?>

<?php if ($story !== null): ?>

    <h1 class="pb-4">Egyedi címzés</h1>

    <p>
        Szál:
        <strong>
            <?php echo htmlspecialchars($story->szálNév); ?>
        </strong>
    </p>


    <form action="/postSignature" method="post">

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
                        (int)$selectedCharacterID ===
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


        <label for="summernote">
            Címzés:
        </label>

        <p>
            Az <strong>@</strong> jel választja el a címzés felső
            és alsó részét.
        </p>

        <textarea
            name="signo"
            id="summernote"><?php echo $signoValue; ?></textarea>

        <br>


        <input
            type="submit"
            value="Mentés"
            class="btn btn-secondary">

    </form>

<?php endif; ?>