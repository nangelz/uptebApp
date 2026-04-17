// document.addEventListener("DOMContentLoaded", cargarDatos);

// async function cargarDatos() {
//     try {
//         const response = await fetch("data.json"); // Cambia "datos.json" al nombre de tu archivo JSON
//         const data = await response.json();

//         const contenedor = document.getElementById("contenedor");

//         data.personas.forEach(persona => {
//             const div = document.createElement("div");
//             div.classList.add("persona");
//             div.innerHTML = `<strong>${persona.nombre}</strong> (${persona.edad} años) - ${persona.profesion}`;
//             div.addEventListener("click", () => {
//                 alert(`Has presionado a ${persona.nombre}`);
//             });
//             contenedor.appendChild(div);
//         });
//     } catch (error) {
//         console.error("Error al cargar los datos:", error);
//     }
// }


