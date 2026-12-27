<?php

$plot = $plot ?? null;
$stories = $stories ?? [];

?>

<?php if ($plot !== null): ?>

    <h1>
        <?php echo htmlspecialchars($plot->témaNév); ?>
    </h1>

    <a
        href="/story/new?plot=<?php echo (int)$plot->témaID; ?>"
        class="text-darks">

        <p>+ Új szál hozzáadása</p>

    </a>


    <?php if (empty($stories)): ?>

        <p>Még nincs egyetlen szál sem.</p>

    <?php else: ?>

        <table class="table text-center">

            <thead>
                <tr>
                    <th>Szál neve</th>
                    <th>Utolsó hozzászólás</th>
                    <th>Utolsó hozzászólás dátuma</th>
                    <th>Összes hozzászólás</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($stories as $story): ?>

                    <tr>

                        <td>
                            <a
                                href="/story/<?php echo (int)$story->szálID; ?>"
                                class="text-darks">

                                <?php echo htmlspecialchars($story->szálNév); ?>

                            </a>
                        </td>


                        <?php if ((int)$story->postCount > 0): ?>

                            <td>
                                <?php echo htmlspecialchars($story->lastCharacterName); ?>
                            </td>

                            <td>
                                <?php
                                $lastPostDate = new DateTime($story->lastPostDate);
                                echo $lastPostDate->format('Y.m.d.');
                                ?>
                            </td>

                            <td>
                                <?php echo (int)$story->postCount; ?>
                            </td>

                        <?php else: ?>

                            <td>Még nincs</td>
                            <td>Még nincs</td>
                            <td>0</td>

                        <?php endif; ?>


                        <td>
                            <a
                                href="/storyModify/<?php echo (int)$story->szálID; ?>"
                                class="text-darks">

                                Módosítás

                            </a>
                        </td>


                        <td>

                            <form
                                action="/storyDelete"
                                method="post"
                                onsubmit="return confirm('Biztos?')">

                                <input
                                    type="hidden"
                                    name="storyID"
                                    value="<?php echo (int)$story->szálID; ?>">

                                <input
                                    type="hidden"
                                    name="plotID"
                                    value="<?php echo (int)$plot->témaID; ?>">

                                <input
                                    type="submit"
                                    value="Törlés"
                                    class="btn btn-dark">

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

<?php endif; ?>