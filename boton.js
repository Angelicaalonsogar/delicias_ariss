const btnSwitch = document.querySelector("#switch");

// Función para aplicar el tema guardado
function applyTheme() {
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark");
        btnSwitch.classList.add("active");
    } else {
        document.body.classList.remove("dark");
        btnSwitch.classList.remove("active");
    }
}

// Cambia el tema y guarda la preferencia en localStorage
btnSwitch.addEventListener("click", () => {
    document.body.classList.toggle("dark");
    btnSwitch.classList.toggle("active");
    
    // Guarda la preferencia del tema en localStorage
    if (document.body.classList.contains("dark")) {
        localStorage.setItem("theme", "dark");
    } else {
        localStorage.setItem("theme", "light");
    }
});

// Aplica el tema guardado al cargar la página
applyTheme();
