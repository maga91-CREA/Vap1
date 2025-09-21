document.addEventListener('DOMContentLoaded', function() {
  (function() {
    const switches = document.querySelectorAll('.tabla2 .aplica-switch');
    const cantidadInputs = document.querySelectorAll('.tabla2 .cantidad1-input, .tabla2 .cantidad2-input, .tabla2 .cantidad3-input');

    switches.forEach(switchElem => {
        switchElem.addEventListener('change', function() {
            const row = switchElem.closest('tr');
            const cantidadInputs = row.querySelectorAll('.cantidad1-input, .cantidad2-input, .cantidad3-input');
            cantidadInputs.forEach(cantidadInput => {
                cantidadInput.disabled = !switchElem.checked;
                if (!switchElem.checked) {
                    cantidadInput.value = '';
                }
            });
            tabla2_updateTotalItem(row);
            tabla2_updateTotalSeccion();
        });
    });

    cantidadInputs.forEach(inputElem => {
        inputElem.addEventListener('input', function() {
            const row = inputElem.closest('tr');
            tabla2_updateTotalItem(row);
            tabla2_updateTotalSeccion();
        });
    });

    function tabla2_updateTotalItem(row) {
        const switchElem = row.querySelector('.aplica-switch');
        const puntosCells = row.querySelectorAll('.puntos1, .puntos2, .puntos3');
        const cantidadInputs = row.querySelectorAll('.cantidad1-input, .cantidad2-input, .cantidad3-input');
        const totalItemCell = row.querySelector('.total-item');
        
        let totalItem = 0;

        cantidadInputs.forEach((cantidadInput, index) => {
            if (cantidadInput.value !== '') {
                const cantidad = parseFloat(cantidadInput.value);
                const puntos = parseFloat(puntosCells[index]?.getAttribute('data-puntos')) || 0;
                
                const aplica = switchElem?.checked;
                const noAplica = row.querySelector('.no-aplica-checkbox')?.checked;

                if (isNaN(cantidad) || cantidad < 0) {
                    alert("Ingrese una cantidad válida (no negativa)");
                    cantidadInput.value = '';
                    totalItemCell.textContent = '0.00';
                    return;
                }

                if (noAplica && cantidad > 0) {
                    alert("No puede ingresar valores si el ítem está marcado como 'No aplicable'");
                    cantidadInput.value = '';
                    totalItemCell.textContent = '0.00';
                    return;
                }

                if (!aplica && cantidad > 0) {
                    alert("Debe marcar 'Aplica' antes de ingresar un valor");
                    cantidadInput.value = '';
                    totalItemCell.textContent = '0.00';
                    return;
                }

                if (aplica && !isNaN(cantidad) && cantidad >= 0) {
                    totalItem += puntos * cantidad;
                }
            }
        });

        if (switchElem?.checked) {
            totalItemCell.textContent = totalItem.toFixed(2);
        } else {
            totalItemCell.textContent = '0.00';
        }
    }

    function tabla2_updateTotalSeccion() {
        let totalSeccion = 0;
        const totalItemCells = document.querySelectorAll('.tabla2 .total-item');

        totalItemCells.forEach(cell => {
            const value = parseFloat(cell.textContent);
            if (!isNaN(value)) {
                totalSeccion += value;
            }
        });

        document.querySelector('.tabla2 #total-seccion').textContent = totalSeccion.toFixed(2);
        
        if (typeof updateTotalGeneral === 'function') {
            updateTotalGeneral();
        }
    }

    document.querySelectorAll('.tabla2 .total-item').forEach(cell => {
        cell.textContent = '0.00';
    });

    document.querySelector('.tabla2 #total-seccion').textContent = '0.00';
  })();
});