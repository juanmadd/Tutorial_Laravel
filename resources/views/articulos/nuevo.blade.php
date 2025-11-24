@extends('layouts.header')
@section('contenido')
<h2>Insertar Artículo</h2>
<a href=" {{route('articulos')}}" title="Artículos"> Artículos</a>
<br/>

@if($errors->any())
    <h1>Posibles errores</h1>
    @foreach($errors->all() as $error)
        {{ $error }}
        <br/>
    @endforeach
@endif

<br/>
<form action="{{route('guardar_articulo')}}" method="POST">
    {{csrf_field()}}

    <label for="titulo">Título:</label> <br/>
    <input type="text" name="titulo" class="input" value="{{ old('titulo') }}"/> <br/><br/>

    <label for="descripcion">Descripción:</label> <br/>
    <textarea rows="5" name="descripcion" class="form_control"></textarea> <br/><br/>

    <label for="cuerpo">cuerpo:</label> <br/>
    <textarea rows="8" name="cuerpo" class="form_control"></textarea> <br/><br/>

    <button type="submit" class='btn btn-primary'>Crear Artículo</button>

</form>

@endsection