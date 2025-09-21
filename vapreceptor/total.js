
document.addEventListener('DOMContentLoaded', function () {
    window.updateTotalGeneral = function () {
        const totalSeccionTabla1 = parseFloat(document.querySelector('.tabla1 #total-seccion')?.textContent);
        const totalSeccionTabla2 = parseFloat(document.querySelector('.tabla2 #total-seccion')?.textContent);
        const totalGeneralCell = document.querySelector('.total-general td:nth-child(2)');

        if (!isNaN(totalSeccionTabla1) && !isNaN(totalSeccionTabla2)) {
            const totalGeneral = totalSeccionTabla1 + totalSeccionTabla2;
            totalGeneralCell.textContent = totalGeneral.toFixed(2);
        } else {
            totalGeneralCell.textContent = '';
            alert("No se puede calcular el total: hay secciones incompletas.");
        }
    };

    updateTotalGeneral(); // Inicial al cargar
});
