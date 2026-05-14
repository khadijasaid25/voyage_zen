/**
 * Test de l'API VoyageZen
 * Utilisation de Fetch API, fonctions fléchées et méthodes fonctionnelles
 */

const fetchOffres = () => {
    console.log("Tentative de récupération des offres...");
    
    fetch('api/get_offres.php')
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erreur HTTP: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            if (result.status === 'success') {
                console.log("Offres récupérées avec succès :");
                
                // Utilisation de .map() pour afficher les titres dans la console
                result.data.map(offre => {
                    console.log(`- [${offre.id}] ${offre.titre} : ${offre.prix}€`);
                });
                
                // Stockage global pour tests ultérieurs
                window.offresData = result.data;
            } else {
                console.error("Erreur API :", result.message);
            }
        })
        .catch(error => {
            console.error("Erreur lors de l'appel Fetch :", error.message);
        });
};

// Exécution du test
// fetchOffres(); // À appeler manuellement ou via un index.html de test
