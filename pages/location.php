<?php

$locations = $locations ?? [];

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


<a
    href="/location/new"
    class="btn btn-dark m-3">

    + ÚJ

</a>


<div id="locationList">

    <?php foreach ($locations as $location): ?>

        <div class="card bg-transparent">

            <div
                class="card-header"
                id="heading<?php echo (int)$location->locationID; ?>">

                <h5 class="mb-0">

                    <button
                        class="btn btn-link collapsed text-darks"
                        data-toggle="collapse"
                        data-target="#collapse<?php echo (int)$location->locationID; ?>"
                        aria-expanded="false"
                        aria-controls="collapse<?php echo (int)$location->locationID; ?>">

                        <?php echo htmlspecialchars($location->locationName); ?>

                    </button>

                </h5>

            </div>


            <div
                id="collapse<?php echo (int)$location->locationID; ?>"
                class="collapse"
                aria-labelledby="heading<?php echo (int)$location->locationID; ?>"
                data-parent="#locationList">

                <div class="card-body">

                    <?php echo $location->locationDesc; ?>

                    <br>

                    <a
                        href="/locationModify/<?php echo (int)$location->locationID; ?>"
                        class="text-darks">

                        Módosítás

                    </a>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>