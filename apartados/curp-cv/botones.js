document.addEventListener("DOMContentLoaded", () => {

    const menu = document.getElementById("menuExtra");
    const boton = document.getElementById("menuExtraToggle");

    if (!menu || !boton) return;

    // Abrir y cerrar menú
    boton.addEventListener("click", () => {
        const abierto = menu.classList.toggle("abierto");

        boton.setAttribute("aria-expanded", abierto);
    });

    // Cerrar al hacer clic fuera
    document.addEventListener("click", (evento) => {
        if (!menu.contains(evento.target)) {
            menu.classList.remove("abierto");
            boton.setAttribute("aria-expanded", "false");
        }
    });

    // Cerrar con Escape
    document.addEventListener("keydown", (evento) => {
        if (evento.key === "Escape") {
            menu.classList.remove("abierto");
            boton.setAttribute("aria-expanded", "false");
        }
    });

});