// script.js

const btnpasarlist = document.getElementById('btn-pasar-lista');
const modal = document.getElementById('modal');
const btnPresente = document.getElementById('btn-presente');
const btnAusente = document.getElementById('btn-ausente');

let filaActual = 0;
let asistenciasPresentes = 0;
let asistenciasAusentes = 0;

const datosFila = obtenerDatosFila(filaActual);

btnpasarlist.addEventListener('click', () => {
// Obtener los datos de la primera fila (puedes adaptar esto según tu estructura de datos)


// Mostrar los datos en el modal
// ...


// Evento al hacer clic en "Presente"
btnPresente.addEventListener('click', () => {
    asistenciasPresentes++;
    filaActual++;
    const nuevosDatosFila = obtenerDatosFila(filaActual);
    // Actualizar el modal con los nuevos datos
    // ...
});

// Evento al hacer clic en "Ausente"
btnAusente.addEventListener('click', () => {
    asistenciasAusentes++;
    filaActual++;
    const nuevosDatosFila = obtenerDatosFila(filaActual);
    // Actualizar el modal con los nuevos datos
    // ...
});

// Función para obtener los datos de una fila (adaptar según tu estructura)
function obtenerDatosFila(ID) {
    // ...
    // Retorna los datos de la fila correspondiente
} 
});
