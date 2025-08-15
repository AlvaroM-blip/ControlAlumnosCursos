<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuariosAdmin;
use App\Models\UsuariosAlumno;
use App\Models\AlumnosCurso;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAdmins = UsuariosAdmin::count();
        $totalAlumnos = UsuariosAlumno::count();
        $totalCursos = AlumnosCurso::count();
        
        return view('admin-dashboard', compact('totalAdmins', 'totalAlumnos', 'totalCursos'));
    }

    // USUARIOS ADMIN

    public function admins()
    {
        $admins = UsuariosAdmin::all();
        return view('admin.admins', compact('admins'));
    }

    public function createAdmin()
    {
        return view('admin.create-admin');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'CI' => 'required|unique:UsuariosAdmin,CI',
            'NOMBRE' => 'required',
            'CONTRASEÑA' => 'required|min:4',
            'ROL' => 'required',
        ]);

        UsuariosAdmin::create([
            'CI' => $request->CI,
            'NOMBRE' => $request->NOMBRE,
            'CONTRASEÑA' => $request->CONTRASEÑA, // En producción usar Hash::make()
            'ROL' => $request->ROL,
        ]);

        return redirect()->route('admin.admins')->with('success', 'Admin creado exitosamente');
    }

    public function editAdmin($ci)
    {
        $admin = UsuariosAdmin::findOrFail($ci);
        return view('admin.edit-admin', compact('admin'));
    }

    public function updateAdmin(Request $request, $ci)
    {
        $request->validate([
            'NOMBRE' => 'required',
            'CONTRASEÑA' => 'nullable|min:4',
            'ROL' => 'required',
        ]);

        $admin = UsuariosAdmin::findOrFail($ci);
        $admin->update([
            'NOMBRE' => $request->NOMBRE,
            'CONTRASEÑA' => $request->CONTRASEÑA ?: $admin->CONTRASEÑA,
            'ROL' => $request->ROL,
        ]);

        return redirect()->route('admin.admins')->with('success', 'Admin actualizado exitosamente');
    }

    public function deleteAdmin($ci)
    {
        $admin = UsuariosAdmin::findOrFail($ci);
        $admin->delete();

        return redirect()->route('admin.admins')->with('success', 'Admin eliminado exitosamente');
    }

    // USUARIOS ALUMNO

    public function alumnos()
    {
        $alumnos = UsuariosAlumno::all();
        return view('admin.alumnos', compact('alumnos'));
    }

    public function createAlumno()
    {
        return view('admin.create-alumno');
    }

    public function storeAlumno(Request $request)
    {
        $request->validate([
            'CI' => 'required|unique:UsuariosAlumno,CI',
            'NOMBRE' => 'required',
            'EMAIL' => 'required|email',
            'REGIONAL' => 'required|string',
        ]);

        UsuariosAlumno::create($request->all());

        return redirect()->route('admin.alumnos')->with('success', 'Alumno creado exitosamente');
    }

    public function editAlumno($ci)
    {
        $alumno = UsuariosAlumno::findOrFail($ci);
        return view('admin.edit-alumno', compact('alumno'));
    }

    public function updateAlumno(Request $request, $ci)
    {
        $request->validate([
            'NOMBRE' => 'required',
            'EMAIL' => 'required|email',
            'REGIONAL' => 'required|string',
        ]);

        $alumno = UsuariosAlumno::findOrFail($ci);
        $alumno->update($request->all());

        return redirect()->route('admin.alumnos')->with('success', 'Alumno actualizado exitosamente');
    }

    public function deleteAlumno($ci)
    {
        $alumno = UsuariosAlumno::findOrFail($ci);
        $alumno->delete();

        return redirect()->route('admin.alumnos')->with('success', 'Alumno eliminado exitosamente');
    }

    // ALUMNOS CURSO

    public function cursos()
    {
        $cursos = AlumnosCurso::all();
        return view('admin.cursos', compact('cursos'));
    }

    public function createCurso()
    {
        return view('admin.create-curso');
    }

    public function storeCurso(Request $request)
    {
        $request->validate([
            'CI' => 'required',
            'NOMBRE_ALUMNO' => 'required',
            'NOMBRE_CURSO' => 'required',
            'CODIGO_CURSO' => 'required',
            'SIGLA' => 'required',
            'FECHA' => 'required|date',
        ]);

        AlumnosCurso::create($request->all());

        return redirect()->route('admin.cursos')->with('success', 'Curso creado exitosamente');
    }

    public function editCurso($ci)
    {
        $curso = AlumnosCurso::findOrFail($ci);
        return view('admin.edit-curso', compact('curso'));
    }

    public function updateCurso(Request $request, $ci)
    {
        $request->validate([
            'NOMBRE_ALUMNO' => 'required',
            'NOMBRE_CURSO' => 'required',
            'CODIGO_CURSO' => 'required',
            'SIGLA' => 'required',
            'FECHA' => 'required|date',
        ]);

        $curso = AlumnosCurso::findOrFail($ci);
        $curso->update($request->only([
    'NOMBRE_ALUMNO',
    'NOMBRE_CURSO',
    'CODIGO_CURSO',
    'SIGLA',
    'FECHA',
    'REGIONAL' // 👈 Añadido
]));


        return redirect()->route('admin.cursos')->with('success', 'Curso actualizado exitosamente');
    }

    public function deleteCurso($ci)
    {
        $curso = AlumnosCurso::findOrFail($ci);
        $curso->delete();

        return redirect()->route('admin.cursos')->with('success', 'Curso eliminado exitosamente');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'archivo_excel' => 'required|file|mimes:xlsx,xls'
        ]);

        $file = $request->file('archivo_excel');

        $data = Excel::toArray([], $file);
        $rows = $data[0] ?? [];

        foreach ($rows as $index => $row) {
            if ($index == 0 && isset($row[0]) && $row[0] === 'CI') {
                continue;
            }

            if (!isset($row[0]) || empty($row[0])) {
                continue;
            }

            \App\Models\AlumnosCurso::updateOrCreate(
                ['CI' => $row[0]],
                [
                    'NOMBRE_ALUMNO' => $row[1] ?? null,
                    'NOMBRE_CURSO' => $row[2] ?? null,
                    'CODIGO_CURSO' => $row[3] ?? null,
                    'SIGLA' => $row[4] ?? null,
                    'FECHA' => $row[5] ?? null,
                    'REGIONAL' => $row[6] ?? null,
                ]
            );
        }

        return redirect()->route('admin.cursos')
            ->with('success', 'Archivo Excel importado correctamente.');
    }

    public function dataAlumnosCurso(Request $request)
{
    $columns = [
        0 => 'CI',
        1 => 'NOMBRE_ALUMNO',
        2 => 'NOMBRE_CURSO',
        3 => 'CODIGO_CURSO',
        4 => 'SIGLA',
        5 => 'FECHA',
        6 => 'REGIONAL'
    ];

    $query = \App\Models\AlumnosCurso::query();

    // Filtros individuales
    if ($request->filled('columns.0.search.value')) {
        $query->where('CI', 'ilike', '%' . $request->input('columns.0.search.value') . '%');
    }
    if ($request->filled('columns.1.search.value')) {
        $query->where('NOMBRE_ALUMNO', 'ilike', '%' . $request->input('columns.1.search.value') . '%');
    }
    if ($request->filled('columns.2.search.value')) {
        $query->where('NOMBRE_CURSO', 'ilike', '%' . $request->input('columns.2.search.value') . '%');
    }
    if ($request->filled('columns.3.search.value')) {
        $query->where('CODIGO_CURSO', 'ilike', '%' . $request->input('columns.3.search.value') . '%');
    }
    if ($request->filled('columns.4.search.value')) {
        $query->where('SIGLA', 'ilike', '%' . $request->input('columns.4.search.value') . '%');
    }
    if ($request->filled('columns.6.search.value')) {
    $query->where('REGIONAL', 'ilike', '%' . $request->input('columns.6.search.value') . '%');
    }
    
    if ($request->filled('fecha_min') && $request->filled('fecha_max')) {
        $query->whereBetween('FECHA', [$request->input('fecha_min'), $request->input('fecha_max')]);
    }

    $totalData = $query->count();

    $orderColumnIndex = $request->input('order.0.column', 5);
    $orderDir = $request->input('order.0.dir', 'desc');
    $orderColumn = $columns[$orderColumnIndex] ?? 'FECHA';

    $query->orderBy($orderColumn, $orderDir);

    $start = $request->input('start', 0);
    $length = $request->input('length', 25);

    $data = $query
        ->skip($start)
        ->take($length)
        ->get();

    return response()->json([
        'draw' => intval($request->input('draw')),
        'recordsTotal' => $totalData,
        'recordsFiltered' => $totalData,
        'data' => $data
    ]);
    
}
}
