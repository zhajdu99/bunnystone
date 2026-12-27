<?php

$location = $location ?? null;

$isEdit = $location !== null;

?>

<?php if ($isEdit): ?>

    <h1 class="pb-4">
        Helyszín módosítása
    </h1>

    <form action="/modifyLocation" method="post">

<?php else: ?>

    <h1 class="pb-4">
        Új helyszín
    </h1>

    <form action="/newLocation" method="post">

<?php endif; ?>


<label for="locationName">
    Helyszín neve:
</label>

<input
    type="text"
    name="locationName"
    id="locationName"
    class="form-control"
    required
    value="<?php
        echo $isEdit
            ? htmlspecialchars($location->locationName)
            : '';
    ?>">

<br>


<label for="summernote">
    Leírás:
</label>

<textarea
    name="locationDesc"
    id="summernote"><?php
        echo $isEdit
            ? $location->locationDesc
            : '';
    ?></textarea>

<br>


<?php if ($isEdit): ?>

    <input
        type="hidden"
        name="locationID"
        value="<?php echo (int)$location->locationID; ?>">

    <input
        type="submit"
        value="Mentés"
        class="btn btn-secondary">

<?php else: ?>

    <input
        type="submit"
        value="Helyszín létrehozása"
        class="btn btn-secondary">

<?php endif; ?>


</form>