// Abrir modal
function openAgendaModal(id) {
    const modal = document.getElementById('agendaModal');
    const peticionInput = document.getElementById('modal_peticion_id');
    const fechaInput = document.getElementById('fecha_agenda_modal');
    const mensajeHora = document.getElementById('mensajeHora');

    peticionInput.value = id;
    fechaInput.value = new Date().toISOString().split('T')[0]; // fecha hoy
    mensajeHora.innerText = '';
    modal.style.display = 'block';
}

// Cerrar modal
function closeAgendaModal() {
    const modal = document.getElementById('agendaModal');
    modal.style.display = 'none';
}

// Enviar formulario para asignar/citar
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('agendaForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const peticionId = document.getElementById('modal_peticion_id').value;
            const fecha = document.getElementById('fecha_agenda_modal').value;
            const token = document.querySelector('input[name="_token"]').value;

            fetch(`/peticiones/${peticionId}/asignar-agenda`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({fecha_agenda: fecha})
            })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Petición agendada correctamente a las ' + data.hora_asignada);
                            location.reload();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Error al asignar la petición.');
                    });
        });
    }
});
