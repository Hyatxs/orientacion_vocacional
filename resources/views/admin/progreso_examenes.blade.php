@extends('admin.layout')

@section('title', 'Progreso de Examenes: ' . $prueba->titulo)

@section('content')
<div class="container">
    <h1>Progreso de: {{ $prueba->titulo }}</h1>
    <a href="{{ route('admin.evaluaciones') }}" class="btn-back">← Volver a todas las pruebas</a>
    <div id="progreso-container"></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
async function cargarProgreso() {
    try {
        const response = await fetch("{{ route('admin.progresoDatos', $prueba->id_prueba) }}");
        const data = await response.json();

        const container = document.getElementById('progreso-container');
        container.innerHTML = '';

        if (data.length === 0) {
            container.innerHTML = '<p>No hay datos de progreso para esta prueba.</p>';
            return;
        }

        data.forEach(item => {
            const div = document.createElement('div');
            div.classList.add('card');
            div.innerHTML = `
                <h3>${item.unidad_academica}</h3>
                <p>Total estudiantes: ${item.total_esperado}</p>
                <p>Contestaron: ${item.contestados} (${Math.round((item.contestados/item.total_esperado)*100)}%)</p>
                <div class="chart-container">
                    <canvas id="chart-${item.id_prueba}-${item.unidad_academica.replace(/\s+/g, '-')}"></canvas>
                </div>
            `;
            container.appendChild(div);

            const ctx = document.getElementById(`chart-${item.id_prueba}-${item.unidad_academica.replace(/\s+/g, '-')}`).getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Contestados', 'Pendientes'],
                    datasets: [{
                        data: [item.contestados, item.total_esperado - item.contestados],
                        backgroundColor: ['#36A2EB', '#FF6384'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });
        });
    } catch (error) {
        console.error("Error al cargar los datos:", error);
        document.getElementById('progreso-container').innerHTML = `
            <div class="error">
                Error al cargar los datos. Por favor, intente nuevamente.
            </div>
        `;
    }
}
window.onload = cargarProgreso;
</script>

<style>
.container {
    max-width: 900px;
    margin: auto;
    padding: 20px;
}
.btn-back {
    display: inline-block;
    margin-bottom: 20px;
    color: #3498db;
    text-decoration: none;
}
.btn-back:hover {
    text-decoration: underline;
}
.card {
    background-color: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.card h3 {
    margin-top: 0;
    color: #2c3e50;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}
.chart-container {
    position: relative;
    height: 250px;
    margin-top: 20px;
}
.error {
    color: #e74c3c;
    padding: 15px;
    background: #fde8e8;
    border-radius: 5px;
}
</style>
@endsection
