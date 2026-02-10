@extends('layouts.app')


@section('title')

Dispensado Medcol

@endsection

@section("styles")



<link href="{{asset("assets/lte/plugins/datatables-bs4/css/dataTables.bootstrap4.css")}}" rel="stylesheet" type="text/css"/>
<link href="{{asset("assets/lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css")}}" rel="stylesheet" type="text/css"/>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.css" rel="stylesheet" type="text/css" />

<link href="{{asset("assets/js/gijgo-combined-1.9.13/css/gijgo.min.css")}}" rel="stylesheet" type="text/css"/>
<link href="{{asset("assets/css/select2-bootstrap.min.css")}}" rel="stylesheet" type="text/css"/>
<link href="{{asset("assets/css/select2.min.css")}}" rel="stylesheet" type="text/css"/>




@endsection


@section('scripts')
<script src="{{asset("assets/pages/scripts/admin/usuario/crearuser.js")}}" type="text/javascript"></script>
@endsection

@section('content')

 <div  class="content col-12" >
                <!-- Content Header (Page header) -->
            <div class="row">
                <div class="content-header">
                  <div class="container-fluid">
                    <div class="row lg-12">
                      <div class="col-sm-12">
                        <h1 class="m-0 text-dark">Informe Dispensación</h1>
                      </div><!-- /.col -->

                      @csrf
                      <div class="card-body">
                     
                        <div class="form-group row">
                        <div class="col-lg-3">
                            <label for="fecha" class="col-xs-4 control-label ">Fecha inicial</label>
                            <input type="date" name="fechaini" id="fechaini" class="form-control" value="{{old('fechaini')}}" >
                        </div>
                        <div class="col-lg-3">
                            <label for="fechafin" class="col-xs-4 control-label ">Fecha final</label>
                            <input type="date" name="fechafin" id="fechafin" class="form-control" value="{{old('fechafin')}}" >
                        </div>
                        <div class="col-lg-6">
                            <label for="historia" class="col-xs-4 control-label ">Documento paciente</label>
                            <textarea name="historia" id="historia" class="textarea form-control" rows="3" placeholder="Para consultar varios documentos separelos por , " ></textarea>
                           
                        </div>
                    </div>
                                         
                
                    
                        <div class="row col-12">
                             <label>&nbsp;</label>
                                <div class="form-group row">
                                    <button type="submit" name="reset" id="reset"  class="btn btn-warning btn-xl col-md-6">Limpiar</button>
                                    <button type="submit" name="buscar" id="buscar" class="btn btn-success btn-xl col-md-6">Buscar</button>
                                </div>
                    <!-- /.row -->
                     </div>

                     
                      </div>
                  <!-- /.container-fluid -->
                </div>
              </div>
            </div>
                <!-- /.content-header -->

                <!-- Main content -->
            <section class="container-fluid">



                  <div class="row">
                    <div class="col-12">
                      <div class="card shadow-lg p-3 mb-5 card-warning card-tabs">
                        <div class="card-header p-0 pt-1">
                          <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                            <li class="nav-item">
                              <a class="nav-link active"
                              id="custom-tabs-one-datos-del-pago-tab"
                              data-toggle="pill"
                              href="#custom-tabs-one-datos-del-pago"
                              role="tab"
                              aria-controls="custom-tabs-one-datos-del-pago"
                              aria-selected="false">Lista de Dispensados</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link"
                              id="custom-tabs-one-datos-del-resumen-tab"
                              data-toggle="pill"
                              href="#custom-tabs-one-datos-del-resumen"
                              role="tab"
                              aria-controls="custom-tabs-one-datos-del-resumen"
                              aria-selected="false">Lista de Dispensados Mes</a>
                            </li>
                          </ul>
                        </div>


                          <div class="tab-content" id="custom-tabs-one-tabContent">
                            <div class="tab-pane fade active show" id="custom-tabs-one-datos-del-pago" role="tabpanel" aria-labelledby="custom-tabs-one-datos-del-pago-tab">


                                  @csrf
                                  @include('menu.Medcolcli.tablas.tablaIndexDispensados')

                            </div>
                          
                            <div class="tab-pane fade active " id="custom-tabs-one-datos-del-resumen" role="tabpanel" aria-labelledby="custom-tabs-one-datos-del-resumen-tab">


                                  @csrf
                                  @include('menu.Medcolcli.tablas.tablaIndexDispensadosAgrupado')

                            </div>
                           </div>

                        <!-- /.card -->
                      </div>
                    </div>


                  </div>


            </section>
                <!-- /.content -->

            </div>

   


