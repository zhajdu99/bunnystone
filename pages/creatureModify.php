<?php

$species = $species ?? null;

$isEdit = $species !== null;

?>

<?php if ($isEdit): ?>

    <h1 class="pb-4">
        Faj módosítása
    </h1>

    <form action="/modifyCreature" method="post">

<?php else: ?>

    <h1 class="pb-4">
        Új faj
    </h1>

    <form action="/newCreature" method="post">

<?php endif; ?>


<label for="speciesName">
    Faj neve:
</label>

<input
    type="text"
    name="fajNév"
    id="speciesName"
    class="form-control"
    required
    value="<?php
        echo $isEdit
            ? htmlspecialchars($species->fajNév)
            : '';
    ?>">

<br>


<label for="speciesColor">
    Faj színe:
</label>

<input
    type="text"
    name="fajSzín"
    id="speciesColor"
    class="form-control"
    value="<?php
        echo $isEdit
            ? htmlspecialchars($species->fajSzín)
            : '';
    ?>">

<br>


<label for="kortalan">
    Kortalan faj:
</label>

<input
    type="checkbox"
    name="kortalan"
    id="kortalan"
    <?php
    if (
        $isEdit &&
        $species->kortalan === 'on'
    ) {
        echo 'checked';
    }
    ?>>

<br>


<label for="summernote">
    Leírás:
</label>

<textarea
    name="fajLeiras"
    id="summernote"><?php
        echo $isEdit
            ? $species->fajLeiras
            : '';
    ?></textarea>

<br>


<?php if ($isEdit): ?>

    <input
        type="hidden"
        name="speciesID"
        value="<?php echo (int)$species->fajID; ?>">

    <input
        type="submit"
        value="Mentés"
        class="btn btn-secondary">

<?php else: ?>

    <input
        type="submit"
        value="Faj létrehozása"
        class="btn btn-secondary">

<?php endif; ?>


</form>