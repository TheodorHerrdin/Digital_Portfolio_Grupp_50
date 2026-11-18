
// Hitta platsen där datumet ska visas
const dateElement = document.getElementById("current-date");

// Hämta dagens datum
const today = new Date();

// Formatera datumet på svenska
const formattedDate = today.toLocaleDateString("sv-SE", {
    year: "numeric",
    month: "long",
    day: "numeric"
});

// Visa datumet på hemsidan
if (dateElement) {
    dateElement.textContent = formattedDate;
}
