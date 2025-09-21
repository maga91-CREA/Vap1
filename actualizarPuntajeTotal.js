function actualizarPuntajeTotal() {
  // Obtener los totales parciales de cada sección
  const totalSeccion1Elem = document.getElementById('total-seccion'); // de calculo.js
  const totalSeccion2Elem = document.querySelector('.tabla2 #total-seccion'); // de calculo2.js

  const total1 = totalSeccion1Elem ? parseFloat(totalSeccion1Elem.textContent) : 0;
  const total2 = totalSeccion2Elem ? parseFloat(totalSeccion2Elem.textContent) : 0;

  const totalGlobal = ( (isNaN(total1) ? 0 : total1) + (isNaN(total2) ? 0 : total2) );

  const puntajeTotalElem = document.getElementById('puntajeTotalValor');
  if (puntajeTotalElem) {
    puntajeTotalElem.textContent = totalGlobal.toFixed(2);
  }
}