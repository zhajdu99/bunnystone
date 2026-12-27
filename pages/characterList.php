<?php

$statuses = $statuses ?? [];
$selectedStatus = $selectedStatus ?? null;
$characters = $characters ?? [];

?>

<div class="row justify-content-center">

    <?php foreach ($statuses as $status): ?>

        <a
            href="/protagonists/status/<?php echo (int)$status->statuszID; ?>"
            class="px-3 text-darks">

            <?php echo htmlspecialchars($status->statuszNev); ?>

        </a>

    <?php endforeach; ?>

</div>


<?php if ($selectedStatus !== null): ?>

    <h1 class="text-center mb-4">
        <?php echo htmlspecialchars($selectedStatus->statuszNev); ?>
    </h1>


    <?php

    $currentUserID = null;

    foreach ($characters as $character):

        if ($currentUserID !== (int)$character->felhasználóID):

            if ($currentUserID !== null):
                echo '</div>';
            endif;

            $currentUserID = (int)$character->felhasználóID;

    ?>

            <h3 class="text-center">
                #<?php echo htmlspecialchars($character->Felhasználónév); ?>
            </h3>

            <div class="gallery justify-content-center">

            <?php endif; ?>


            <?php

            $today = new DateTime();

            $birthDate = new DateTime($character->multiSzul);
            $alternativeDate = new DateTime($character->multiValt);

            $isBirthday =
                $today->format('m-d') === $birthDate->format('m-d') ||
                $today->format('m-d') === $alternativeDate->format('m-d');

            ?>


            <div class="gallery-div m-2">

                <a href="/character/<?php echo (int)$character->multiID; ?>">

                    <div class="character-image-container">

                        <div
                            class="character-image"
                            style="background-image: url('<?php echo htmlspecialchars($character->multiKep); ?>')">
                        </div>

                        <?php if ($isBirthday): ?>

                            <img
                                src="https://imgur.com/XTrgJYt.png"
                                class="lufi"
                                alt="Születésnap">

                        <?php endif; ?>

                    </div>

                    <h5
                        style="color: <?php echo htmlspecialchars($character->fajSzín); ?>">

                        <?php echo htmlspecialchars($character->multiNev); ?>

                    </h5>

                </a>

            </div>


        <?php endforeach; ?>


        <?php if ($currentUserID !== null): ?>

            </div>

        <?php endif; ?>

    <?php endif; ?>