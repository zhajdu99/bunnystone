<?php

$story = $story ?? null;
$plots = $plots ?? [];

?>

<?php if ($story !== null): ?>

    <h1 class="pb-4">Szál módosítása</h1>

    <form action="/modifyStory" method="post">

        <input
            type="hidden"
            name="storyID"
            value="<?php echo (int)$story->szálID; ?>">


        <label for="storyName">Szál neve:</label>

        <input
            type="text"
            name="storyName"
            id="storyName"
            class="form-control"
            required
            value="<?php echo htmlspecialchars($story->szálNév); ?>">

        <br>


        <label for="plotID">Téma:</label>

        <select
            name="plotID"
            id="plotID"
            class="form-control"
            required>

            <?php foreach ($plots as $plot): ?>

                <option
                    value="<?php echo (int)$plot->témaID; ?>"
                    <?php
                    if ((int)$plot->témaID === (int)$story->témaID) {
                        echo 'selected';
                    }
                    ?>>

                    <?php echo htmlspecialchars($plot->témaNév); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br>


        <input
            type="submit"
            value="Mentés"
            class="btn btn-secondary">

    </form>

<?php endif; ?>