// Ejemplo en calculo.js
function guardarDatos() {
  // tu lógica...
  showBootstrapAlert('success', 'Datos guardados correctamente');
}

function errorGuardar() {
  showBootstrapAlert('danger', 'Hubo un error al guardar');
}

document.addEventListener('DOMContentLoaded', function() {
    const switches = document.querySelectorAll('.aplica-switch');
    const cantidadInputs = document.querySelectorAll('.cantidad-input');

    switches.forEach(switchElem => {
        switchElem.addEventListener('change', function() {
            const row = switchElem.closest('tr');
            const cantidadInput = row.querySelector('.cantidad-input');
            cantidadInput.disabled = !switchElem.checked;
            if (!switchElem.checked) {
                cantidadInput.value = '';
                updateTotalItem(row);
            }
            updateTotalSeccion();
        });
    });

    cantidadInputs.forEach(inputElem => {
        inputElem.addEventListener('input', function() {
            const row = inputElem.closest('tr');
            updateTotalItem(row);
            updateTotalSeccion();
        });
    });

    function updateTotalItem(row) {
        const puntos = parseFloat(row.querySelector('.puntos').textContent);
        const cantidadInput = row.querySelector('.cantidad-input');
        const cantidad = parseFloat(cantidadInput.value);
        const totalItemCell = row.querySelector('.total-item');

        const aplica = row.querySelector('.aplica-switch')?.checked;
        const noAplica = row.querySelector('.no-aplica-checkbox')?.checked;

        if (isNaN(cantidad) || cantidad < 0) {
            alert("Ingrese una cantidad válida (no negativa)");
            cantidadInput.value = '';
            totalItemCell.textContent = '';
            return;
        }

        if (noAplica && cantidad > 0) {
            alert("No puede ingresar valores si el ítem está marcado como 'No aplicable'");
            cantidadInput.value = '';
            totalItemCell.textContent = '';
            return;
        }

        if (!aplica && cantidad > 0) {
            alert("Debe marcar 'Aplica' antes de ingresar un valor");
            cantidadInput.value = '';
            totalItemCell.textContent = '';
            return;
        }

        if (aplica && !isNaN(cantidad)) {
            totalItemCell.textContent = (puntos * cantidad).toFixed(2);
        } else {
            totalItemCell.textContent = '';
        }
    }

    function updateTotalSeccion() {
        let totalSeccion = 0;
        const totalItemCells = document.querySelectorAll('.total-item');
        totalItemCells.forEach(cell => {
            const value = parseFloat(cell.textContent);
            if (!isNaN(value)) {
                totalSeccion += value;
            }
        });

        const totalSeccionCell = document.querySelector('#total-seccion');
        if (totalSeccionCell) {
            totalSeccionCell.textContent = totalSeccion.toFixed(2);
        }

        if (typeof updateTotalGeneral === 'function') {
            updateTotalGeneral();
        }
    }
});
