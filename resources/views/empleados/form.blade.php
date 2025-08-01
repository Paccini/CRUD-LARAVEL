<!-- FORMULARIO QUE TENDRA LOS DATOS PARA CREAR O EDITAR EMPLEADOS -->
@if(count($errors)>0)
    <div class="alert alert-danger" role="alert">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>
@endif

<br>
<h1>{{$modo}} Empleados</h1>
<div></div>
<input type="text" value="{{isset($empleado->Nombres)?$empleado->Nombres:''}}" name="Nombres" id="Nombres" placeholder="Introduzca sus nombres"><br><br>
<input type="text" value="{{isset($empleado->PrimerApel)?$empleado->PrimerApel:''}}" name="PrimerApel" id="PrimerApel" placeholder="Introduzca su primer apellido"><br><br>
<input type="text" value="{{isset($empleado->SegundoApel)?$empleado->SegundoApel:''}}" name="SegundoApel" id="SegundoApel" placeholder="Introduzca su segundo apellido"><br><br>
<input type="text" value="{{isset($empleado->Correo)?$empleado->Correo:''}}" name="Correo" id="Correo" placeholder="Introduzca su correo"><br><br>
<input type="file" name="Foto" id="Foto"><br><br>
@if(isset($empleado->Foto))
    <img src="{{asset('storage').'/'.$empleado->Foto}}" alt="" width="220" height="220">
@endif
<br><br>
<input type="submit" value="{{$modo}} Registro">