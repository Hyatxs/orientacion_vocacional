@extends('admin.layout')

@section('title', 'admin')

@section('content')

    <div class="container">
        @if (@session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <div>
            <h2>Importar Orientadores</h2>
        </div>
        <div>
            <form action="{{ url('/importar-orientador') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="import_file" class="form-control">
                <button type="submit" class="btn btn-import">Importar</button>
            </form>
        </div>
    </div>

@endsection
