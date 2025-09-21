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
            });
            tabla2_updateTotalItem(row);
            tabla2_updateTotalSeccion();
        });
    });

    cantidadInputs.forEach(inputElem => {
        inputElem.addEventListener('input', function() {
            if (parseFloat(inputElem.value) <= 0) {
                alert('Solo se permiten valores positivos mayores a cero.');
                inputElem.value = '';
                return;
            }
            const row = inputElem.closest('tr');
            tabla2_updateTotalItem(row);
            tabla2_updateTotalSeccion();
        });
    });

    function tabla2_updateTotalItem(row) {
        const switchElem = row.querySelector('.aplica-switch');
        if (switchElem.checked) {
            const puntosCells = row.querySelectorAll('.puntos1, .puntos2, .puntos3');
            const cantidadInputs = row.querySelectorAll('.cantidad1-input, .cantidad2-input, .cantidad3-input');
            let totalItem = 0;

            puntosCells.forEach((puntosCell, index) => {
                const puntos = parseFloat(puntosCell.getAttribute('data-puntos'));
                const cantidad = parseFloat(cantidadInputs[index].value);

                if (!isNaN(cantidad) && cantidad > 0) {
                    totalItem += puntos * cantidad;
                }
            });

            const totalItemCell = row.querySelector('.total-item');
            totalItemCell.textContent = totalItem.toFixed(2);
        } else {
            const totalItemCell = row.querySelector('.total-item');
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
    }

    document.querySelectorAll('.tabla2 .total-item').forEach(cell => {
        cell.textContent = '0.00';
    });

    document.querySelector('.tabla2 #total-seccion').textContent = '0.00';
  })();
});
