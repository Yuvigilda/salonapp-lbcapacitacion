
//estoos son parametros globales
let paso = 1;//declarado como led porque sera variado
const pasoInicial = 1;

const pasoFinal = 3;

const cita = {
    id: '',
    nombre: '',
    fecha: '',
    hora: '',
    servicios: []
}

document.addEventListener('DOMContentLoaded', function () {
    iniciarAPP();
})

function iniciarAPP() {
    mostrarSeccion();
    consultarAPI();
    tabs();
    botonesPaginador();
    paginaSiguiente();
    paginaAnterior();
    idCliente();
    nombreCliente();
    seleccionarFecha();
    seleccionarHora();
    mostrarResumen();

}



//metodo mostrar servicios con el objeto llamado servicio
function mostrarServicios(servicios) {
    servicios.forEach(servicio => {//servicio que pasamos por parametro
        const { id, nombre, precio } = servicio
        //contante se almacena la funcionalidad para crear un elmento
        const nombreServicio = document.createElement('P');

        nombreServicio.classList.add('nombre-servicio');

        nombreServicio.textContent = nombre;

        const precioServicio = document.createElement('P');
        precioServicio.classList.add('precio-servicio');

        precioServicio.textContent = `$${precio}`;

        const servicioDiv = document.createElement('DIV');

        servicioDiv.classList.add('servicio');

        servicioDiv.dataset.idServicio = id;//la propiedad dataset eslo que genera data-

        servicioDiv.onclick = function () {
            seleccionarServicio(servicio);
        }
        servicioDiv.appendChild(nombreServicio);
        servicioDiv.appendChild(precioServicio);

        document.querySelector('#servicios').appendChild(servicioDiv);
    })

}
//consumo de APIs
async function consultarAPI() {

    try {
        const url = '/api/servicios';
        const resultado = await fetch(url);//almacena en este resultado espera la respuesta,
        const servicios = await resultado.json();//asociando el archivo json o almacenado con el cormto json

        mostrarServicios(servicios)

    } catch (error) {
        console.log(error);
    }
}

function mostrarSeccion() {
    const seccionAnterior = document.querySelector('.mostrar');

    if (seccionAnterior) {
        seccionAnterior.classList.remove('mostrar');
    }
    const pasoSelector = `#paso-${paso}`;//almacenar el  id con el paso que se genero, paso esuna variable

    const seccion = document.querySelector(pasoSelector);

    seccion.classList.add('mostrar');

    const tabAnterior = document.querySelector('.actual');
    //seleccionar el tab anterior y removeer la clase
    if (tabAnterior) {
        tabAnterior.classList.remove('actual');
    }

    const tab = document.querySelector(`[data-paso="${paso}"]`);//colocando el el tab el data paso que esta actualmente,esto es selector de atributos

    tab.classList.add('actual');
}

function tabs() {
    const botones = document.querySelectorAll('.tabs button')

    botones.forEach(boton => {
        boton.addEventListener('click', function (e) {
            paso = parseInt(e.target.dataset.paso);

            mostrarSeccion();
            botonesPaginador();
        })
    })
}


function botonesPaginador(){
    const paginaSig = document.querySelector('#siguiente');
    const paginaAnt = document.querySelector('#anterior');

    if(paso === 1){
        paginaAnt.classList.add('ocultar');
        paginaSig.classList.remove('ocultar');

    }else if(paso ===3){
        paginaAnt.classList.remove('ocultar');
        paginaSig.classList.add('ocultar');
        mostrarResumen();
    }else{
        paginaAnt.classList.remove('ocultar');
        paginaSig.classList.remove('ocultar');
    }
    mostrarSeccion();
}

function paginaAnterior(){
    const paginaAnt = document.querySelector('#anterior');

    paginaAnt.addEventListener('click', function(){
        if(paso <= pasoInicial) return;
        paso--;
        botonesPaginador();
    })
}
function paginaSiguiente(){
    const paginaSig = document.querySelector('#siguiente');
    paginaSig.addEventListener('click', function(){
        if(paso >= pasoFinal) return;
        paso++;
        botonesPaginador();
    })
}

function seleccionarServicio(servicio) {
    const { id } = servicio;
    const { servicios } = cita;

    const divServicio = document.querySelector(`[data-id-servicio="${id}"]`);

    if (servicios.some(agregado => agregado.id === id)) { //.some hace verificar que el id ya  existe en la lista servicios
        cita.servicios = servicios.filter(agregado => agregado.id !== id);//filtar servicios para la cita
        divServicio.classList.remove('seleccionado');
    } else {
        cita.servicios = [...servicios, servicio];

        divServicio.classList.add('seleccionado');
    }
}
function seleccionarFecha() {
    const inputFecha = document.querySelector('#fecha');

    inputFecha.addEventListener('input', function (e) {//este objeto e es manipulado al generarse y es cosiderado un target
        const dia = new Date(e.target.value).getUTCDay();
        if ([6, 0].includes(dia)) {

            e.target.value = '';
            mostrarAlerta('Fines de semana no permitidos', 'error', '.formulario');
        } else {
            cita.fecha = e.target.value;
        }

    })
}
function seleccionarHora() {
    const inputHora = document.querySelector('#hora');
    inputHora.addEventListener('input', function (e) {
        const horaCita = e.target.value;


        const hora = horaCita.split(":")[0];
        if (hora < 10 || hora > 18) {
            e.target.value = '';

            mostrarAlerta('Hora no valida', 'error', '.formulario');
        } else {
            cita.hora = e.target.value;
            // console.log(cita);
            mostrarResumen();

        }
    })
}

