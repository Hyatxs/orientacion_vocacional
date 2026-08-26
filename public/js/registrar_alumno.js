document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('alumno-container');
    const addButton = document.getElementById('addAlumno');
    let counter = 1;

    // Función para crear nuevo grupo de alumno
    function createAlumnoGroup() {
        const group = document.createElement('div');
        group.className = 'alumno-group card mb-3';
        group.innerHTML = `
            <div class="card-body">
                <button type="button" class="btn btn-sm btn-danger remove-btn float-end">
                    <i class="fas fa-times"></i>
                </button>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="matricula[]"
                                   id="matricula-${counter}" placeholder="Matrícula" required
                                   maxlength="9" pattern="\\d{9}" title="9 dígitos">
                            <label for="matricula-${counter}">Matrícula</label>
                            <div class="invalid-feedback">Debe tener 9 dígitos</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="email" class="form-control" name="correo[]"
                                   id="correo-${counter}" placeholder="Correo" required>
                            <label for="correo-${counter}">Correo Electrónico</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="nombre[]"
                                   id="nombre-${counter}" placeholder="Nombre" required>
                            <label for="nombre-${counter}">Nombre Completo</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="bloque[]"
                                   id="bloque-${counter}" placeholder="Bloque" required>
                            <label for="bloque-${counter}">Bloque</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <select class="form-select" name="unidad_academica[]"
                                    id="unidad_academica-${counter}" required>
                                <option value="">Seleccione...</option>
                                @foreach($unidadesAcademicas as $unidad)
                                    <option value="{{ $unidad }}">{{ $unidad }}</option>
                                @endforeach
                            </select>
                            <label for="unidad_academica-${counter}">Unidad Académica</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="seccion[]"
                                   id="seccion-${counter}" placeholder="Sección" required>
                            <label for="seccion-${counter}">Sección</label>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Agregar evento al botón de eliminar
        group.querySelector('.remove-btn').addEventListener('click', function() {
            if (container.children.length > 1) {
                group.remove();
            }
        });

        counter++;
        return group;
    }

    // Agregar nuevo grupo de alumno
    addButton.addEventListener('click', function() {
        container.appendChild(createAlumnoGroup());
    });

    // Validación en tiempo real para matrícula
    container.addEventListener('input', function(e) {
        if (e.target.name === 'matricula[]') {
            const input = e.target;
            if (input.value.length > 9) {
                input.value = input.value.slice(0, 9);
            }

            // Validar solo números
            if (!/^\d*$/.test(input.value)) {
                input.value = input.value.replace(/\D/g, '');
            }
        }
    });

    // Validación del formulario antes de enviar
    document.getElementById('alumnoForm').addEventListener('submit', function(e) {
        let isValid = true;

        // Validar cada matrícula
        document.querySelectorAll('input[name="matricula[]"]').forEach(input => {
            if (!/^\d{9}$/.test(input.value)) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Por favor verifica que todas las matrículas tengan exactamente 9 dígitos.');
        }
    });
});
