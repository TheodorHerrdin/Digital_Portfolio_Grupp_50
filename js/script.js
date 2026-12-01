//Samlar JavaScript-funktionerna på ett ställe
const actions = {

    //Funktion som visar dagens datum
    'show-date'() {

        //Hittar platsen där datumet ska visas
        const dateElement = document.querySelector('[data-js-target="current-date"]');

        //Hämtar dagens datum
        const today = new Date();

        //Bestämmer datumet på svenska
        const formattedDate = today.toLocaleDateString("sv-SE", {
            year: "numeric",
            month: "long",
            day: "numeric"
        });

        //Visar datumet på hemsidan
        if (dateElement) {
            dateElement.textContent = formattedDate;
        }
    }
};

//Lyssnar efter klick på sidan
document.addEventListener('click', (event) => {

    //Hittar elementet med en ACTION-krok
    const button = event.target.closest('[data-js-action]');

    //Avslutar om ingen ACTION-krok finns
    if (!button) return;

    //Hämtar namnet på åtgärden från HTML
    const actionName = button.dataset.jsAction;

    //Kontrollerar att funktionen finns i actions-objektet
    if (typeof actions[actionName] === 'function') {

        //Kör funktionen som motsvarar ACTION-kroken
        actions[actionName](button);
    }
});