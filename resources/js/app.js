import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("navToggle");
    const menu = document.getElementById("navMenu");
    if (!toggle || !menu) return;

    const setExpanded = (expanded) => {
        toggle.setAttribute("aria-expanded", expanded ? "true" : "false");
        menu.classList.toggle("hidden", !expanded);
    };

    toggle.addEventListener("click", () => {
        const expanded = toggle.getAttribute("aria-expanded") === "true";
        setExpanded(!expanded);
    });

    window.addEventListener("resize", () => {
        if (window.matchMedia("(min-width: 640px)").matches) {
            setExpanded(true);
        } else {
            setExpanded(false);
        }
    });

    // Initialize based on screen size
    if (window.matchMedia("(min-width: 640px)").matches) {
        setExpanded(true);
    }
});
