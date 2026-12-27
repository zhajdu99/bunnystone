<?php
$character = $character ?? null;
$highlight = $highlight ?? null;
$stories = $stories ?? [];
$selectedStoryIDs = $selectedStoryIDs ?? [];

if ($character === null) {
    return;
}

$isEdit = $highlight !== null;
?>

<h1 class="text-center mb-4">
    <?php echo $isEdit
        ? 'Instagram kiemelés módosítása'
        : 'Új Instagram kiemelés'; ?>
</h1>


<form
    action="<?php echo $isEdit
        ? '/editInstaStoryHighlight'
        : '/newInstaStoryHighlight'; ?>"
    method="post">


    <p>
        <strong>Karakter:</strong>
        <?php echo htmlspecialchars(
            $character->multiNev,
            ENT_QUOTES,
            'UTF-8'
        ); ?>
    </p>

    <input
        type="hidden"
        name="characterID"
        value="<?php echo (int)$character->multiID; ?>">

    <?php if ($isEdit): ?>

        <input
            type="hidden"
            name="albumID"
            value="<?php echo (int)$highlight->instagramSztoriAlbumID; ?>">

    <?php endif; ?>

    <br>


    <label for="name">
        Kiemelés neve:
    </label>

    <input
        type="text"
        name="name"
        id="name"
        class="form-control"
        maxlength="100"
        value="<?php echo htmlspecialchars(
            $highlight->nev ?? '',
            ENT_QUOTES,
            'UTF-8'
        ); ?>"
        required>

    <br>


    <label for="coverURL">
        Borítókép URL:
    </label>

    <input
        type="text"
        name="coverURL"
        id="coverURL"
        class="form-control"
        value="<?php echo htmlspecialchars(
            $highlight->boritoURL ?? '',
            ENT_QUOTES,
            'UTF-8'
        ); ?>">

    <br>


    <?php if (!empty($stories)): ?>

        <h5 class="mt-4 mb-3">
            Sztorik a kiemelésben
        </h5>

        <div class="instagram-highlight-story-selection">

            <?php foreach ($stories as $story): ?>

                <?php
                $storyID = (int)$story->instagramSztoriID;

                $isSelected = in_array(
                    $storyID,
                    $selectedStoryIDs,
                    true
                );
                ?>

                <label class="instagram-highlight-story-option">

                    <input
                        type="checkbox"
                        name="storyIDs[]"
                        value="<?php echo $storyID; ?>"
                        <?php echo $isSelected ? 'checked' : ''; ?>>

                    <div class="instagram-highlight-story-image-wrapper">

                        <img
                            src="<?php echo htmlspecialchars(
                                $story->kepURL,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>"
                            class="instagram-highlight-story-image"
                            alt="Instagram sztori">

                        <div class="instagram-highlight-story-check">
                            <span class="material-symbols-outlined">
                                check
                            </span>
                        </div>

                    </div>

                </label>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="text-center mt-4">
            Ehhez a karakterhez még nincs sztori.
        </p>

    <?php endif; ?>


    <br>


    <input
        type="submit"
        value="<?php echo $isEdit
            ? 'Módosítás mentése'
            : 'Kiemelés létrehozása'; ?>"
        class="btn btn-secondary">

</form>