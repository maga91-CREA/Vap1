document.addEventListener('DOMContentLoaded', function() {
    (function() {
        const switches = document.querySelectorAll('.tabla2 .aplica-switch');
        const cantidad1Inputs = document.querySelectorAll('.tabla2 .cantidad1-input');
        const cantidad2Inputs = document.querySelectorAll('.tabla2 .cantidad2-input');
        const cantidad3Inputs = document.querySelectorAll('.tabla2 .cantidad3-input');

        switches.forEach(switchElem => {
            switchElem.addEventListener('change', function() {
                const row = switchElem.closest('tr');
                const cantidad1Input = row.querySelector('.cantidad1-input');
                const cantidad2Input = row.querySelector('.cantidad2-input');
                const cantidad3Input = row.querySelector('.cantidad3-input');
                if (cantidad1Input) cantidad1Input.disabled = !switchElem.checked;
                if (cantidad2Input) cantidad2Input.disabled = !switchElem.checked;
                if (cantidad3Input) cantidad3Input.disabled = !switchElem.checked;
                if (!switchElem.checked) {
                    if (cantidad1Input) cantidad1Input.value = '';
                    if (cantidad2Input) cantidad2Input.value = '';
                    if (cantidad3Input) cantidad3Input.value = '';
                    updateTotalItem(row);
                }
                updateTotalSeccion();
            });
        });

        cantidad1Inputs.forEach(inputElem => {
            inputElem.addEventListener('input', function() {
                if (parseFloat(inputElem.value) <= 0) {
                    alert('Solo se permiten valores positivos mayores a cero.');
                    inputElem.value = '';
                    return;
                }
                const row = inputElem.closest('tr');
                updateTotalItem(row);
                updateTotalSeccion();
            });
        });

        cantidad2Inputs.forEach(inputElem => {
            inputElem.addEventListener('input', function() {
                if (parseFloat(inputElem.value) <= 0) {
                    alert('Solo se permiten valores positivos mayores a cero.');
                    inputElem.value = '';
                    return;
                }
                const row = inputElem.closest('tr');
                updateTotalItem(row);
                updateTotalSeccion();
            });
        });

        cantidad3Inputs.forEach(inputElem => {
            inputElem.addEventListener('input', function() {
                if (parseFloat(inputElem.value) <= 0) {
                    alert('Solo se permiten valores positivos mayores a cero.');
                    inputElem.value = '';
                    return;
                }
                const row = inputElem.closest('tr');
                updateTotalItem(row);
                updateTotalSeccion();
            });
        });

        function extractNumericValue(text) {
            const match = text.match(/[\d.]+/);
            return match ? parseFloat(match[0]) : NaN;
        }

        function updateTotalItem(row) {
            const puntos1Text = row.querySelector('.puntos1') ? row.querySelector('.puntos1').textContent : '0';
            const puntos2Text = row.querySelector('.puntos2') ? row.querySelector('.puntos2').textContent : '0';
            const puntos3Text = row.querySelector('.puntos3') ? row.querySelector('.puntos3').textContent : '0';
            const puntos1 = extractNumericValue(puntos1Text);
            const puntos2 = extractNumericValue(puntos2Text);
            const puntos3 = extractNumericValue(puntos3Text);
            const cantidad1 = parseFloat(row.querySelector('.cantidad1-input') ? row.querySelector('.cantidad1-input').value : 0);
            const cantidad2 = parseFloat(row.querySelector('.cantidad2-input') ? row.querySelector('.cantidad2-input').value : 0);
            const cantidad3 = parseFloat(row.querySelector('.cantidad3-input') ? row.querySelector('.cantidad3-input').value : 0);
            const totalItemCell = row.querySelector('.total-item');

            let total = 0;
            if (!isNaN(cantidad1) && cantidad1 > 0 && row.querySelector('.aplica-switch').checked) {
                total += puntos1 * cantidad1;
            }
            if (!isNaN(cantidad2) && cantidad2 > 0 && row.querySelector('.aplica-switch').checked) {
                total += puntos2 * cantidad2;
            }
            if (!isNaN(cantidad3) && cantidad3 > 0 && row.querySelector('.aplica-switch').checked) {
                total += puntos3 * cantidad3;
            }

            totalItemCell.textContent = total.toFixed(2);
        }

        function updateTotalSeccion() {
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
    })();
});
