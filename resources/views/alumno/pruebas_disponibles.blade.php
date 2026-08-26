@extends('alumno.layout')

@section('title', 'Pruebas Disponibles')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/pruebas_disponibles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <div class="main-container">

            <div id="content">

                <div class="welcome-title-container">
                    <h1><i class="bi bi-card-checklist"></i> Pruebas Disponibles</h1>

                </div>


                <div class="container">
                    @foreach ($pruebas as $prueba)
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ $prueba->titulo }}</h3>
                            </div>
                            <div class="card-body">

                                <p class="card-description">{{ $prueba->descripcion }}</p>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('prueba.mostrar', ['prueba_id' => $prueba->id_prueba]) }}"
                                    class="btn-responder">
                                    <i class="bi bi-pencil-square"></i> Responder Prueba
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="pagination-container" style="text-align:center; margin: 2rem 0;">
                {{ $pruebas->onEachSide(1)->links('vendor.pagination.custom') }}
            </div>


    </div>
@endsection
