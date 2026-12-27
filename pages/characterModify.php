<?php

$character = $character ?? null;
$species = $species ?? [];
$statuses = $statuses ?? [];
$instagramProfile = $instagramProfile ?? null;

$isEdit = $character !== null;
$birthDate = '';

if ($isEdit && !empty($character->multiSzul)) {
    $birthDate = (new DateTime($character->multiSzul))->format('Y-m-d');
}
?>

<?php if ($isEdit): ?>

    <h1 class="pb-4">Karakter módosítása</h1>
    <form action="/modifyCharacter" method="post">

    <?php else: ?>

        <h1 class="pb-4">Új karakter regisztrálása</h1>
        <form action="/newCharacter" method="post">

        <?php endif; ?>

        <label for="multiNev">Teljes név:</label>
        <input
            type="text"
            name="multiNév"
            id="multiNev"
            class="form-control"
            required
            value="<?php echo $isEdit ? htmlspecialchars($character->multiNev) : ''; ?>">

        <br>

        <label for="multiKep">Avatar kép:</label>
        <input
            type="text"
            name="multiKép"
            id="multiKep"
            class="form-control"
            required
            value="<?php echo $isEdit ? htmlspecialchars($character->multiKep) : ''; ?>">

        <br>


        <label for="playby">Play by:</label>
        <input
            type="text"
            name="playby"
            id="playby"
            class="form-control"
            <?php echo $isEdit ? 'required' : ''; ?>
            value="<?php echo $isEdit ? htmlspecialchars($character->playby) : ''; ?>">

        <br>


        <label for="multiMagassag">Magasság:</label>
        <input
            type="number"
            name="multiMagassag"
            id="multiMagassag"
            class="form-control"
            value="<?php echo $isEdit ? (int)$character->multiMagassag : ''; ?>">

        <br>


        <label for="multiSzex">Szexualitás:</label>
        <input
            type="text"
            name="multiSzex"
            id="multiSzex"
            class="form-control"
            value="<?php echo $isEdit ? htmlspecialchars($character->multiSzex) : ''; ?>">

        <br>


        <label for="multiCsaladi">Kapcsolati státusz:</label>
        <input
            type="text"
            name="multiCsaladi"
            id="multiCsaladi"
            class="form-control"
            value="<?php echo $isEdit ? htmlspecialchars($character->multiCsaladi) : ''; ?>">

        <br>



        <label for="faj">Faj:</label>

        <select
            name="faj"
            id="faj"
            class="form-control"
            required>

            <?php foreach ($species as $speciesRow): ?>

                <option
                    value="<?php echo (int)$speciesRow->fajID; ?>"
                    <?php
                    if (
                        $isEdit &&
                        (int)$character->fajID === (int)$speciesRow->fajID
                    ) {
                        echo 'selected';
                    }
                    ?>>

                    <?php echo htmlspecialchars($speciesRow->fajNév); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br>



        <label for="szul">Születési dátum:</label>

        <input
            type="date"
            name="szul"
            id="szul"
            class="form-control"
            value="<?php echo $birthDate; ?>">

        <br>



        <label for="valtottastro">Váltott horoszkóp:</label>

        <input
            type="checkbox"
            name="valtottastro"
            id="valtottastro"
            <?php
            if (
                $isEdit &&
                $character->valtottAstro === 'on'
            ) {
                echo 'checked';
            }
            ?>>

        <br>



        <input
            type="text"
            id="astro"
            name="astro"
            readonly
            class="form-control mb-3"
            placeholder="Horoszkóp"
            value="<?php echo $isEdit ? htmlspecialchars($character->multiHoroszkop) : ''; ?>">



        <label for="multiStatuszID">Státusz:</label>

        <select
            name="multiStatuszID"
            id="multiStatuszID"
            class="form-control"
            required>

            <?php foreach ($statuses as $status): ?>

                <option
                    value="<?php echo (int)$status->statuszID; ?>"
                    <?php
                    if (
                        $isEdit &&
                        (int)$status->statuszID === (int)$character->multiStatuszID
                    ) {
                        echo 'selected';
                    }
                    ?>>
                    <?php echo htmlspecialchars($status->statuszNev); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br>


        <hr>

        <h3 class="pb-3">Instagram profil</h3>

        <label for="instagramNev">Instagram név:</label>

        <input
            type="text"
            name="instagramNev"
            id="instagramNev"
            class="form-control"
            placeholder="@felhasznalonev"
            value="<?php
                    echo $instagramProfile !== null
                        ? htmlspecialchars($instagramProfile->instagramNev)
                        : '';
                    ?>">

        <br>


        <label for="profilKep">Instagram profilkép URL:</label>

        <input
            type="text"
            name="profilKep"
            id="profilKep"
            class="form-control"
            value="<?php
                    echo $instagramProfile !== null
                        ? htmlspecialchars($instagramProfile->profilKep)
                        : '';
                    ?>">

        <br>

        <label for="instagramBio">Bemutatkozás:</label>

        <textarea
            name="instagramBio"
            id="instagramBio"
            class="form-control"
            rows="4"><?php
                        echo $instagramProfile !== null
                            ? htmlspecialchars($instagramProfile->bio ?? '')
                            : '';
                        ?></textarea>

        <br>


        <label for="kovetok">Követők száma:</label>

        <input
            type="number"
            name="kovetok"
            id="kovetok"
            class="form-control"
            min="0"
            value="<?php
                    echo $instagramProfile !== null
                        ? (int)$instagramProfile->kovetok
                        : 0;
                    ?>">

        <br>


        <label for="kovetettek">Követések száma:</label>

        <input
            type="number"
            name="kovetettek"
            id="kovetettek"
            class="form-control"
            min="0"
            value="<?php
                    echo $instagramProfile !== null
                        ? (int)$instagramProfile->kovetettek
                        : 0;
                    ?>">

        <br>

        <label for="verified">Hitelesített profil:</label>

        <input
            type="checkbox"
            name="verified"
            id="verified"
            value="1"
            <?php
            if (
                $instagramProfile !== null &&
                (int)$instagramProfile->verified === 1
            ) {
                echo 'checked';
            }
            ?>>

        <br>

        <label for="summernote">Előtörténet:</label>

        <textarea
            name="multiET"
            id="summernote"><?php
                            echo $isEdit
                                ? htmlspecialchars($character->multiET)
                                : '';
                            ?></textarea>

        <br>



        <?php if ($isEdit): ?>

            <input
                type="hidden"
                name="characterID"
                value="<?php echo (int)$character->multiID; ?>">

            <input
                type="submit"
                value="Mentés"
                class="btn btn-secondary">

        <?php else: ?>

            <input
                type="submit"
                value="Karakter létrehozása"
                class="btn btn-secondary">

        <?php endif; ?>

        </form>