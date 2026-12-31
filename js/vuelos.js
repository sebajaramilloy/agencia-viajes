const formVuelos = document.querySelector('#form-vuelos');
const resultadoVuelos = document.querySelector('#resultado-vuelos');

formVuelos.addEventListener('submit', async (evento) => {
  evento.preventDefault();
  resultadoVuelos.textContent = 'Buscando...';

  try {
    const parametros = new URLSearchParams(new FormData(formVuelos));
    const respuesta = await fetch(`api/vuelos.php?${parametros}`);
    const datos = await respuesta.json();
    if (!respuesta.ok) throw new Error(datos.error);
    mostrarVuelos(datos.vuelos);
  } catch (error) {
    resultadoVuelos.innerHTML = '<p class="error"></p>';
    resultadoVuelos.firstChild.textContent = error.message;
  }
});

function mostrarVuelos(vuelos) {
  resultadoVuelos.textContent = vuelos.length ? '' : 'No hay vuelos disponibles.';
  vuelos.forEach((vuelo) => {
    const fila = document.createElement('div');
    fila.className = 'resultado';
    fila.textContent = `${vuelo.codigo} | ${vuelo.origen} - ${vuelo.destino} | `
      + `${vuelo.salida} h | $${vuelo.precio.toLocaleString('es-CL')} por persona`;
    resultadoVuelos.append(fila);
  });
}
