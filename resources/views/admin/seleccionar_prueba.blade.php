@extends('admin.layout')

@section('title', 'Seleccionar Prueba')

@section('content')
<div class="container">
    <h1>Seleccionar Prueba para Ver Progreso</h1>
    <div class="pruebas-list">
        @foreach($pruebas as $prueba)
            <div class="prueba-card">
                <h3>{{ $prueba->titulo }}</h3>
                <a href="{{ route('admin.progresoPrueba.detalle', $prueba->id_prueba) }}" class="btn-ver">
                    Ver Progreso
                </a>
            </div>
        @endforeach
    </div>
</div>
<style>
.container {
    max-width: 900px;
    margin: auto;
    padding: 20px;
}
.pruebas-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 30px;
}
.prueba-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.prueba-card:hover {
    transform: translateY(-5px);
}
.prueba-card h3 {
    margin-top: 0;
    color: #2c3e50;
}
.btn-ver {
    display: inline-block;
    background: #3498db;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    margin-top: 10px;
    transition: background 0.3s ease;
}
.btn-ver:hover {
    background: #2980b9;
}
</style>
@endsection
