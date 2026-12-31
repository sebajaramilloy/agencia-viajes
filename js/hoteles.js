const formHoteles = document.querySelector('#form-hoteles');
const resultadoHoteles = document.querySelector('#resultado-hoteles');

formHoteles.addEventListener('submit', async (evento) => {
  evento.preventDefault();
  resultadoHoteles.textContent = 'Buscando...';

  try {
    const parametros = new URLSearchParams(new FormData(formHoteles));
    const respuesta = await fetch(`api/hoteles.php?${parametros}`);
    const datos = await respuesta.json();
    if (!respuesta.ok) throw new Error(datos.error);
    mostrarHoteles(datos.hoteles);
  } catch (error) {
    resultadoHoteles.innerHTML = '<p class="error"></p>';
    resultadoHoteles.firstChild.textContent = error.message;
  }
});

function mostrarHoteles(hoteles) {
  resultadoHoteles.textContent = hoteles.length ? '' : 'No hay hoteles disponibles.';
  hoteles.forEach((hotel) => {
    const fila = document.createElement('div');
    fila.className = 'resultado';
    fila.textContent = `${hotel.nombre} | ${hotel.ciudad} | ${hotel.noches} noche(s) | `
      + `Total: $${hotel.total.toLocaleString('es-CL')}`;
    resultadoHoteles.append(fila);
  });
}
