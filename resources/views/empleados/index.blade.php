@extends('layouts.app')
@section('content')
<div class="container"></div>

@if(Session::has('mensaje'))
    <div class ="alert alert-success alert-dismissible" role="alert"> >
        {{Session::get('mensaje')}}

    </div>
@endif
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('empleados.index') }}">{{ __('Empleado') }}></a>
            </li>
        </ul>

    </div>
    <a href="{{url('/empleados/create')}}" class="btn btn-success">Registrar nuevo empleado</a>
    <table class="table table-light">
        <thead class="thead-light">
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nombre</th>
                <th>P. Apellido</th>
                <th>S. Apellido</th>
                <th>Correo</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($empleados as $datos)
            <tr>
                <td>{{ $datos->id }}</td>
                <td><img src="{{asset('storage').'/'.$datos->Foto}}" alt=""></td>
                <td>{{ $datos->Nombres }}</td>
                <td>{{ $datos->PrimerApel }}</td>
                <td>{{ $datos->SegundoApel }}</td>
                <td>{{ $datos->Correo }}</td>
                <td>
                    <a href="{{url('/empleados/'.$datos->id.'/edit')}}" class="btn btn-warning">
                        Editar </a>

                    <form action="{{url('/empleados/'.$datos->id)}}" method="POST">
                        @csrf
                        {{ method_field('DELETE') }}
                        <input type="submit" onclick="return confirm('¿Deseas eliminar?')" value="Borrar" class="btn btn-danger">
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {!! $empleados->Links() !!}
    </div>
    @endsection
</body>

</html>