<?php

namespace App\Http\Controllers;

use App\Models\AlumnosCurso;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class RegionalController extends Controller
{
    // Códigos de primera prioridad para cada área
    private $codigosPrioridad = [
        'SSEI' => [
            'NAABOL.SSEI.A3.BA',
            'NAABOL.SDP.B1.SA',
            'NAABOL.SAT.B2.SA',
            'NAABOL.SSEI.A3.CVA',
            'NAABOL.SSEI.B1.CVA',
            'NAABOL.SSEI.B2.CVA',
            'NAABOL.SSEI.A3.DEA',
            'NAABOL.SSEI.B1.DEA',
            'NAABOL.SSEI.A3.COB',
            'NAABOL.SSEI.B1.COB',
            'NAABOL.SSEI.A3.ARFF',
            'NAABOL.SSEI.B1.ARFF',
            'NAABOL.SSEI.A3.COM',
            'NAABOL.SSEI.A3.CBF',
            'NAABOL.SSEI.A3.SCI',
            'NAABOL.SSEI.A3.ORV',
            'NAABOL.SSEI.A3.PRIMAP',
        ],
        'SAT' => [
            'NAABOL.SAT.A3.SA',
            'NAABOL.SDP.B1.SA',
            'NAABOL.SAT.B2.SA',
            'NAABOL.OPS.A2.MEE',
            'NAABOL.SAT.A3.OPRA',
            'NAABOL.SAT.B1.OPRA',
            'NAABOL.SAT.B2.OPRA',
            'NAABOL.SAT.A3.OPPA',
            'NAABOL.SAT.B1.OPPA',
            'NAABOL.SAT.A3.OPPA',
            'NAABOL.SAT.A3.OPSAT',
            'NAABOL.SAT.B2.OPSAT',
            'NAABOL.SAT.B1.OPSAT',
        ],
        'SMS' => [
            'NAABOL.SMS.A3.ISM',
            'NAABOL.SMS.A3.CRM',
            'NAABOL.SMS.A2.FFHH',
            'NAABOL.SMS.A2.L SMS',
            'NAABOL.SMS.B1.L SMS',
            'NAABOL.SMS.C.ESMS',
        ],
        'MET' => [
            'NAABOL.MET.A1.001',
            'NAABOL.MET.A2.100',
            'NAABOL.MET.A3.200',
            'NAABOL.MET.A3.201',
            'NAABOL.MET.A3.202',
            'NAABOL.MET.B1.300',
            'NAABOL.MET.B1.301',
            'NAABOL.MET.B1.400',
            'NAABOL.MET.B1.401',
        ],
        'CNS' => [
            'NAABOL.CNS.A1.100',
            'NAABOL.CNS.A2.200',
            'NAABOL.CNS.A2.500',
            'NAABOL.CNS.A3.501',
            'NAABOL.CNS.A3.502',
            'NAABOL.CNS.A3.503',
            'NAABOL.CNS.A3.505',
            'NAABOL.CNS.A3.506',
            'NAABOL.CNS.A3.507',
            'NAABOL.CNS.A3.508',
            'NAABOL.CNS.A3.510',
            'NAABOL.CNS.A3.511',
            'NAABOL.CNS.A3.512',
            'NAABOL.CNS.A4.502A',
            'NAABOL.CNS.A4.502B',
            'NAABOL.CNS.A4.502C',
            'NAABOL.CNS.B1.506',
            'NAABOL.CNS.B1.507A',
            'NAABOL.CNS.B1.507',
        ],
        'ATS'=> [
            'NAABOL.ATS.A1.001',
            'NAABOL.ATS.A2.100',
            'NAABOL.ATS.A3.100',
            'NAABOL.ATS.A3.201',
            'NAABOL.ATS.A3.202',
            'NAABOL.ATS.A3.203',
            'NAABOL.ATS.A4.301',
            'NAABOL.ATS.A4.300',
            'NAABOL.ATS.B1.400',
            'NAABOL.ATS.B1.401',
            'NAABOL.ATS.B3.402',
            'NAABOL.ATS.A3.500',
            'NAABOL.ATS.A3.501',
            'NAABOL.ATS.A3.504',
            'NAABOL.ATS.A2.052',
            'NAABOL.ATS.A2.053',
            'NAABOL.ATS.A2.054',
            'NAABOL.ATS.A2.056',
            'NAABOL.ATS.A1.055',
        ],
        'AIS' =>[
            'NAABOL.AIS.A1.001',
            'NAABOL.AIS.A2.100',
            'NAABOL.AIS.A2.200',
            'NAABOL.AIS.A4.300',
            'NAABOL.AIS.B1.400',
            'NAABOL.AIS.B2.400',
            'NAABOL.AIS.C.600',
        ],

    ];

    // Códigos de segunda prioridad (SMS)
    private $codigosSMS = [
        'NAABOL.SMS.A3.ISM',
        'NAABOL.SMS.A3.CRM',
        'NAABOL.SMS.A2.FFHH',
        'NAABOL.SMS.A2.L',
        'NAABOL.SMS.B1.L',
        'NAABOL.SMS.C.ESMS'
    ];

    public function lapaz()
    {
        $regional = 'La Paz';
        $regionales_db = 'REGIONAL LA PAZ';
        $areas = ['SSEI', 'SAT', 'SMS', 'MET', 'CNS', 'ATS', 'AIS'];
        $codigosPrioridad = $this->codigosPrioridad;

        return view('admin.regional-lapaz', compact('regional', 'regionales_db', 'areas', 'codigosPrioridad'));
    }

    // REEMPLAZAR TODO EL MÉTODO lapazData() por:
public function lapazData($area, Request $request)
{
    try {
        $start = (int) $request->get('start', 0);
        $length = (int) $request->get('length', 25);
        $draw = (int) $request->get('draw', 1);
        
        // AÑADIR: manejo de filtros (NUEVO)
        $columns = $request->get('columns', []);
        $searchCI = '';
        $searchNombre = '';
        
        if (isset($columns[0]['search']['value']) && !empty($columns[0]['search']['value'])) {
            $searchCI = $columns[0]['search']['value'];
        }
        if (isset($columns[1]['search']['value']) && !empty($columns[1]['search']['value'])) {
            $searchNombre = $columns[1]['search']['value'];
        }
        
        // VOLVER A TU LÓGICA ORIGINAL EXACTA:
        
        // Contar total de CIs únicos en el área (ORIGINAL)
        $totalRecords = AlumnosCurso::where('SIGLA', $area)
            ->distinct()
            ->count('CI');
        
        // Obtener CIs únicos con paginación (ORIGINAL + filtros)
        $cisQuery = AlumnosCurso::select('CI')
            ->where('SIGLA', $area);
            
        // APLICAR FILTROS si existen (NUEVO)
        if ($searchCI) {
            $cisQuery->where('CI', 'like', "%{$searchCI}%");
        }
        if ($searchNombre) {
            $cisQuery->where('NOMBRE_ALUMNO', 'like', "%{$searchNombre}%");
        }
        
        // CONTINUAR CON TU LÓGICA ORIGINAL:
        $cisQuery = $cisQuery->groupBy('CI')
            ->orderBy('CI')
            ->skip($start)      // ← ESTO ES CLAVE para paginación
            ->take($length);    // ← ESTO ES CLAVE para paginación
        
        $cisUnicos = $cisQuery->pluck('CI');
        
        // Obtener un nombre por cada CI (ORIGINAL)
        $alumnos = [];
        foreach($cisUnicos as $ci) {
            $alumno = AlumnosCurso::where('CI', $ci)
                ->where('SIGLA', $area)
                ->first();
            
            if($alumno) {
                $alumnos[] = (object)[
                    'CI' => $ci,
                    'NOMBRE_ALUMNO' => $alumno->NOMBRE_ALUMNO
                ];
            }
        }
        
        $resultado = $this->procesarAlumnosParaArea(collect($alumnos), $area);
        
        // CALCULAR filteredRecords correctamente (NUEVO)
        $filteredRecords = AlumnosCurso::select('CI')
            ->where('SIGLA', $area);
            
        if ($searchCI) {
            $filteredRecords->where('CI', 'like', "%{$searchCI}%");
        }
        if ($searchNombre) {
            $filteredRecords->where('NOMBRE_ALUMNO', 'like', "%{$searchNombre}%");
        }
        
        $filteredRecords = $filteredRecords->distinct()->count('CI');
        
        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords, // Sin filtros = total, con filtros = filtrado
            'data' => $resultado
        ]);
        
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

// Método auxiliar (mantener tu lógica actual)
private function procesarAlumnosParaArea($alumnos, $area)
{
    $cis = $alumnos->pluck('CI');
    $cursos = AlumnosCurso::whereIn('CI', $cis)->get()->groupBy('CI');
    
    $resultado = [];
    foreach ($alumnos->all() as $alumno) {
        $cursosAlumno = $cursos->get($alumno->CI, collect());
        
        $alumnoData = [
            'CI' => $alumno->CI,
            'NOMBRE' => $alumno->NOMBRE_ALUMNO
        ];
        
        // CURSOS PRIORITARIOS
        $cursosPrioridad1 = $this->codigosPrioridad[$area] ?? [];
        $index = 1;
        foreach ($cursosPrioridad1 as $codigoBase) {
            $cursoEncontrado = $this->buscarCursoMasReciente($cursosAlumno, $codigoBase);
            
            if ($cursoEncontrado) {
                $fechaCurso = Carbon::parse($cursoEncontrado->FECHA);
                $fechaRenovacion = $fechaCurso->copy()->addYears(2);
                
                // ✅ NUEVA LÓGICA DE ESTADOS
                $estadoInfo = $this->calcularEstadoCurso($fechaRenovacion);
                
                $alumnoData["curso_prioritario_{$index}"] = $cursoEncontrado->NOMBRE_CURSO;
                $alumnoData["fecha_prioritario_{$index}"] = $cursoEncontrado->FECHA;
                $alumnoData["renovacion_prioritario_{$index}"] = $fechaRenovacion->format('Y-m-d');
                $alumnoData["estado_prioritario_{$index}"] = $estadoInfo['texto'];
                $alumnoData["estado_class_prioritario_{$index}"] = $estadoInfo['class']; // Nueva propiedad
            } else {
                $alumnoData["curso_prioritario_{$index}"] = 'No tiene';
                $alumnoData["fecha_prioritario_{$index}"] = '-';
                $alumnoData["renovacion_prioritario_{$index}"] = '-';
                $alumnoData["estado_prioritario_{$index}"] = '-';
                $alumnoData["estado_class_prioritario_{$index}"] = '';
            }
            $index++;
        }
        
        // CURSOS SMS (si no es área SMS)
        if ($area !== 'SMS') {
            $index = 1;
            foreach ($this->codigosSMS as $codigoBase) {
                $cursoEncontrado = $this->buscarCursoMasReciente($cursosAlumno, $codigoBase);
                
                if ($cursoEncontrado) {
                    $fechaCurso = Carbon::parse($cursoEncontrado->FECHA);
                    $fechaRenovacion = $fechaCurso->copy()->addYears(2);
                    
                    // ✅ NUEVA LÓGICA DE ESTADOS
                    $estadoInfo = $this->calcularEstadoCurso($fechaRenovacion);
                    
                    $alumnoData["curso_sms_{$index}"] = $cursoEncontrado->NOMBRE_CURSO;
                    $alumnoData["fecha_sms_{$index}"] = $cursoEncontrado->FECHA;
                    $alumnoData["renovacion_sms_{$index}"] = $fechaRenovacion->format('Y-m-d');
                    $alumnoData["estado_sms_{$index}"] = $estadoInfo['texto'];
                    $alumnoData["estado_class_sms_{$index}"] = $estadoInfo['class'];
                } else {
                    $alumnoData["curso_sms_{$index}"] = 'No tiene';
                    $alumnoData["fecha_sms_{$index}"] = '-';
                    $alumnoData["renovacion_sms_{$index}"] = '-';
                    $alumnoData["estado_sms_{$index}"] = '-';
                    $alumnoData["estado_class_sms_{$index}"] = '';
                }
                $index++;
            }
        }
        
        // CURSOS ADICIONALES
        $cursosAdicionales = $cursosAlumno->filter(function($curso) use ($cursosPrioridad1) {
            // Excluir prioritarios
            foreach ($cursosPrioridad1 as $codigoBase) {
                if (strpos($curso->CODIGO_CURSO, $codigoBase) === 0) {
                    return false;
                }
            }
            // Excluir SMS
            foreach ($this->codigosSMS as $codigoBase) {
                if (strpos($curso->CODIGO_CURSO, $codigoBase) === 0) {
                    return false;
                }
            }
            return true;
        });
        
        $index = 1;
        foreach ($cursosAdicionales as $curso) {
            $fechaCurso = Carbon::parse($curso->FECHA);
            $fechaRenovacion = $fechaCurso->copy()->addYears(2);
            
            // ✅ NUEVA LÓGICA DE ESTADOS
            $estadoInfo = $this->calcularEstadoCurso($fechaRenovacion);
            
            $alumnoData["curso_adicional_{$index}"] = $curso->NOMBRE_CURSO;
            $alumnoData["fecha_adicional_{$index}"] = $curso->FECHA;
            $alumnoData["renovacion_adicional_{$index}"] = $fechaRenovacion->format('Y-m-d');
            $alumnoData["estado_adicional_{$index}"] = $estadoInfo['texto'];
            $alumnoData["estado_class_adicional_{$index}"] = $estadoInfo['class'];
            $index++;
        }
        
        $resultado[] = $alumnoData;
    }
    
    return $resultado;
}
private function calcularEstadoCurso($fechaRenovacion)
{
    $ahora = Carbon::now();
    $diasRestantes = $ahora->diffInDays($fechaRenovacion, false);
    
    if ($diasRestantes < 0) {
        // Ya vencido
        return [
            'texto' => 'Vencido',
            'class' => 'bg-danger' // Rojo oscuro
        ];
    } elseif ($diasRestantes <= 90) { // 3 meses = ~90 días
        // Renovar urgente (rojo claro)
        return [
            'texto' => '¡RENOVAR URGENTE!',
            'class' => 'bg-danger-light' // Rojo claro
        ];
    } elseif ($diasRestantes <= 180) { // 6 meses = ~180 días
        // Por vencer (amarillo)
        return [
            'texto' => 'Por Vencer',
            'class' => 'bg-warning' // Amarillo
        ];
    } else {
        // Vigente (verde)
        return [
            'texto' => 'Vigente',
            'class' => 'bg-success' // Verde
        ];
    }
}
// AÑADIR este método nuevo:
private function procesarDatosOptimizado($alumnos, $area)
{
    $cis = $alumnos->pluck('CI');
    $todosLosCursos = AlumnosCurso::whereIn('CI', $cis)
        ->orderBy('CI')
        ->orderByDesc('FECHA')
        ->get()
        ->groupBy('CI');
    
    return $alumnos->map(function($alumno) use ($todosLosCursos, $area) {
        $resultado = [
            'CI' => $alumno->CI,
            'NOMBRE' => $alumno->NOMBRE_ALUMNO
        ];
        
        $cursosAlumno = $todosLosCursos->get($alumno->CI, collect());
        $this->agregarCursosPorTipo($resultado, $cursosAlumno, $area);
        
        return $resultado;
    })->toArray();
}
private function buscarCursoMasReciente($cursosAlumno, $codigoBase)
{
    $cursosCoincidentes = $cursosAlumno->filter(function($curso) use ($codigoBase) {
        return strpos($curso->CODIGO_CURSO, $codigoBase) === 0;
    });
    
    if ($cursosCoincidentes->isEmpty()) {
        return null;
    }
    
    return $cursosCoincidentes->sortByDesc('FECHA')->first();
}
public function importExcel(Request $request)
{
    try {
        $request->validate([
            'archivo_excel' => 'required|file|mimes:xlsx,xls',
            'area' => 'required|string'
        ]);

        $file = $request->file('archivo_excel');
        $area = $request->input('area');
        
        $data = Excel::toArray([], $file);
        $rows = $data[0] ?? [];
        $imported = 0;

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
                    'SIGLA' => $area,
                    'FECHA' => $row[5] ?? null,
                    'REGIONAL' => 'REGIONAL LA PAZ',
                ]
            );
            $imported++;
        }

        return redirect()->back()->with('success', "Excel importado correctamente. {$imported} registros procesados para área {$area}");
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error al importar: ' . $e->getMessage());
    }   
}
}