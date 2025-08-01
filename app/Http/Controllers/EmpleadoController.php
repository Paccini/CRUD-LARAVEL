<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listado['empleados'] = Empleado::paginate(2);

        return view('empleados.index', $listado);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('empleados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validacion = [
            'Nombres' => 'required|string|max:90',
            'PrimerApel' => 'required|string|max:90',
            'SegundoApel' => 'required|string|max:90',
            'Correo' => 'required|email|max:90',
            'Foto' => 'required|image|max:2048', // Validación para la foto
        ];
        $msj=[
            'require'=> 'El :attribute es requerido',
            'Foto.required' => 'La foto es requerida',
        ];

        $this->validate($request, $validacion, $msj);
        // $datosEmpleado = request()->all();
        $datosEmpleado = request()->except('_token');
        if ($request->hasFile('Foto')) {
            $datosEmpleado['Foto'] = $request->file('Foto')->store('uploads', 'public');
        }
        empleado::insert($datosEmpleado);
        return redirect('empleados')->with('mensaje', 'Empleado agregado con exito');

    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $empleado = Empleado::findorFail($id);
        return view('empleados.update', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validacion = [
            'Nombres' => 'required|string|max:90',
            'PrimerApel' => 'required|string|max:90',
            'SegundoApel' => 'required|string|max:90',
            'Correo' => 'required|email|max:90',
            'Foto' => 'image|max:2048', // Validación para la foto
        ];
        $msj = [
            'require' => 'El :attribute es requerido',]
        ;
        if (request()->hasFile('Foto')) {
            $validacion['Foto'] = 'required|image|max:2048'; // Si se sube una foto, es requerida
            $msj['Foto.required'] = 'La foto es requerida';
        }
        $this->validate($request, $validacion, $msj);
        $datos = request()->except(['_token', '_method']);

        if ($request->hasFile('Foto')) {
            $datos['Foto'] = $request->file('Foto')->store('uploads', 'public');
        }

        empleado::where('id','=',$id)->update($datos);
        $empleado = Empleado::findOrFail($id);
        return redirect('empleados')->with('mensaje', 'Registro eliminado con exito');
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // busca la imagen que viene con el id seleccionado
        // y la elimina de la carpeta storage
        $empleado = Empleado::findOrFail($id);
        if (Storage::delete('public'. $empleado->Foto)) {
            empleado::destroy($id);
        }
        return redirect('empleados')->with('mensaje', 'Registro eliminado con exito');
    }
}
