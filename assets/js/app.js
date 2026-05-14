/**
 * VoyageZen - Logique Applicative (Thème Nude)
 */

let allOffres = [];
let currentFilter = 'all';

const initApp = () => {
    const searchInput = document.getElementById('searchInput');
    const filterBtns = document.querySelectorAll('.filter-btn');

    // Chargement des offres
    fetch('api/get_offres.php')
        .then(res => res.json())
        .then(result => {
            if (result.status === 'success') {
                allOffres = result.data;
                renderOffres(allOffres);
            }
        });

    // Recherche dynamique
    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase();
        applyFilters(term);
    });

    // Filtres par type
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.type;
            applyFilters(searchInput.value.toLowerCase());
        });
    });
};

const applyFilters = (term) => {
    const filtered = allOffres.filter(offre => {
        const matchesTerm = offre.titre.toLowerCase().includes(term) || 
                           offre.description.toLowerCase().includes(term) ||
                           (offre.nom_hotel && offre.nom_hotel.toLowerCase().includes(term)) ||
                           (offre.compagnie && offre.compagnie.toLowerCase().includes(term));
        
        const matchesType = currentFilter === 'all' || offre.type === currentFilter;
        
        return matchesTerm && matchesType;
    });
    renderOffres(filtered);
};

const renderOffres = (offres) => {
    const container = document.getElementById('offresContainer');
    
    if (offres.length === 0) {
        container.innerHTML = '<div class="col-12 text-center py-5"><h3>Aucune destination ne correspond à votre recherche.</h3></div>';
        return;
    }

    container.innerHTML = offres.map(offre => {
        let specificInfo = '';
        if (offre.type === 'hotel') {
            specificInfo = `
                <div class="d-flex align-items-center mb-2 text-muted small">
                    <i class="bi bi-building me-2"></i> ${offre.nom_hotel}
                    <span class="ms-2 text-terracotta">${'★'.repeat(offre.nb_etoiles)}</span>
                </div>
                <div class="small text-muted mb-3"><i class="bi bi-door-open me-2"></i> ${offre.type_chambre}</div>
            `;
        } else {
            specificInfo = `
                <div class="d-flex align-items-center mb-2 text-muted small">
                    <i class="bi bi-airplane me-2"></i> ${offre.compagnie}
                </div>
                <div class="small text-muted mb-3"><i class="bi bi-geo-alt me-2"></i> ${offre.aeroport_depart} ➔ ${offre.aeroport_arrivee}</div>
            `;
        }

        return `
        <div class="col">
            <div class="card h-100">
                <div class="position-relative">
                    <span class="badge-type badge-${offre.type}">${offre.type}</span>
                    <img src="${offre.image}" class="card-img-top" alt="${offre.titre}">
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold mb-2">${offre.titre}</h5>
                    <p class="card-text text-muted small flex-grow-1">${offre.description}</p>
                    <hr class="opacity-10">
                    ${specificInfo}
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="h4 mb-0 text-terracotta fw-bold">${offre.prix_unitaire}€</span>
                        <button class="btn btn-primary btn-sm px-4" onclick="openBooking(${offre.id})">Réserver</button>
                    </div>
                </div>
            </div>
        </div>
    `}).join('');
};

let selectedOffreId = null;

const openBooking = (id) => {
    selectedOffreId = id;
    const offre = allOffres.find(o => o.id === id);
    const modal = new bootstrap.Modal(document.getElementById('reservationModal'));
    
    document.getElementById('modalContent').innerHTML = `
        <div class="text-center mb-4">
            <div class="bg-nude d-inline-block p-4 rounded-circle mb-3">
                <i class="bi bi-bag-check text-terracotta h1"></i>
            </div>
            <h4 class="fw-bold">Prêt pour le départ ?</h4>
        </div>
        <div class="bg-light p-3 rounded-3 mb-3">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Destination</span>
                <span class="fw-bold">${offre.titre}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Type</span>
                <span class="text-capitalize">${offre.type}</span>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center px-2">
            <span class="h5 mb-0">Total à régler</span>
            <span class="h4 mb-0 text-terracotta fw-bold">${offre.prix_unitaire}€</span>
        </div>
    `;
    
    modal.show();
};

document.getElementById('confirmBooking').addEventListener('click', () => {
    const btn = document.getElementById('confirmBooking');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    fetch('api/process_reservation.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ offre_id: selectedOffreId })
    })
    .then(res => res.json())
    .then(result => {
        if (result.status === 'success') {
            alert(`Félicitations ! Votre réservation est confirmée (Réf: ${result.transaction}).`);
            location.reload();
        } else {
            alert(result.message || "Une erreur est survenue.");
            btn.disabled = false;
            btn.innerText = 'Confirmer le paiement';
        }
    });
});

document.addEventListener('DOMContentLoaded', initApp);
