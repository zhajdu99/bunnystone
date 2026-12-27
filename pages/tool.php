<?php

$tools = $tools ?? [];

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
    href="/tool/new"
    class="btn btn-dark m-3">

    + ÚJ

</a>


<div id="toolList">

    <?php foreach ($tools as $tool): ?>

        <div class="card bg-transparent">

            <div
                class="card-header"
                id="heading<?php echo (int)$tool->toolID; ?>">

                <h5 class="mb-0">

                    <button
                        class="btn btn-link collapsed text-darks"
                        data-toggle="collapse"
                        data-target="#collapse<?php echo (int)$tool->toolID; ?>"
                        aria-expanded="false"
                        aria-controls="collapse<?php echo (int)$tool->toolID; ?>">

                        <?php echo htmlspecialchars($tool->toolName); ?>

                    </button>

                </h5>

            </div>


            <div
                id="collapse<?php echo (int)$tool->toolID; ?>"
                class="collapse"
                aria-labelledby="heading<?php echo (int)$tool->toolID; ?>"
                data-parent="#toolList">

                <div class="card-body">

                    <?php echo $tool->toolDesc; ?>

                    <br>

                    <a
                        href="/toolModify/<?php echo (int)$tool->toolID; ?>"
                        class="text-darks">

                        Módosítás

                    </a>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>