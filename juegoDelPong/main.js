const unJugador = document.getElementById("unJugadores");
const dosJugador = document.getElementById("dosJugadores");
const inputNombre2 = document.getElementById("nombre-j2");

function ocultarJugador2Formulario() {
  if (unJugador.checked) {
    inputNombre2.style.display = "none";
  } else {
    inputNombre2.style.display = "inline-block";
  }
}

unJugador.addEventListener("change", ocultarJugador2Formulario);
dosJugador.addEventListener("change", ocultarJugador2Formulario);

ocultarJugador2Formulario();
