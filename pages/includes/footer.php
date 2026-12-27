</div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('#summernote').summernote();
    });
</script>

<script>
    function horoszkop(nap, honap) {
        honap += 1; // JS-ben 0-11 a hónap indexe
        if ((honap === 12 && nap >= 22) || (honap === 1 && nap <= 19)) return "Bak";
        if ((honap === 1 && nap >= 20) || (honap === 2 && nap <= 18)) return "Vízöntő";
        if ((honap === 2 && nap >= 19) || (honap === 3 && nap <= 20)) return "Halak";
        if ((honap === 3 && nap >= 21) || (honap === 4 && nap <= 19)) return "Kos";
        if ((honap === 4 && nap >= 20) || (honap === 5 && nap <= 20)) return "Bika";
        if ((honap === 5 && nap >= 21) || (honap === 6 && nap <= 20)) return "Ikrek";
        if ((honap === 6 && nap >= 21) || (honap === 7 && nap <= 22)) return "Rák";
        if ((honap === 7 && nap >= 23) || (honap === 8 && nap <= 22)) return "Oroszlán";
        if ((honap === 8 && nap >= 23) || (honap === 9 && nap <= 22)) return "Szűz";
        if ((honap === 9 && nap >= 23) || (honap === 10 && nap <= 22)) return "Mérleg";
        if ((honap === 10 && nap >= 23) || (honap === 11 && nap <= 21)) return "Skorpió";
        if ((honap === 11 && nap >= 22) || (honap === 12 && nap <= 21)) return "Nyilas";
    }

    function frissitHoroszkop() {
        const inputDate = document.getElementById('szul').value;
        const valtott = document.getElementById('valtottastro').checked;
        const eredmenyInput = document.getElementById('astro');

        if (!inputDate) {
            eredmenyInput.value = '';
            return;
        }

        let datum = new Date(inputDate);

        if (valtott) {
            let ujHonap = datum.getMonth() + 6;
            let ujEv = datum.getFullYear();
            if (ujHonap > 11) {
                ujHonap -= 12;
                ujEv += 1;
            }
            datum.setMonth(ujHonap);
            datum.setFullYear(ujEv);
        }

        const horosz = horoszkop(datum.getDate(), datum.getMonth());
        eredmenyInput.value = horosz;
    }

    const szulInput = document.getElementById('szul');
    const valtottAstroInput = document.getElementById('valtottastro');

    if (szulInput && valtottAstroInput) {

        szulInput.addEventListener('change', frissitHoroszkop);
        valtottAstroInput.addEventListener('change', frissitHoroszkop);

    }
</script>

</body>

</html>