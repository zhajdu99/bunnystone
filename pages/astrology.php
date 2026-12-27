<?php

$astrology = $astrology ?? [];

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


<div id="astrologyList">

    <?php

    $currentAstrology = null;

    foreach ($astrology as $character):

        if ($currentAstrology !== $character->multiHoroszkop):

            if ($currentAstrology !== null):
                echo '</div>';
                echo '</div>';
            endif;

            $currentAstrology = $character->multiHoroszkop;
    ?>

            <div class="card bg-transparent">

                <div
                    class="card-header"
                    id="heading<?php echo htmlspecialchars($currentAstrology); ?>">

                    <h5 class="mb-0">

                        <button
                            class="btn btn-link collapsed text-darks"
                            data-toggle="collapse"
                            data-target="#collapse<?php echo htmlspecialchars($currentAstrology); ?>"
                            aria-expanded="false"
                            aria-controls="collapse<?php echo htmlspecialchars($currentAstrology); ?>">

                            <?php echo htmlspecialchars($currentAstrology); ?>

                        </button>

                    </h5>

                </div>


                <div
                    id="collapse<?php echo htmlspecialchars($currentAstrology); ?>"
                    class="collapse"
                    aria-labelledby="heading<?php echo htmlspecialchars($currentAstrology); ?>"
                    data-parent="#astrologyList">

                    <div class="card-body">

        <?php endif; ?>


                        <a
                            href="/character/<?php echo (int)$character->multiID; ?>"
                            class="text-darks">

                            <?php echo htmlspecialchars($character->multiNev); ?>

                        </a>

                        <br>


    <?php endforeach; ?>


    <?php if ($currentAstrology !== null): ?>

                    </div>

                </div>

            </div>

    <?php endif; ?>

</div>