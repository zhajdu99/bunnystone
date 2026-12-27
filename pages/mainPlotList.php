<?php

$plots = $plots ?? [];

?>

<h1>The Main Plot</h1>

<p>A történetszálak...</p>

<a href="/new-plot">
    <p class="text-darks">+ Új téma hozzáadása</p>
</a>

<div class="container">

    <div class="gallery">

        <?php foreach ($plots as $plot): ?>

            <div class="szalprojektek p-2 m-2">

                <a href="/plotModify/<?php echo (int)$plot->témaID; ?>">

                    <span class="material-symbols-outlined float-right text-darks">
                        more_vert
                    </span>

                </a>

                <a href="/plot/<?php echo (int)$plot->témaID; ?>">

                    <img
                        src="<?php echo htmlspecialchars($plot->témaKép); ?>"
                        style="width: 150px; height: 107px; margin: 0 auto;"
                        class="img-thumbnail row"
                        alt="<?php echo htmlspecialchars($plot->témaNév); ?>">

                    <p class="text-wrap text-center text-darks">
                        <?php echo htmlspecialchars($plot->témaNév); ?>
                    </p>

                </a>

            </div>

        <?php endforeach; ?>

    </div>

</div>