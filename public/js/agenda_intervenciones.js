// agenda_intervenciones.js

function openIntervencionPanel(nhc, nombre, apellidos) {
    //Mostrar panel
    document.getElementById('panel-intervencion').style.display = 'block';

    //Rellenar título
    document.getElementById('panel-titulo').innerText =
            `Intervenciones de ${nhc} - ${nombre}, ${apellidos}`;
}

function closeIntervencionPanel() {
    document.getElementById('panel-intervencion').style.display = 'none';
}
