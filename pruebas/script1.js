// script.js
document.addEventListener("DOMContentLoaded", async () => {
    const archivosJson = ["archivo1.json", "archivo2.json"]; // Lista de nombres de archivos .json

    const contenedor = document.getElementById("contenedor");

    for (const archivo of archivosJson) {
        try {
            const response = await fetch(archivo);
            const data = await response.json();

            const div = document.createElement("div");
            div.classList.add("archivo-div");

            // Mostrar los objetos contenidos en el archivo
            data.forEach(objeto => {
                const p = document.createElement("p");
                p.textContent = JSON.stringify(objeto);
                div.appendChild(p);
            });

            contenedor.appendChild(div);
        } catch (error) {
            console.error(`Error al cargar ${archivo}:`, error);
        }
    }
});
