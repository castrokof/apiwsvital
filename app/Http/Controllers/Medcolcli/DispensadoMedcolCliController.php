<?php

namespace App\Http\Controllers\Medcolcli;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MedcolCli\DispensadoCliMedcol;

use Carbon\Carbon;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use PhpParser\Node\Stmt\Return_;
use stdClass;


class DispensadoMedcolCliController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
    {

        return view('menu.Medcolcli.indexInformed');
    }
    
       public function index1(Request $request)
    {
        
            $fechaAi=now()->toDateString()." 00:00:01";
            $fechaAf=now()->toDateString()." 23:59:59";
           

        if ($request->ajax()) {
            
            $dispensadoapi = DispensadoCliMedcol::query();
            $dispensadoapi->where('centroprod', '1002');
            
          if($request->fechaini != '' && $request->fechafin != '' ){  
            
            $fechaini = new Carbon($request->fechaini);
            $fechaini = $fechaini->toDateString();

            $fechafin = new Carbon($request->fechafin);
            $fechafin = $fechafin->toDateString();
            
            $dispensadoapi->whereBetween('fecha_suministro', [$fechaini.' 00:00:00',$fechafin.' 23:59:59'])->where('centroprod','1002');
            $dispensadoapi->whereIn('estado',['DISPENSADO', 'REVISADO']);
            
          }
          
          
          if($request->historia != ''){  
              
            $historia = preg_replace("/\s+/", "", trim($request->historia));
            
            $historia = explode(',',$historia);
            
            $pc = count($historia);
            
            for ($i=0; $i < $pc; $i++) { 

                 $dispensadoapi->WhereIn('historia', $historia);
                
            }
            
          }
          
          if($request->fechaini == '' && $request->fechafin == '' && $request->historia == '' ){  
            
              $dispensadoapi->whereBetween('fecha_suministro', [$fechaAi,$fechaAf]);
              $dispensadoapi->whereIn('estado',['REVISADO', 'DISPENSADO']);
              $dispensadoapi->where([
                ['fecha_suministro', '>=', '2023-11-01'.' 00:00:00']
                 ]);
            
          }
            
           $dispensadoapi->get();
           
           return DataTables()->of($dispensadoapi)
            ->make(true);
          }
              
          
        }
        
   
     public function index1a(Request $request)
    {
        // Verifica si la solicitud es una petición AJAX (típico de DataTables)
        if ($request->ajax()) {
           
            $dispensadoapi = DispensadoCliMedcol::query();

            // Aplica filtros constantes que siempre deben estar presentes
            
            $dispensadoapi->whereIn('estado', ['DISPENSADO', 'REVISADO']);

            // Lógica para filtrar por rango de fechas
            if ($request->filled('fechaini') && $request->filled('fechafin')) {
                // Si las fechas están presentes, las parseamos y usamos el inicio/fin del día
                $fechaini = Carbon::parse($request->fechaini)->startOfDay();
                $fechafin = Carbon::parse($request->fechafin)->endOfDay();
                $dispensadoapi->whereBetween('fecha_suministro', [$fechaini, $fechafin]);
            } else {
                // Si no se proporcionan fechas, se usa el rango del día actual por defecto
                $fechaAi = now()->startOfDay();
                $fechaAf = now()->endOfDay();
                $dispensadoapi->whereBetween('fecha_suministro', [$fechaAi, $fechaAf]);

                // Esta condición estaba en tu código original para el caso por defecto.
                // Si siempre debe aplicarse esta restricción desde '2023-11-01',
                // considera moverla fuera de este 'else' y aplicarla de forma incondicional.
                $dispensadoapi->where('fecha_suministro', '>=', '2023-11-01 00:00:00');
            }

            // Lógica para filtrar por números de historia
            if ($request->filled('historia')) {
                // Limpia espacios en blanco y divide la cadena por comas
                $historia = preg_replace("/\s+/", "", trim($request->historia));
                $historia = explode(',', $historia);
                // Aplica el filtro whereIn directamente con el array.
                $dispensadoapi->whereIn('historia', $historia);
            }

            // Obtener todos los resultados que coinciden con los filtros iniciales.
            // Es crucial obtenerlos primero para realizar el pivoteo en memoria.
            $results = $dispensadoapi->get();

            $groupedData = [];
            $uniqueMonths = collect();

            // Iterar sobre los resultados para agrupar por paciente y mes
            foreach ($results as $dispensation) {
                $idusuario = $dispensation->idusuario;
                $paciente = $dispensation->paciente;

                $date = Carbon::parse($dispensation->fecha_suministro);
                // Clave para el mes (ej: '2025-05')
                $monthKey = $date->format('Y-m');
                // Nombre completo del mes para la cabecera (ej: 'Mayo 2025')
                $monthName = $date->isoFormat('MMMM YYYY');

                // Almacenar meses únicos para generar las columnas dinámicas en el frontend
                $uniqueMonths->push($monthKey . '|' . $monthName);

                // Inicializar la fila del paciente si no existe
                if (!isset($groupedData[$idusuario])) {
                    $groupedData[$idusuario] = [
                        'idusuario' => $idusuario,
                        'paciente' => $paciente,
                    ];
                }

                     // Añadir el medicamento y su fecha/hora a la columna del mes correspondiente
                if (!isset($groupedData[$idusuario][$monthKey])) {
                    $groupedData[$idusuario][$monthKey] = []; // Inicializar como array para múltiples medicamentos
                }
                // Formatear la fecha y hora para que se muestre junto al nombre del medicamento
                $formattedDateTime = Carbon::parse($dispensation->fecha_suministro)->format('d/m/Y H:i');
                $groupedData[$idusuario][$monthKey][] = $dispensation->nombre_generico . ' $' . $dispensation->precio_unitario . ' $' . $dispensation->valor_total . ' (' . $formattedDateTime . ')';
            }

            // Ordenar los meses únicos cronológicamente y formatearlos para el frontend
            $sortedUniqueMonths = $uniqueMonths->unique()->sortBy(function ($item) {
                return substr($item, 0, 7); // Ordenar por la parte 'YYYY-MM'
            })->values()->map(function ($item) {
                list($key, $name) = explode('|', $item);
                return ['key' => $key, 'name' => $name];
            })->toArray(); // Convertir a array para la respuesta JSON

            // Convertir los datos agrupados a un array indexado y concatenar los medicamentos
            $processedData = [];
            foreach ($groupedData as $patientRow) {
                $tempRow = [
                    'idusuario' => $patientRow['idusuario'],
                    'paciente' => $patientRow['paciente'],
                ];
                // Asegurarse de que todas las columnas de mes dinámicas estén presentes, incluso si están vacías
                foreach ($sortedUniqueMonths as $monthCol) {
                    $monthKey = $monthCol['key'];
                    if (isset($patientRow[$monthKey])) {
                        // Unir los medicamentos con saltos de línea para mostrar múltiples en una celda
                        $tempRow[$monthKey] = implode('<br>', $patientRow[$monthKey]);
                    } else {
                        $tempRow[$monthKey] = ''; // Celda vacía si no hay medicamentos para ese mes
                    }
                }
                $processedData[] = $tempRow;
            }

            // --- Inicio del manejo manual de paginación, búsqueda y ordenamiento de DataTables ---

            $totalRecords = count($processedData);
            $filteredRecords = $totalRecords; // Inicialmente, todos los registros son filtrados

            // Aplicar búsqueda global (si existe)
            if ($request->has('search.value') && !empty($request->input('search.value'))) {
                $searchValue = strtolower($request->input('search.value'));
                $processedData = array_filter($processedData, function ($row) use ($searchValue) {
                    // Buscar en idusuario, paciente y todas las columnas de mes dinámicas
                    foreach ($row as $key => $value) {
                        if (stripos($value, $searchValue) !== false) {
                            return true;
                        }
                    }
                    return false;
                });
                $filteredRecords = count($processedData); // Actualizar el conteo de registros filtrados
            }

            // Aplicar ordenamiento (DataTables envía un array 'order')
            $order = $request->input('order.0');
            if ($order) {
                $columnIndex = $order['column'];
                $direction = $order['dir'];
                $columns = $request->input('columns');
                // Obtener la clave de los datos (data key) para la columna de ordenamiento
                $columnName = $columns[$columnIndex]['data'];

                usort($processedData, function ($a, $b) use ($columnName, $direction) {
                    // Obtener los valores para comparar, asegurando un valor por defecto si la clave no existe
                    $aValue = $a[$columnName] ?? '';
                    $bValue = $b[$columnName] ?? '';

                    // Realizar la comparación de cadenas sin distinción entre mayúsculas y minúsculas
                    if ($direction === 'asc') {
                        return strcasecmp($aValue, $bValue);
                    } else {
                        return strcasecmp($bValue, $aValue);
                    }
                });
            }

            // Aplicar paginación
            $start = $request->input('start'); // Offset
            $length = $request->input('length'); // Número de registros a mostrar

            $paginatedData = array_slice($processedData, $start, $length);

            // --- Fin del manejo manual ---

            // Devolver la respuesta JSON en el formato esperado por DataTables
            return response()->json([
                'draw' => intval($request->input('draw')), // DataTables necesita este parámetro de vuelta
                'recordsTotal' => $totalRecords, // Total de registros *después* del pivoteo
                'recordsFiltered' => $filteredRecords, // Total de registros filtrados (después del pivoteo y búsqueda global)
                'data' => $paginatedData, // Los datos paginados y transformados
                'dynamic_columns' => $sortedUniqueMonths, // Información de las columnas dinámicas para el frontend
            ]);
        }

        // Si la solicitud no es AJAX, puedes retornar una vista o un error.
        // Por ejemplo, para cargar la página inicialmente antes de que DataTables haga su primera llamada.
        // return view('tu_vista_con_datatable');
    }
    

