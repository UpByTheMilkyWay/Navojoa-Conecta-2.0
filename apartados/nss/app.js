// Contador anónimo local: cuenta aperturas en este navegador/dispositivo.
const countKey = "tuNssSeguro_visitas";
let visits = Number(localStorage.getItem(countKey) || 0) + 1;
localStorage.setItem(countKey, String(visits));
document.getElementById("visit-count").textContent = visits;

// Ventana de información sobre privacidad.
const privacyDialog = document.getElementById("privacy");
document.querySelector('[data-modal="privacy"]').addEventListener("click", () => privacyDialog.showModal());
document.querySelector(".close").addEventListener("click", () => privacyDialog.close());
privacyDialog.addEventListener("click", (event) => {
  if (event.target === privacyDialog) privacyDialog.close();
});
