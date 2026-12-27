<h1 class="pb-4">Új téma</h1>

<form action="/newPlot" method="post">

    <label for="plotName">Téma neve:</label>

    <input
        type="text"
        name="plotName"
        id="plotName"
        class="form-control"
        required>

    <br>


    <label for="plotImage">Téma képe:</label>

    <input
        type="text"
        name="plotImage"
        id="plotImage"
        class="form-control"
        required>

    <br>


    <input
        type="submit"
        value="Téma létrehozása"
        class="btn btn-secondary">

</form>