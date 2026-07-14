document.addEventListener('DOMContentLoaded', function () {
    const selectCategorie = document.getElementById('categorie_id');
    const champAsset       = document.getElementById('asset');
    const champSn          = document.getElementById('sn');
    const labelAsset       = document.getElementById('label-asset');
    const labelSn          = document.getElementById('label-sn');

    if (!selectCategorie || !champAsset || !champSn) {
        return;
    }

    function majChampsSuivi() {
        const optionChoisie   = selectCategorie.options[selectCategorie.selectedIndex];
        const suiviObligatoire = optionChoisie ? optionChoisie.dataset.suivi === '1' : true;

        champAsset.required = suiviObligatoire;
        champSn.required    = suiviObligatoire;

        if (labelAsset) {
            labelAsset.textContent = suiviObligatoire
                ? 'Asset *'
                : 'Asset (optionnel)';
        }
        if (labelSn) {
            labelSn.textContent = suiviObligatoire
                ? 'SN *'
                : 'SN (optionnel)';
        }
    }

    selectCategorie.addEventListener('change', majChampsSuivi);
    majChampsSuivi();
});
