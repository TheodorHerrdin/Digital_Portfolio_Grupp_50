
// Hittar platsen i startsida där datumet ska visas
const dateElement = document.querySelector('[data-js-target="current-date"]');

// Hämtar dagens datum
const today = new Date();

// Bestämmer datumet på svenska
const formattedDate = today.toLocaleDateString("sv-SE", {
    year: "numeric",
    month: "long",
    day: "numeric"
});

// Visar datumet på hemsidan
if (dateElement) {
    dateElement.textContent = formattedDate;
}
