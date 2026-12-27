<?php

$species = $species ?? [];

?>

<h1 class="pb-4 text-center">Kis világunk</h1>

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


<a
    href="/creature/new"
    class="btn btn-dark m-3">

    + ÚJ FAJ

</a>


<div id="speciesList">

    <?php foreach ($species as $speciesRow): ?>

        <div class="card bg-transparent">

            <div
                class="card-header"
                id="heading<?php echo (int)$speciesRow->fajID; ?>">

                <h5 class="mb-0">

                    <button
                        class="btn btn-link collapsed font-weight-bold"
                        style="color: <?php echo htmlspecialchars($speciesRow->fajSzín); ?>;"
                        data-toggle="collapse"
                        data-target="#collapse<?php echo (int)$speciesRow->fajID; ?>"
                        aria-expanded="false"
                        aria-controls="collapse<?php echo (int)$speciesRow->fajID; ?>">

                        <?php echo htmlspecialchars($speciesRow->fajNév); ?>

                    </button>

                </h5>

            </div>


            <div
                id="collapse<?php echo (int)$speciesRow->fajID; ?>"
                class="collapse"
                aria-labelledby="heading<?php echo (int)$speciesRow->fajID; ?>"
                data-parent="#speciesList">

                <div class="card-body">

                    <?php echo $speciesRow->fajLeiras; ?>

                    <br>

                    <a
                        href="/creatureModify/<?php echo (int)$speciesRow->fajID; ?>"
                        class="text-darks">

                        Módosítás

                    </a>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>