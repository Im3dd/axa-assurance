document.addEventListener('DOMContentLoaded', () => {
    // Fonctionnalité pour pré-remplir le champ type_vehicule du formulaire de devis
    const quoteForm = document.getElementById('quote-form'); // ID du formulaire de devis

    if (quoteForm) {
        const urlParams = new URLSearchParams(window.location.search);
        const vehicleType = urlParams.get('type'); // Récupère le paramètre 'type' de l'URL (ex: ?type=camion)

        const vehicleTypeSelect = quoteForm.querySelector('#type_vehicule'); // ID du sélecteur de véhicule dans le formulaire

        if (vehicleType && vehicleTypeSelect) {
            // Cherche l'option correspondante et la sélectionne
            for (let i = 0; i < vehicleTypeSelect.options.length; i++) {
                if (vehicleTypeSelect.options[i].value === vehicleType) {
                    vehicleTypeSelect.selectedIndex = i;
                    break;
                }
            }
        }

        // Exemple très basique de validation de formulaire côté client
        quoteForm.addEventListener('submit', (event) => {
            const nom = quoteForm.querySelector('#nom').value.trim();
            const email = quoteForm.querySelector('#email').value.trim();
            const message = quoteForm.querySelector('#message').value.trim();

            if (nom === "" || email === "" || message === "") {
                alert("Veuillez remplir tous les champs obligatoires.");
                event.preventDefault(); // Empêche l'envoi du formulaire si validation échoue
            } else if (!email.includes('@') || !email.includes('.')) {
                alert("Veuillez entrer une adresse email valide.");
                event.preventDefault();
            }
            // Ici, vous ajouteriez une logique d'envoi du formulaire (via Fetch API vers un script serveur)
            // ou une simple soumission vers un script PHP.
        });
    }

    // Ici vous ajouteriez d'autres scripts JS pour des animations,
    // l'intégration de chat en direct (via un script externe fourni par le service), etc.
});