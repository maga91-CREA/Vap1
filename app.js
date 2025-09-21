const menu = document.getElementById('menu');//variable para obener nuestro menu
const indicador = document.getElementById('indicador');
const secciones = document.querySelectorAll('.seccion');//Para obtener los elementos de la Sección

let tamañoIndicador = menu.querySelector('a').offsetWidth;//Para acceder al menu y busca los enlaces
indicador.style.width = tamañoIndicador + 'px';//

let indexSeccionActiva; //para obtener el indicador de la secció activa

// Observador se encarga de vigilar cuando entra un elemento de alguna sección
//El observador detecta y cambia la barra deslizante
const observer = new IntersectionObserver((entradas, observer) => {
	entradas.forEach(entrada => {
		if(entrada.isIntersecting){
			// Obtenemos cual es la seccion que esta entrando en pantalla.
			// console.log(`La entrada ${entrada.target.id} esta intersectando`);

			// Creamos un arreglo con las secciones y luego obtenemos el index del la seccion que esta en pantalla.
			indexSeccionActiva = [...secciones].indexOf(entrada.target);//indexof obtiene el index del element en pantalla
			indicador.style.transform = `translateX(${tamañoIndicador * indexSeccionActiva}px)`;
		}
	});
}, {
	rootMargin: '-80px 0px 0px 0px',
	threshold: 0.2
});

// Agregamos un observador para el hero.
observer.observe(document.getElementById('hero'));

// Asignamos un observador a cada una de las secciones
secciones.forEach(seccion => observer.observe(seccion));

// Evento para cuando la pantalla cambie de tamaño.
const onResize = () => {
	// Calculamos el nuevo tamaño que deberia tener el indicador.
	tamañoIndicador = menu.querySelector('a').offsetWidth;

	// Cambiamos el tamaño del indicador.
	indicador.style.width = `${tamañoIndicador}px`;

	// Volvemos a posicionar el indicador.
	indicador.style.transform = `translateX(${tamañoIndicador * indexSeccionActiva}px)`;
}

window.addEventListener('resize', onResize);
// Tarea 3: "No aplicable" con justificación obligatoria
document.querySelectorAll('.toggle-no-aplica').forEach(toggle => {
    toggle.addEventListener('change', function () {
        const id = this.id.split('-')[1];
        const cantidadInput = document.getElementById(`cantidad-${id}`);
        const justificacionInput = document.getElementById(`justificacion-${id}`);

        if (this.checked) {
            cantidadInput.disabled = true;
            cantidadInput.value = '';
            justificacionInput.classList.remove('d-none');
            justificacionInput.required = true;
        } else {
            cantidadInput.disabled = false;
            justificacionInput.classList.add('d-none');
            justificacionInput.required = false;
            justificacionInput.value = '';
        }
    });
});
