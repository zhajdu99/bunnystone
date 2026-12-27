<?php

$tool = $tool ?? null;

$isEdit = $tool !== null;

?>

<?php if ($isEdit): ?>

    <h1 class="pb-4">
        Tárgy módosítása
    </h1>

    <form action="/modifyTool" method="post">

<?php else: ?>

    <h1 class="pb-4">
        Új tárgy
    </h1>

    <form action="/newTool" method="post">

<?php endif; ?>


<label for="toolName">
    Tárgy neve:
</label>

<input
    type="text"
    name="toolName"
    id="toolName"
    class="form-control"
    required
    value="<?php
        echo $isEdit
            ? htmlspecialchars($tool->toolName)
            : '';
    ?>">

<br>


<label for="summernote">
    Leírás:
</label>

<textarea
    name="toolDesc"
    id="summernote"><?php
        echo $isEdit
            ? $tool->toolDesc
            : '';
    ?></textarea>

<br>


<?php if ($isEdit): ?>

    <input
        type="hidden"
        name="toolID"
        value="<?php echo (int)$tool->toolID; ?>">

    <input
        type="submit"
        value="Mentés"
        class="btn btn-secondary">

<?php else: ?>

    <input
        type="submit"
        value="Tárgy létrehozása"
        class="btn btn-secondary">

<?php endif; ?>


</form>