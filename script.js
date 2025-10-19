// Script pour afficher un message de confirmation après l'envoi du formulaire d'avis
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            alert('Merci pour votre avis !');
            form.reset();  // Réinitialiser le formulaire après envoi
        });
    }
});
