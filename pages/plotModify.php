<?php

$plot = $plot ?? null;

?>

<?php if ($plot !== null): ?>

    <h1 class="pb-4">Téma módosítása</h1>

    <form action="/plotModify" method="post">

        <input
            type="hidden"
            name="plotID"
            value="<?php echo (int)$plot->témaID; ?>">

        <label for="plotName">Téma neve:</label>

        <input
            type="text"
            name="plotName"
            id="plotName"
            class="form-control"
            required
            value="<?php echo htmlspecialchars($plot->témaNév); ?>">

        <br>


        <label for="plotImage">Téma képe:</label>

        <input
            type="text"
            name="plotImage"
            id="plotImage"
            class="form-control"
            required
            value="<?php echo htmlspecialchars($plot->témaKép); ?>">

        <br>


        <input
            type="submit"
            value="Mentés"
            class="btn btn-secondary">

    </form>

<?php endif; ?>