function mostrarAlerta(mensaje, tipo, elemento, desaparece = true) {
    const aleertaPrevia = document.querySelector('.alerta');
    if (aleertaPrevia) {
        aleertaPrevia.remove();
    }

    const alerta = document.createElement('DIV');
    alerta.textContent = mensaje;
    alerta.classList.add('alerta');
    alerta.classList.add(tipo);
    const referencia = document.querySelector(elemento);
    referencia.appendChild(alerta);

    if (desaparece) {
        setTimeout(() => {
            alerta.remove();

        }, 4000);//tiempo en que desaparece la alerta
    }
}
function idCliente() {
    cita.id = document.querySelector('#id').value;
}
function nombreCliente() {
    cita.nombre = document.querySelector('#nombre').value;
}

function mostrarResumen() {
    const resumen = document.querySelector('.contenido-resumen');

    //limpiar el contenido del resumen

    while (resumen.firstChild) {
        resumen.removeChild(resumen.firstChild);
    }


    // console.log(cita);

    if (Object.values(cita).includes('') || cita.servicios.length === 0) {
        mostrarAlerta('Faltan datos de servicio, fecha u hora', 'error', '.contenido-resumen', false);
        return;//detiene la ejecucion del codigo
    }

    const { nombre, fecha, hora, servicios } = cita;

    const headingServicios = document.createElement('H3');
    headingServicios.textContent = 'Resumen de servicios';

    resumen.appendChild(headingServicios);

    //iterar y mostrar los servicios

    servicios.forEach(servicio => {
        const { id, precio, nombre } = servicio;//es es un destructuring

        const contenedorServicio = document.createElement('DIV');

        contenedorServicio.classList.add('contenedor-servicio');

        const textoServicio = document.createElement('P');
        textoServicio.textContent = nombre;

        const precioServicio = document.createElement('P');
        precioServicio.innerHTML = `<span>Precio:</span> $${precio}`;

        contenedorServicio.appendChild(textoServicio);
        contenedorServicio.appendChild(precioServicio);

        resumen.appendChild(contenedorServicio);

    });


    const headingCita = document.createElement('H3');
    headingCita.textContent = 'Resumen de la cita';
    resumen.appendChild(headingCita);

    const nombreCliente = document.createElement('P');

    nombreCliente.innerHTML = `<span>Nombre: </span>${nombre}`;

    //fomatear la fecha
    const fechaObj = new Date(fecha);

    const mes = fechaObj.getMonth();
    const dia = fechaObj.getDate() + 2;
    const year = fechaObj.getFullYear();

    const FechaUTC = new Date(Date.UTC(year, mes, dia));

    const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };

    const fechaFormateada = FechaUTC.toLocaleDateString('es-MX', opciones);

    const fechaCita = document.createElement('P');

    fechaCita.innerHTML = `<span> Fecha: </span>${fechaFormateada}`;

    const horaCita = document.createElement('P');

    horaCita.innerHTML = `<span> Hora: </span>${hora} horas`;

    const total = servicios.reduce((suma, servicio) => suma + parseFloat(servicio.precio), 0);

     const totalPagar = document.createElement('P');

    totalPagar.innerHTML = `<span> Total a pagar: </span>$${total.toFixed(2)} `;

    const botonReservar = document.createElement('BUTTON');

    botonReservar.classList.add('boton');

    botonReservar.textContent = 'Reservar cita';

    botonReservar.onclick = reservarCita;

    resumen.appendChild(nombreCliente);
    resumen.appendChild(fechaCita);
    resumen.appendChild(horaCita);
    resumen.appendChild(totalPagar);
    resumen.appendChild(botonReservar);
  

}

async function reservarCita() {//porque puenden contener en espera del codigo poor eso el async
    const { nombre, fecha, hora, servicios, id } = cita;

    const datos = new FormData();//trabaja con los datos que se envian, simula el ssubmit de un formuario

    const idServicios = servicios.map(servicio => servicio.id);

    datos.append('fecha', fecha);
    datos.append('hora', hora);
    datos.append('usuarioId', id);
    datos.append('servicios', idServicios);

    // console.log([...datos]);

    try {
        const url = '/api/citas';

        const respuesta = await fetch(url, {//Fecht el reemplazo AJAX
            method: 'POST',
            body: datos
        });
        const resultado = await respuesta.json();//trae lo que hay en la API que sea de tipo json


        //console.log(resultado);

        if (resultado.resultado) {
            swal(
                {
                    title: "Cita creada",
                    text: "Tu cita fue creada correctamente",
                    icon: "success",
                    button: 'OK'
                }).then(() => {
                    window.location.reload();//para recargar toda la ventana
                })

        }
    } catch (error) {
        swal(
            {
                title: "Error",
                text: "Un error al guardar tu cita",
                icon: "error",
                button: 'OK'
            })
    }
    //console.log([...datos]);

}
