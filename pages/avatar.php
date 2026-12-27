<?php

$characters = $characters ?? [];

?>

<h1 class="pb-4 text-center">
    Kis világunk
</h1>


<h3 class="text-center m-3 pb-4">

    <a href="/creature" class="text-darks">
        Fajok
    </a>

    ||

    <a href="/astro" class="text-darks">
        Horoszkóp
    </a>

    ||

    <a href="/avatar" class="text-darks">
        Avatar alanyok
    </a>

    ||

    <a href="/location" class="text-darks">
        Helyszínek
    </a>

    ||

    <a href="/tool" class="text-darks">
        Tárgyak
    </a>

</h3>


<div class="avatar-list">

    <?php if (empty($characters)): ?>

        <p class="text-center">
            Még nincs elérhető avatar alany.
        </p>

    <?php else: ?>

        <?php foreach ($characters as $character): ?>

            <div class="avatar-entry">

                <span>
                    <?php echo htmlspecialchars($character->playby); ?>
                </span>

                <span>
                    (
                    <a
                        href="/character/<?php echo (int)$character->multiID; ?>"
                        class="text-darks">

                        <?php echo htmlspecialchars($character->multiNev); ?>

                    </a>
                    )

                </span>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>