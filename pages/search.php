<?php

$searchTerm = $searchTerm ?? '';
$results = $results ?? [];

?>

<h1 class="text-center">
    Keresés
</h1>


<form action="/search" method="get">

    <div class="row p-2">

        <label
            for="search"
            class="ml-3 col-2">

            Keresett kifejezés:

        </label>

        <input
            class="form-control col"
            type="text"
            name="q"
            id="search"
            value="<?php echo htmlspecialchars($searchTerm); ?>"
            required>

    </div>


    <input
        type="submit"
        value="Keresés"
        class="btn btn-secondary m-4">

</form>


<?php if ($searchTerm !== ''): ?>

    <h3>
        Keresési eredmények:
        <?php echo htmlspecialchars($searchTerm); ?>
    </h3>


    <?php if (empty($results)): ?>

        <p>
            Nincs találat.
        </p>

    <?php else: ?>

        <table class="table">

            <tr>

                <th>
                    Név
                </th>

                <th>
                    Leírás
                </th>

                <th>
                    Link
                </th>

            </tr>


            <?php foreach ($results as $result): ?>

                <tr>

                    <?php if ($result->resultType === 'species'): ?>

                        <td>
                            <?php echo htmlspecialchars($result->fajNév); ?>
                        </td>

                        <td>
                            <?php echo $result->fajLeiras; ?>
                        </td>

                        <td>
                            <a
                                href="/creature"
                                class="text-darks">

                                Ugrás

                            </a>
                        </td>


                    <?php elseif ($result->resultType === 'character'): ?>

                        <td>
                            <?php echo htmlspecialchars($result->multiNev); ?>
                        </td>

                        <td>
                            <?php echo $result->multiET; ?>
                        </td>

                        <td>
                            <a
                                href="/character/<?php echo (int)$result->multiID; ?>"
                                class="text-darks">

                                Ugrás

                            </a>
                        </td>


                    <?php elseif ($result->resultType === 'location'): ?>

                        <td>
                            <?php echo htmlspecialchars($result->locationName); ?>
                        </td>

                        <td>
                            <?php echo $result->locationDesc; ?>
                        </td>

                        <td>
                            <a
                                href="/location"
                                class="text-darks">

                                Ugrás

                            </a>
                        </td>


                    <?php elseif ($result->resultType === 'tool'): ?>

                        <td>
                            <?php echo htmlspecialchars($result->toolName); ?>
                        </td>

                        <td>
                            <?php echo $result->toolDesc; ?>
                        </td>

                        <td>
                            <a
                                href="/tool"
                                class="text-darks">

                                Ugrás

                            </a>
                        </td>

                    <?php endif; ?>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php endif; ?>

<?php endif; ?>