public function indexvit()
    {

        return view('menu.Medcolvitalia.indexInformed');
    }
    
       public function index1vit(Request $request)
    {
        
            $fechaAi=now()->toDateString()." 00:00:01";
            $fechaAf=now()->toDateString()." 23:59:59";
           

        if ($request->ajax()) {
            
            $dispensadoapi = DispensadoCliMedcol::query();
            
            if($request->eps != ''){
            
            $dispensadoapi->where('centroprod', $request->eps);
            }
            
          if($request->fechaini != '' && $request->fechafin != '' ){  
            
            $fechaini = new Carbon($request->fechaini);
            $fechaini = $fechaini->toDateString();

            $fechafin = new Carbon($request->fechafin);
            $fechafin = $fechafin->toDateString();
            
            $dispensadoapi->whereBetween('fecha_suministro', [$fechaini.' 00:00:00',$fechafin.' 23:59:59'])->where('centroprod','1002');
            $dispensadoapi->whereIn('estado',['DISPENSADO', 'REVISADO']);
            
          }
          
          
          if($request->historia != ''){  
              
            $historia = preg_replace("/\s+/", "", trim($request->historia));
            
            $historia = explode(',',$historia);
            
            $pc = count($historia);
            
            for ($i=0; $i < $pc; $i++) { 

                 $dispensadoapi->WhereIn('historia', $historia);
                
            }
            
          }
          
          if($request->fechaini == '' && $request->fechafin == '' && $request->historia == '' ){  
            
              $dispensadoapi->whereBetween('fecha_suministro', [$fechaAi,$fechaAf]);
              $dispensadoapi->whereIn('estado',['REVISADO', 'DISPENSADO']);
              $dispensadoapi->where([
                ['fecha_suministro', '>=', '2023-11-01'.' 00:00:00']
                 ]);
            
          }
            
           $dispensadoapi->get();
           
           return DataTables()->of($dispensadoapi)
            ->make(true);
          }
              
          
        }
        
   
    public function index1avit(Request $request)
{
    // Verifica si la solicitud es una petición AJAX (típico de DataTables)
    if ($request->ajax()) {
        
        $modoVista = $request->input('tipo_vista', 'tabla');
        
        $dispensadoapi = DispensadoCliMedcol::query();
        
        if($request->eps != ''){
            $dispensadoapi->where('centroprod', $request->eps);
        }

        // Aplica filtros constantes que siempre deben estar presentes
        $dispensadoapi->whereIn('estado', ['DISPENSADO', 'REVISADO']);

        // Lógica para filtrar por rango de fechas
        if ($request->filled('fechaini') && $request->filled('fechafin')) {
            $fechaini = Carbon::parse($request->fechaini)->startOfDay();
            $fechafin = Carbon::parse($request->fechafin)->endOfDay();
            $dispensadoapi->whereBetween('fecha_suministro', [$fechaini, $fechafin]);
        } else {
            $fechaAi = now()->startOfDay();
            $fechaAf = now()->endOfDay();
            $dispensadoapi->whereBetween('fecha_suministro', [$fechaAi, $fechaAf]);
            $dispensadoapi->where('fecha_suministro', '>=', '2023-11-01 00:00:00');
        }

        // Lógica para filtrar por números de historia
        if ($request->filled('historia')) {
            $historia = preg_replace("/\s+/", "", trim($request->historia));
            $historia = explode(',', $historia);
            $dispensadoapi->whereIn('historia', $historia);
        }

        // Obtener todos los resultados que coinciden con los filtros iniciales
        $results = $dispensadoapi->get();

        $groupedData = [];
        $uniqueMonths = collect();

        // Iterar sobre los resultados para agrupar por paciente y mes
        foreach ($results as $dispensation) {
            $idusuario = $dispensation->idusuario;
            $paciente = $dispensation->paciente;
            $centroprod = $dispensation->centroprod;
            $precio_unitario = $dispensation->precio_unitario;
            $valor_total = $dispensation->valor_total;

            $date = Carbon::parse($dispensation->fecha_suministro);
            $monthKey = $date->format('Y-m');
            $monthName = $date->isoFormat('MMMM YYYY');

            $uniqueMonths->push($monthKey . '|' . $monthName);

            // Inicializar la fila del paciente si no existe
            if (!isset($groupedData[$idusuario])) {
                $groupedData[$idusuario] = [
                    'idusuario' => $idusuario,
                    'paciente' => $paciente,
                    'centroprod' => $centroprod
                ];
            }

            // Añadir el medicamento con sus valores
            if (!isset($groupedData[$idusuario][$monthKey])) {
                $groupedData[$idusuario][$monthKey] = [
                    'medicamentos' => [],
                    'total' => 0
                ];
            }
            
            $formattedDateTime = Carbon::parse($dispensation->fecha_suministro)->format('d/m/Y H:i');
            
            // Guardar el medicamento formateado
            $groupedData[$idusuario][$monthKey]['medicamentos'][] = 
                $dispensation->nombre_generico . 
                '| $' . number_format($precio_unitario, 2, ',', '.') . 
                ' | $' . number_format($valor_total, 2, ',', '.') . 
                ' (' . $formattedDateTime . ')';
            
            // Sumar directamente el valor_total numérico
            $groupedData[$idusuario][$monthKey]['total'] += floatval($valor_total);
        }

        // Ordenar los meses únicos cronológicamente
        $sortedUniqueMonths = $uniqueMonths->unique()->sortBy(function ($item) {
            return substr($item, 0, 7);
        })->values()->map(function ($item) {
            list($key, $name) = explode('|', $item);
            return ['key' => $key, 'name' => $name];
        })->toArray();

        // ============================================
        // PROCESAR DATOS CON TOTALES POR PACIENTE/MES
        // ============================================
        $processedData = [];

        foreach ($groupedData as $patientRow) {
            $tempRow = [
                'idusuario' => $patientRow['idusuario'],
                'paciente' => $patientRow['paciente'],
                'centroprod' => $patientRow['centroprod'],
            ];
            
            // Asegurarse de que todas las columnas de mes dinámicas estén presentes
            foreach ($sortedUniqueMonths as $monthCol) {
                $monthKey = $monthCol['key'];
                
                if (isset($patientRow[$monthKey])) {
                    $monthData = $patientRow[$monthKey];
                    $monthTotal = $monthData['total'];
                    
                    // Generar HTML para la celda con lista de medicamentos + subtotal
                    $medicamentosHTML = '<ul style="padding-left: 15px; margin: 0 0 8px 0; font-size: 11px;">' . 
                        implode('', array_map(fn($med) => "<li>$med</li>", $monthData['medicamentos'])) . 
                        '</ul>';
                    
                    // Agregar línea de subtotal
                    $subtotalHTML = '<div style="border-top: 2px solid #28a745; padding-top: 5px; margin-top: 5px; background-color: #f0f9f4;">' .
                        '<strong style="color: #28a745; font-size: 13px;">Subtotal: $' . number_format($monthTotal, 2, ',', '.') . '</strong>' .
                        '</div>';
                    
                    $tempRow[$monthKey] = $medicamentosHTML . $subtotalHTML;
                } else {
                    $tempRow[$monthKey] = '';
                }
            }
            $processedData[] = $tempRow;
        }

        // ============================================
        // MANEJO MANUAL DE PAGINACIÓN, BÚSQUEDA Y ORDENAMIENTO
        // ============================================
        
        $totalRecords = count($processedData);
        $filteredRecords = $totalRecords;

        // Aplicar búsqueda global
        if ($request->has('search.value') && !empty($request->input('search.value'))) {
            $searchValue = strtolower($request->input('search.value'));
            $processedData = array_filter($processedData, function ($row) use ($searchValue) {
                foreach ($row as $key => $value) {
                    if (stripos((string)$value, $searchValue) !== false) {
                        return true;
                    }
                }
                return false;
            });
            $filteredRecords = count($processedData);
        }

        // Aplicar ordenamiento
        $order = $request->input('order.0');
        if ($order) {
            $columnIndex = $order['column'];
            $direction = $order['dir'];
            $columns = $request->input('columns');
            $columnName = $columns[$columnIndex]['data'];

            usort($processedData, function ($a, $b) use ($columnName, $direction) {
                $aValue = strip_tags($a[$columnName] ?? '');
                $bValue = strip_tags($b[$columnName] ?? '');

                if ($direction === 'asc') {
                    return strcasecmp($aValue, $bValue);
                } else {
                    return strcasecmp($bValue, $aValue);
                }
            });
        }

        // Aplicar paginación
        $start = $request->input('start');
        $length = $request->input('length');
        $paginatedData = array_slice($processedData, $start, $length);

        // ============================================
        // RESPUESTA
        // ============================================
        
        if (in_array($modoVista, ['tarjetas', 'resumen'])) {
            return response()->json([
                'data' => $processedData,
                'dynamic_columns' => $sortedUniqueMonths,
            ]);
        }
        
        // Respuesta para DataTable
        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $paginatedData,
            'dynamic_columns' => $sortedUniqueMonths,
        ]);
    }
}

    
    
    
    public function index1avitm(Request $request)
    {
        // Verifica si la solicitud es una petición AJAX (típico de DataTables)
        if ($request->ajax()) {
            
            $modoVista = $request->input('tipo_vista', 'tabla');
            
            
            
            $dispensadoapi = DispensadoCliMedcol::query();
            
            
            
            if($request->eps != ''){
            
            $dispensadoapi->where('centroprod', $request->eps);
            
                
            }

            // Aplica filtros constantes que siempre deben estar presentes
            
            $dispensadoapi->whereIn('estado', ['DISPENSADO', 'REVISADO']);

            // Lógica para filtrar por rango de fechas
            if ($request->filled('fechaini') && $request->filled('fechafin')) {
                // Si las fechas están presentes, las parseamos y usamos el inicio/fin del día
                $fechaini = Carbon::parse($request->fechaini)->startOfDay();
                $fechafin = Carbon::parse($request->fechafin)->endOfDay();
                $dispensadoapi->whereBetween('fecha_suministro', [$fechaini, $fechafin]);
            } else {
                // Si no se proporcionan fechas, se usa el rango del día actual por defecto
                $fechaAi = now()->startOfDay();
                $fechaAf = now()->endOfDay();
                $dispensadoapi->whereBetween('fecha_suministro', [$fechaAi, $fechaAf]);

                // Esta condición estaba en tu código original para el caso por defecto.
                // Si siempre debe aplicarse esta restricción desde '2023-11-01',
                // considera moverla fuera de este 'else' y aplicarla de forma incondicional.
                $dispensadoapi->where('fecha_suministro', '>=', '2023-11-01 00:00:00');
            }

            // Lógica para filtrar por números de historia
            if ($request->filled('historia')) {
                // Limpia espacios en blanco y divide la cadena por comas
                $historia = preg_replace("/\s+/", "", trim($request->historia));
                $historia = explode(',', $historia);
                // Aplica el filtro whereIn directamente con el array.
                $dispensadoapi->whereIn('historia', $historia);
            }

            // Obtener todos los resultados que coinciden con los filtros iniciales.
            // Es crucial obtenerlos primero para realizar el pivoteo en memoria.
            $results = $dispensadoapi->get();
            
            
            

            $groupedData = [];
            $uniqueMonths = collect();

            // Iterar sobre los resultados para agrupar por molecula y mes
            foreach ($results as $dispensation) {
                
                //dd($dispensation);
                
                $cums = $dispensation->cums;
                $medicamento = $dispensation->nombre_generico;
                $precio_unitario = $dispensation->precio_unitario;
                $valor_total = $dispensation->valor_total;
                $centroprod = $dispensation->centroprod;
                $cantidad = $dispensation->numero_unidades;

                $date = Carbon::parse($dispensation->fecha_suministro);
                // Clave para el mes (ej: '2025-05')
                $monthKey = $date->format('Y-m');
                // Nombre completo del mes para la cabecera (ej: 'Mayo 2025')
                $monthName = $date->isoFormat('MMMM YYYY');

                // Almacenar meses únicos para generar las columnas dinámicas en el frontend
                $uniqueMonths->push($monthKey . '|' . $monthName);
                
                $groupKey = $cums . '|' . $medicamento;

                // Inicializar la fila de la molecula si no existe
               if (!isset($groupedData[$groupKey])) {
                    $groupedData[$groupKey] = [
                        'cums' => $cums,
                        'nombre_generico' => $medicamento,
                        'precio_unitario' => $precio_unitario,
                        'valor_total' => $valor_total,
                        'centroprod' => $centroprod,

                    ];
                }
                
                // Sumar cantidad al mes correspondiente
                if (!isset($groupedData[$groupKey][$monthKey])) {
                    $groupedData[$groupKey][$monthKey] = 0;
                }
                $groupedData[$groupKey][$monthKey] += $cantidad;

              
              
            }

            // Ordenar los meses únicos cronológicamente y formatearlos para el frontend
            $sortedUniqueMonths = $uniqueMonths->unique()->sortBy(function ($item) {
                return substr($item, 0, 7); // Ordenar por la parte 'YYYY-MM'
            })->values()->map(function ($item) {
                list($key, $name) = explode('|', $item);
                return ['key' => $key, 'name' => $name];
            })->toArray(); // Convertir a array para la respuesta JSON

            // Convertir los datos agrupados a un array indexado y concatenar los medicamentos
            $processedData = [];
                            foreach ($groupedData as $groupKey => $row) {
                    $tempRow = [
                        'cums' => $row['cums'],
                        'nombre_generico' => $row['nombre_generico'],
                        'precio_unitario' => $row['precio_unitario'],
                        'valor_total' => $row['valor_total'],
                        'centroprod' => $row['centroprod'],
                    ];
                
                    foreach ($sortedUniqueMonths as $monthCol) {
                        $monthKey = $monthCol['key'];
                        $tempRow[$monthKey] = $row[$monthKey] ?? 0;
                    }
                
                    $processedData[] = $tempRow;
                }

            // --- Inicio del manejo manual de paginación, búsqueda y ordenamiento de DataTables ---

            $totalRecords = count($processedData);
            $filteredRecords = $totalRecords; // Inicialmente, todos los registros son filtrados

            // Aplicar búsqueda global (si existe)
            if ($request->has('search.value') && !empty($request->input('search.value'))) {
                $searchValue = strtolower($request->input('search.value'));
                $processedData = array_filter($processedData, function ($row) use ($searchValue) {
                    // Buscar en idusuario, paciente y todas las columnas de mes dinámicas
                    foreach ($row as $key => $value) {
                        if (stripos($value, $searchValue) !== false) {
                            return true;
                        }
                    }
                    return false;
                });
                $filteredRecords = count($processedData); // Actualizar el conteo de registros filtrados
            }

            // Aplicar ordenamiento (DataTables envía un array 'order')
            $order = $request->input('order.0');
            if ($order) {
                $columnIndex = $order['column'];
                $direction = $order['dir'];
                $columns = $request->input('columns');
                // Obtener la clave de los datos (data key) para la columna de ordenamiento
                $columnName = $columns[$columnIndex]['data'];

                usort($processedData, function ($a, $b) use ($columnName, $direction) {
                    // Obtener los valores para comparar, asegurando un valor por defecto si la clave no existe
                    $aValue = $a[$columnName] ?? '';
                    $bValue = $b[$columnName] ?? '';

                    // Realizar la comparación de cadenas sin distinción entre mayúsculas y minúsculas
                    if ($direction === 'asc') {
                        return strcasecmp($aValue, $bValue);
                    } else {
                        return strcasecmp($bValue, $aValue);
                    }
                });
            }

            // Aplicar paginación
            $start = $request->input('start'); // Offset
            $length = $request->input('length'); // Número de registros a mostrar

            $paginatedData = array_slice($processedData, $start, $length);

            // --- Fin del manejo manual ---
            
  

        if (in_array($modoVista, ['tarjetas', 'resumen'])) {
            return response()->json([
                'data' => $processedData,
                'dynamic_columns' => $sortedUniqueMonths,
            ]);
        }
        
        // Respuesta para DataTable
        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $paginatedData,
            'dynamic_columns' => $sortedUniqueMonths,
        ]);

        // Si la solicitud no es AJAX, puedes retornar una vista o un error.
        // Por ejemplo, para cargar la página inicialmente antes de que DataTables haga su primera llamada.
        // return view('tu_vista_con_datatable');
    }
    
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
