<div class="d-flex gap-2 mt-3">
    <select id="gazSelect" class="form-control">
        <option value="">Sélectionner un gaz...</option>
        <?php foreach ($gaz as $g): ?>
            <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="hidden" id="geo_location">
    <button class="btn btn-primary" id="btnSearch">Rechercher</button>
</div>

<div id="result" class="mt-3 row g-3">

<div class="alert alert-primary">Faite une recherche et trouve votre gaz

</div></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const geoInput = document.getElementById('geo_location');
    const btnSearch = document.getElementById('btnSearch');
    const resultDiv = document.getElementById('result');

    // Géolocalisation
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            geoInput.value = pos.coords.latitude + ',' + pos.coords.longitude;
        }, err => {
            console.warn('Erreur géolocalisation :', err);
            geoInput.value = '';
        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
    }

    btnSearch.addEventListener('click', () => {
        const allGazId = document.getElementById('gazSelect').value;
        const location = geoInput.value;

        if (!allGazId || !location) {
            resultDiv.innerHTML = `<div class="alert alert-warning">Veuillez sélectionner un gaz et activer la localisation.</div>`;
            return;
        }

        // Affichage du loader
        resultDiv.innerHTML = `
            <div class="d-flex justify-content-center my-3 w-100">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
            </div>
        `;

        fetch('/search_gaz', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'all_gaz_id=' + encodeURIComponent(allGazId) + '&location=' + encodeURIComponent(location)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const distributors = Array.isArray(data.distributor) ? data.distributor : [data.distributor];
                resultDiv.innerHTML = distributors.map(d => `
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">${d.name}</h5>
                                <p class="card-text mb-1"><b>Téléphone:</b> ${d.phone}</p>
                                <p class="card-text mb-1"><b>Quantité disponible:</b> ${d.quantity}</p>
                                <p class="card-text"><b>Distance:</b> ${d.distance.toFixed(2)} km</p>
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                resultDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        })
        .catch(err => {
            console.error(err);
            resultDiv.innerHTML = `<div class="alert alert-danger">Erreur lors de la recherche. Veuillez réessayer.</div>`;
        });
    });
});
</script>
