@extends('admin.layout')

@section('title', 'Registrar Orientador y/o Tutor')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/registrar_orientador.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <div class="admin-form-container">
        <div class="form-card">
            <div class="form-header">
                <h1><i class="fas fa-user-tie"></i> Registrar Orientador o Tutor</h1>
                <p class="form-subtitle">Complete la información requerida para registrar nuevos orientadores o tutores</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="alert-content">
                        <h4>Error en el formulario</h4>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="role-toggle">
                <div class="toggle-container">
                    <input type="radio" id="tutor-option" name="role" value="tutor" class="toggle-input"
                        onclick="selectRole('tutor')">
                    <label for="tutor-option" class="toggle-label" id="btn-tutor">
                        <i class="fas fa-user-graduate"></i>
                        <span>Tutor</span>
                    </label>

                    <input type="radio" id="orientador-option" name="role" value="orientador" class="toggle-input"
                        onclick="selectRole('orientador')">
                    <label for="orientador-option" class="toggle-label" id="btn-orientador">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Orientador</span>
                    </label>

                    <div class="toggle-highlight"></div>
                </div>
            </div>

            <form action="{{ route('admin.guardarOrientador') }}" method="POST" id="registration-form"
                onsubmit="return validateForm()">
                @csrf
                <input type="hidden" name="rango" id="role" value="">

                <div id="multi-entry-container">
                    <div class="form-entry">
                        <div class="entry-header">
                            <span class="entry-counter">1</span>
                            <h3 class="entry-title">Registro Principal</h3>
                        </div>

                        <div class="form-grid">
                            <div class="input-group">
                                <label for="nombre_1">Nombre Completo</label>
                                <div class="input-container">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" id="nombre_1" name="nombre[]" class="form-input"
                                        placeholder="Ej: Juan Pérez García" maxlength="50" required>
                                </div>
                            </div>

                            <div class="input-group">
                                <label for="unidad_1">Unidad Académica</label>
                                <div class="input-container">
                                    <i class="fas fa-university input-icon"></i>
                                    <input type="text" id="unidad_1" name="unidad_academica[]" class="form-input"
                                        placeholder="Ej: Facultad de Ingeniería" maxlength="50" required>
                                </div>
                            </div>

                            <div class="input-group bloque-container" style="display: none;">
                                <label for="bloque_1">Bloque</label>
                                <div class="input-container">
                                    <i class="fas fa-layer-group input-icon"></i>
                                    <input type="text" id="bloque_1" name="bloque[]" maxlength="10" class="form-input"
                                        placeholder="Ej: Bloque A" maxlength="50">
                                </div>
                            </div>



                        </div>

                        <button type="button" class="btn-remove-entry" onclick="removeEntry(this)">
                            <i class="fas fa-trash-alt"></i> Eliminar Registro
                        </button>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-add-entry" onclick="addEntry()">
                        <i class="fas fa-plus-circle"></i> Agregar Otro Registro
                    </button>

                    <button type="submit" class="btn-submit-form">
                        <i class="fas fa-save"></i> Registrar Orientadores
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function selectRole(role) {
            const roleInput = document.getElementById('role');

            // Mapear los roles a sus valores correctos
            if (role === 'tutor') {
                roleInput.value = '4'; // Tutor -> 4
            } else if (role === 'orientador') {
                roleInput.value = '3'; // Orientador -> 3
            }

            const bloques = document.querySelectorAll('.bloque-container');

            if (role === 'tutor') {
                bloques.forEach(bloque => {
                    bloque.style.display = 'block';
                });
                document.getElementById('btn-tutor').classList.add('active');
                document.getElementById('btn-orientador').classList.remove('active');
            } else {
                bloques.forEach(bloque => {
                    bloque.style.display = 'none';
                });
                document.getElementById('btn-orientador').classList.add('active');
                document.getElementById('btn-tutor').classList.remove('active');
            }
        }


        function addEntry() {
            const container = document.getElementById('multi-entry-container');
            const entries = container.querySelectorAll('.form-entry');
            const newEntry = entries[0].cloneNode(true);
            const newIndex = entries.length + 1;

            // Actualizar IDs y limpiar valores
            newEntry.querySelectorAll('input').forEach(input => {
                const oldId = input.id;
                if (oldId) {
                    const newId = oldId.replace(/_(\d+)$/, `_${newIndex}`);
                    input.id = newId;
                    input.value = '';
                }
            });

            // Actualizar contador y título
            newEntry.querySelector('.entry-counter').textContent = newIndex;
            newEntry.querySelector('.entry-title').textContent = `Registro Adicional ${newIndex}`;

            // Añadir al contenedor
            container.appendChild(newEntry);

            // Animación
            newEntry.style.opacity = '0';
            setTimeout(() => {
                newEntry.style.transition = 'opacity 0.3s ease';
                newEntry.style.opacity = '1';
            }, 10);
        }

        function removeEntry(button) {
            const entry = button.closest('.form-entry');
            const totalEntries = document.querySelectorAll('.form-entry').length;

            if (totalEntries > 1) {
                entry.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                entry.style.opacity = '0';
                entry.style.transform = 'translateX(-20px)';

                setTimeout(() => {
                    entry.remove();
                    updateEntryCounters();
                    Swal.fire({
                        icon: 'success',
                        title: 'Eliminado',
                        text: 'El registro ha sido eliminado correctamente.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }, 300);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Acción no permitida',
                    text: 'Debe haber al menos un registro.',
                    confirmButtonColor: '#006494'
                });
            }
        }

        function updateEntryCounters() {
            const entries = document.querySelectorAll('.form-entry');
            entries.forEach((entry, index) => {
                const counter = entry.querySelector('.entry-counter');
                const title = entry.querySelector('.entry-title');

                counter.textContent = index + 1;

                if (index === 0) {
                    title.textContent = 'Registro Principal';
                } else {
                    title.textContent = `Registro Adicional ${index + 1}`;
                }
            });
        }

        function validateForm() {
            const role = document.getElementById('role').value;
            if (!role) {
                Swal.fire({
                    icon: 'error',
                    title: 'Selección requerida',
                    text: 'Por favor seleccione si está registrando un Tutor u Orientador.',
                    confirmButtonColor: '#006494'
                });
                return false;
            }
            return true;
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateEntryCounters();
        });
    </script>
@endsection
