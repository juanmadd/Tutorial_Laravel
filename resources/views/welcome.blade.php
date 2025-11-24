    @extends('layouts.header')
    @section('contenido')
    <h2>Programacion web</h2>
    @if (is_null($nombre))
        <h1>Bienvenido anónimo</h1>
    @else
        <h1>Bienvenido {{$nombre}}</h1>
    @endif
@endsection
