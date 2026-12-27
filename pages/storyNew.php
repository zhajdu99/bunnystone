<?php

$plot = $plot ?? null;

?>

<?php if ($plot !== null): ?>

    <h1 class="pb-4">Új szál</h1>

    <p>
        Téma:
        <strong>
            <?php echo htmlspecialchars($plot->témaNév); ?>
        </strong>
    </p>

    <form action="/newStory" method="post">

        <input
            type="hidden"
            name="plotID"
            value="<?php echo (int)$plot->témaID; ?>">


        <label for="storyName">Szál neve:</label>

        <input
            type="text"
            name="storyName"
            id="storyName"
            class="form-control"
            required>

        <br>


        <input
            type="submit"
            value="Szál létrehozása"
            class="btn btn-secondary">

    </form>

<?php endif; ?>