@endsection

@section("scriptsPlugins")

    <script src="{{asset("assets/lte/plugins/datatables/jquery.dataTables.js")}}" type="text/javascript"></script>
    <script src="{{asset("assets/lte/plugins/datatables-bs4/js/dataTables.bootstrap4.js")}}" type="text/javascript"></script>
    <script src="{{asset("assets/lte/plugins/datatables-responsive/js/dataTables.responsive.min.js")}}" type="text/javascript"></script>
    <script src="{{asset("assets/js/jquery-select2/select2.min.js")}}" type="text/javascript"></script>
    <script src="{{asset("assets/js/gijgo-combined-1.9.13/js/gijgo.min.js")}}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.17.1/moment.min.js"></script>


    <script src="https://cdn.datatables.net/plug-ins/1.10.20/api/sum().js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>

<script>

$(document).ready(function(){

    var fechaini;
    var fechafin;
    var historia;



fill_datatable_tabla();
fill_datatable_tabla_agrupado();


// Callback para filtrar los datos de la tabla y detalle
$('#buscar').click(function(){

fechaini = $('#fechaini').val();
fechafin = $('#fechafin').val();
historia = $('#historia').val();


    if(fechaini != '' && fechafin != '' || historia != '' ){

        $('#dispensadocli').DataTable().destroy();
        fill_datatable_tabla(fechaini, fechafin, historia );
        fill_datatable_tabla_agrupado(fechaini, fechafin, historia );

    }else{

        Swal.fire({
        title: 'Debes digitar fecha inicial y fecha final o Documento',
        icon: 'warning',
        buttons:{
            cancel: "Cerrar"

                }
        })
    }

});

$('#reset').click(function(){

$('#fechaini').val('');
$('#fechafin').val('');
$('#historia').val('');


$('#dispensadocli').DataTable().destroy();
fill_datatable_tabla();

$('#dispensadocliagrupado').DataTable().destroy();
fill_datatable_tabla_agrupado();

});
       // Funcion para pintar con data table



function  fill_datatable_tabla(fechaini = '', fechafin = '', historia = ''){

var datatable =  $('#dispensadocli').DataTable({
                            language: idioma_espanol,
                            processing: true,
                            lengthMenu: [
                                [25, 50, 100, 500, -1],
                                [25, 50, 100, 500, "Mostrar Todo"]
                            ],
                            processing: true,
                            serverSide: true,
                            aaSorting: [
                                [3, "desc"]
                            ],
                            ajax: {
                                url: "{{route('medcolCli.dispensado1')}}",
                                data:{
                                         fechaini:fechaini, fechafin:fechafin, historia:historia,
                                          _token:"{{ csrf_token() }}"
                                         },
                                method: 'POST'
                            },
                            columns: [
                                
                                 
                                 {data: 'drogueria'},
                                 {data: 'tipodocument'},
                                 {data: 'idusuario'},
                                 {data: 'paciente'},
                                 {data: 'factura'},
                                 {data: 'autorizacion'},
                                 {data: 'cums'},
                                 {data: 'expediente'},
                                 {data: 'consecutivo'},
                                 {data: 'cums_rips'},
                                 {data: 'codigo'},
                                 {data: 'tipo_medicamento'},
                                 {data: 'nombre_generico'},
                                 {data: 'atc'},
                                 {data: 'forma'},
                                 {data: 'concentracion'},
                                 {data: 'unidad_medicamento'},
                                 {data: 'numero_unidades'},
                                 {data: 'regimen'},
                                 {data: 'fecha_suministro'},
                                 {data: 'id_medico'},
                                 {data: 'medico'},
                                 //{data: 'ips_nombre'},
                                 {data: 'centroprod'},
                                 {data: 'cajero'}
                               
                               
                            ],

                            //Botones----------------------------------------------------------------------

                            "dom": '<"row"<"col-xs-1 form-inline"><"col-md-4 form-inline"l><"col-md-5 form-inline"f><"col-md-3 form-inline"B>>rt<"row"<"col-md-8 form-inline"i> <"col-md-4 form-inline"p>>',

                            buttons: [{

                                    extend: 'copyHtml5',
                                    titleAttr: 'Copiar Registros',
                                    title: "Control de horas",
                                    className: "btn  btn-outline-primary btn-sm"


                                },
                                {

                                    extend: 'excelHtml5',
                                    titleAttr: 'Exportar Excel',
                                    title: "Control de horas",
                                    className: "btn  btn-outline-success btn-sm"


                                },
                                {

                                    extend: 'csvHtml5',
                                    titleAttr: 'Exportar csv',
                                    className: "btn  btn-outline-warning btn-sm"

                                },
                                {

                                    extend: 'pdfHtml5',
                                    titleAttr: 'Exportar pdf',
                                    className: "btn  btn-outline-secondary btn-sm"


                                }
                            ],

                        });


}



function fill_datatable_tabla_agrupado(fechaini = '', fechafin = '', historia = '') {
    // Si una instancia de DataTable ya existe en este elemento, la destruye
    // y vacía las cabeceras para preparar la tabla para las nuevas columnas dinámicas.
    if ($.fn.DataTable.isDataTable('#dispensadocliagrupado')) {
        $('#dispensadocliagrupado').DataTable().destroy();
        $('#dispensadocliagrupado thead').empty(); // Vaciar las cabeceras existentes
    }

    // Paso 1: Realizar una llamada AJAX inicial para obtener las columnas dinámicas (meses)
    // Usamos el mismo endpoint de Laravel.
    $.ajax({
        url: "{{route('medcolCli.dispensado1a')}}",
        method: 'POST',
        data: {
            fechaini: fechaini,
            fechafin: fechafin,
            historia: historia,
            
            _token: "{{ csrf_token() }}",
            // Se envía 'get_columns_only' para que el backend sepa que la primera llamada
            // es para obtener la estructura de columnas, no los datos completos de la tabla.
            // (Aunque en la función de Laravel proporcionada anteriormente, la lógica
            // para manejar 'get_columns_only' no está explícitamente implementada para una respuesta parcial,
            // la lógica actual de Laravel ya retorna 'dynamic_columns' en cada respuesta,
            // por lo que este flag es más una señal para la intención del frontend).
            get_columns_only: true
        },
        success: function(response) {
            let dynamicColumns = response.dynamic_columns; // Columnas de meses recibidas del backend
            let dataTableColumns = []; // Array para las definiciones de columnas de DataTables

            // Añadir las columnas estáticas (Documento y Paciente)
            dataTableColumns.push({ data: 'idusuario', title: 'Documento' });
            dataTableColumns.push({ data: 'paciente', title: 'Paciente' });

            // Construir dinámicamente las cabeceras de la tabla (<th>)
            let $thead = $('#dispensadocliagrupado thead');
            $thead.empty(); // Asegurarse de que el thead esté vacío
            let $headerRow = $('<tr></tr>'); // Crear una nueva fila para las cabeceras
            $headerRow.append('<th>Documento</th>');
            $headerRow.append('<th>Paciente</th>');

            // Añadir cabeceras dinámicas de los meses y sus definiciones de columna
            dynamicColumns.forEach(function(col) {
                // Añadir el nombre del mes como cabecera (ej: 'Mayo 2025')
                $headerRow.append('<th>' + col.name + '</th>');
                // Definición de la columna para DataTables
                dataTableColumns.push({
                    data: col.key, // Usar la clave 'YYYY-MM' para mapear los datos recibidos
                    title: col.name, // El título de la columna para mostrar en la cabecera
                    defaultContent: '' // Asegurar que las celdas vacías se muestren correctamente si no hay datos
                });
            });
            $thead.append($headerRow); // Añadir la fila de cabeceras al thead

            // Paso 2: Inicializar DataTables con las columnas dinámicas
            $('#dispensadocliagrupado').DataTable({
                language: idioma_espanol, // Objeto de idioma para traducciones
                processing: true, // Muestra el indicador de procesamiento
                lengthMenu: [ // Opciones para el número de registros por página
                    [25, 50, 100, 500, -1],
                    [25, 50, 100, 500, "Mostrar Todo"]
                ],
                responsive: false,
                serverSide: true, // Habilita el procesamiento del lado del servidor (crucial para datos dinámicos y rendimiento)
                aaSorting: [], // Deshabilitar el ordenamiento inicial por defecto.
                                // DataTables enviará el parámetro 'order' para el ordenamiento del lado del servidor.
                ajax: {
                    url: "{{route('medcolCli.dispensado1a')}}", // Misma URL del backend
                    method: 'POST',
                    data: function (d) { // Función que se ejecuta antes de cada petición AJAX de DataTables
                        // Aquí se añaden los parámetros de filtro personalizados a la petición de DataTables
                        d.fechaini = fechaini;
                        d.fechafin = fechafin;
                        d.historia = historia;
                        d._token = "{{ csrf_token() }}";
                        // DataTables automáticamente añade 'draw', 'start', 'length', 'search', 'order'
                        // y las definiciones de columnas, que son utilizadas por el backend para la paginación y ordenamiento.
                    },
                    // Define de dónde DataTables debe obtener el array de datos de la respuesta JSON
                    dataSrc: function(json) {
                        return json.data; // Retorna solo el array 'data' que contiene los registros de la tabla
                    }
                },
                columns: dataTableColumns, // Se usan las definiciones de columnas generadas dinámicamente
                // Configuración de los botones de DataTables para exportación
                "dom": '<"row"<"col-xs-1 form-inline"><"col-md-4 form-inline"l><"col-md-5 form-inline"f><"col-md-3 form-inline"B>>rt<"row"<"col-md-8 form-inline"i> <"col-md-4 form-inline"p>>',
                buttons: [
                    {
                        extend: 'copyHtml5',
                        titleAttr: 'Copiar Registros',
                        title: "Control de Dispensados Agrupados", // Título para la exportación
                        className: "btn btn-outline-primary btn-sm"
                    },
                    {
                        extend: 'excelHtml5',
                        titleAttr: 'Exportar Excel',
                        title: "Control de Dispensados Agrupados", // Título para la exportación
                        className: "btn btn-outline-success btn-sm"
                    },
                    {
                        extend: 'csvHtml5',
                        titleAttr: 'Exportar CSV',
                        className: "btn btn-outline-warning btn-sm"
                    },
                    {
                        extend: 'pdfHtml5',
                        titleAttr: 'Exportar PDF',
                        title: "Control de Dispensados Agrupados", // Título para la exportación
                        className: "btn btn-outline-secondary btn-sm"
                    }
                ],
            });
        },
        error: function(xhr, status, error) {
            console.error("Error al obtener las columnas dinámicas o los datos:", error);
            // Aquí podrías mostrar un mensaje de error al usuario, por ejemplo, usando un modal.
        }
    });
}





});

var idioma_espanol =
                 {
                "sProcessing":     "Procesando...",
                "sLengthMenu":     "Mostrar _MENU_ registros",
                "sZeroRecords":    "No se encontraron resultados",
                "sEmptyTable":     "Ningún dato disponible en esta tabla =(",
                "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                "sInfoPostFix":    "",
                "sSearch":         "Buscar:",
                "sUrl":            "",
                "sInfoThousands":  ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst":    "Primero",
                    "sLast":     "Último",
                    "sNext":     "Siguiente",
                    "sPrevious": "Anterior"
                },
                "oAria": {
                    "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                    "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                },
                "buttons": {
                    "copy": "Copiar",
                    "colvis": "Visibilidad"
                }
                }
</script>
@endsection