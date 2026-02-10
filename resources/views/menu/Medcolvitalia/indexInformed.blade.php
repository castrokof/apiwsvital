@extends('layouts.app')


@section('title')

Dispensado Medcol

@endsection

@section("styles")



<link href="{{asset("assets/lte/plugins/datatables-bs4/css/dataTables.bootstrap4.css")}}" rel="stylesheet" type="text/css"/>
<link href="{{asset("assets/lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css")}}" rel="stylesheet" type="text/css"/>

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.css" rel="stylesheet" type="text/css" />




<!-- Font Awesome -->
<link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">



<!-- Timeline CSS -->


<link href="{{asset("assets/js/gijgo-combined-1.9.13/css/gijgo.min.css")}}" rel="stylesheet" type="text/css"/>
<link href="{{asset("assets/css/select2-bootstrap.min.css")}}" rel="stylesheet" type="text/css"/>
<link href="{{asset("assets/css/select2.min.css")}}" rel="stylesheet" type="text/css"/>

<style>
    
 .compact-cell {
    font-size: 11px;
    line-height: 1.3;
    white-space: normal !important;
    word-break: break-word;
    padding: 4px 6px !important;
}



.timeline {
  position: relative;
  padding-left: 25px;
  border-left: 3px solid #00bfff;
}

.timeline-item {
  position: relative;
  margin-bottom: 1.5rem;
}

.timeline-date {
  font-weight: bold;
  color: #007bff;
  margin-bottom: .5rem;
}

.timeline-med {
  font-size: 13px;
  line-height: 1.4;
}




    
</style>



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
                        <div class="col-lg-2">
                            <label for="fecha" class="col-xs-4 control-label ">Fecha inicial</label>
                            <input type="date" name="fechaini" id="fechaini" class="form-control" value="{{old('fechaini')}}" >
                        </div>
                        <div class="col-lg-2">
                            <label for="fechafin" class="col-xs-4 control-label ">Fecha final</label>
                            <input type="date" name="fechafin" id="fechafin" class="form-control" value="{{old('fechafin')}}" >
                        </div>
                        <div class="col-lg-3">
                            <label for="historia" class="col-xs-4 control-label ">Documento paciente</label>
                            <textarea name="historia" id="historia" class="textarea form-control" rows="3" placeholder="Para consultar varios documentos separelos por , " ></textarea>
                           
                        </div>
                        <div class="col-lg-2">
                            <label for="eps" class="col-xs-4 control-label requerido">EPS</label>
                            <select name="eps" id="eps" class="form-control select2bs4" style="width: 100%;" required>
                                <option value="">---seleccione---</option>
                                <option value="1002">COMFENALCO</option>
                                <option value="FACO">COOSALUD</option>
                                <option value="FSOS">SOS</option>
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                          <label for="tipo_vista">Formato de visualización</label>
                          <select id="tipo_vista" class="form-control">
                            <option value="tabla" selected>Tabla compacta</option>
                            <option value="tarjetas">Vista tipo tarjetas</option>
                            <option value="resumen">Vista resumida</option>
                          </select>
                        </div>
                    </div>
                                         
                
                    
                    <div class="row col-12">
                        <label>&nbsp;</label>
                        <div class="form-group row">
                            <button type="submit" name="reset" id="reset"  class="btn btn-warning btn-xl col-md-4">Limpiar</button>
                            <button type="submit" name="buscar" id="buscar" class="btn btn-success btn-xl col-md-4">Buscar</button>
                            <button type="button" name="exportarTotales" id="exportarTotales" class="btn btn-info btn-xl col-md-4" style="display:none;">
                                <i class="fas fa-file-excel"></i> Exportar Solo Totales
                            </button>
                        </div>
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
                            <li class="nav-item">
                              <a class="nav-link"
                              id="custom-tabs-one-datos-del-moleculas-tab"
                              data-toggle="pill"
                              href="#custom-tabs-one-datos-del-moleculas"
                              role="tab"
                              aria-controls="custom-tabs-one-datos-del-moleculas"
                              aria-selected="false">Lista de Moleculas Mes</a>
                            </li>
                          </ul>
                        </div>


                          <div class="tab-content" id="custom-tabs-one-tabContent">
                            <div class="tab-pane fade active show" id="custom-tabs-one-datos-del-pago" role="tabpanel" aria-labelledby="custom-tabs-one-datos-del-pago-tab">


                                  @csrf
                                  @include('menu.Medcolvitalia.tablas.tablaIndexDispensados')

                            </div>
                          
                            <div class="tab-pane fade active " id="custom-tabs-one-datos-del-resumen" role="tabpanel" aria-labelledby="custom-tabs-one-datos-del-resumen-tab">


                                  @csrf
                                  @include('menu.Medcolvitalia.tablas.tablaIndexDispensadosAgrupado')
                                  
                                 <div id="contenedor_tarjetas" class="row" style="display: none;">
                                    <!-- Aquí se renderizan las tarjetas o el resumen -->
                                </div>

                            </div>
                            
                             <div class="tab-pane fade active " id="custom-tabs-one-datos-del-moleculas" role="tabpanel" aria-labelledby="custom-tabs-one-datos-del-moleculas-tab">


                                  @csrf
                                  @include('menu.Medcolvitalia.tablas.tablaIndexDispensadosMoleculas')
                                  
                                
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


<!-- AGREGAR ESTO AL INICIO -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
    var eps;
    // Variable global para almacenar los datos de la última búsqueda
    window.lastAgrupadoData = null;
    window.lastAgrupadoColumns = null;



fill_datatable_tabla();
fill_datatable_tabla_agrupado();
fill_datatable_tabla_moleculas();

//callback para reusar el destroy de la tabla agrupada
function resetDispensadoAgrupadoTable() {
    if ($.fn.DataTable.isDataTable('#dispensadocliagrupado')) {
        $('#dispensadocliagrupado').DataTable().clear().destroy();
    }
    $('#dispensadocliagrupado thead').empty();
}

//callback para reusar el destroy de la tabla agrupada
function resetDispensadoMoleculasTable() {
    if ($.fn.DataTable.isDataTable('#dispensadomoleculas')) {
        $('#dispensadomoleculas').DataTable().clear().destroy();
    }
    $('#dispensadomoleculas thead').empty();
}


// Callback para filtrar los datos de la tabla y detalle
$('#buscar').click(function(){

fechaini = $('#fechaini').val();
fechafin = $('#fechafin').val();
historia = $('#historia').val();
eps = $('#eps').val();


    if(fechaini != '' && fechafin != '' || historia != '' || eps != '' ){

         // Destruye ambas tablas antes de volver a generarlas
        if ($.fn.DataTable.isDataTable('#dispensadocli')) {
            $('#dispensadocli').DataTable().destroy();
        }

        resetDispensadoAgrupadoTable();
        resetDispensadoMoleculasTable();
        
        fill_datatable_tabla(fechaini, fechafin, historia, eps);
        fill_datatable_tabla_agrupado(fechaini, fechafin, historia, eps );
        fill_datatable_tabla_moleculas(fechaini, fechafin, historia, eps );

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
        $('#eps').val('');
        
        // Ocultar botón de exportar
        $('#exportarTotales').hide();
        window.lastAgrupadoData = null;
        window.lastAgrupadoColumns = null;

        $('#dispensadocli').DataTable().destroy();
        fill_datatable_tabla();

        $('#dispensadocliagrupado').DataTable().destroy();
        fill_datatable_tabla_agrupado();
    });
       // Funcion para pintar con data table



function  fill_datatable_tabla(fechaini = '', fechafin = '', historia = '' , eps = ''){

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
                                url: "{{route('medcol.dispensado1')}}",
                                data:{
                                         fechaini:fechaini, fechafin:fechafin, historia:historia, eps:eps,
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
                                 {data: 'precio_unitario'},
                                 {data: 'valor_total'},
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









// Tabla para agrupar moleculas y cantidad tablaIndexDispensadosMoleculas dispensadomoleculas

function fill_datatable_tabla_moleculas(fechaini = '', fechafin = '', historia = '', eps = '') {
    let tipoVista = $('#tipo_vista').val();

    $.ajax({
        url: "{{route('medcol.dispensado1am')}}",
        method: 'POST',
        data: {
                fechaini, fechafin, historia, eps,
                tipo_vista: tipoVista,
                _token: "{{ csrf_token() }}"
              },
        success: function (response) {
            
       
                    
            
            if (tipoVista === 'tabla') {
                renderDataTableMoleculas(response);
            } 
        }
    });
}


function renderDataTableMoleculas(response) {
    
    $('#contenedor_tabla_moleculas').show(); // Mostrar tabla
   
    
    
    if ($.fn.DataTable.isDataTable('#dispensadomoleculas')) {
        $('#dispensadomoleculas').DataTable().destroy();
    }
    $('#dispensadomoleculas thead').empty();

    let data = response.data;
    let dynamicColumns = response.dynamic_columns;

    let dataTableColumns = [
        { data: 'cums', title: 'Cums' },
        { data: 'nombre_generico', title: 'Molecula' },
        { data: 'precio_unitario', title: 'Precio unitario' },
        { data: 'valor_total', title: 'Valor total' },
        { data: 'centroprod', title: 'CentroProduccion' }
    ];

    let $headerRow = $('<tr></tr>');
    $headerRow.append('<th>Cums</th><th>Molecula</th><th>Precio unitario</th><th>Valor total</th><th>CentroProduccion</th>');

    dynamicColumns.forEach(function (col) {
        dataTableColumns.push({
            data: col.key,
            title: col.name,
            defaultContent: '',
            className: 'compact-cell'
        });
        $headerRow.append('<th>' + col.name + '</th>');
    });

    $('#dispensadomoleculas thead').append($headerRow);

    $('#dispensadomoleculas').DataTable({
        data: data,
        lengthMenu: [[25, 50, 100, 500, -1],[25, 50, 100, 500, "Mostrar Todo"]],
        columns: dataTableColumns,
        language: idioma_espanol,
        responsive: false,
        scrollX: true,
        dom: 'Blfrtip',
        buttons: ['copy', 'excel', 'csv', 'pdf']
    });
}



// Tabla para agrupar pacientes y cantidad tabla dispensadocliagrupado dispensadomoleculas

function fill_datatable_tabla_agrupado(fechaini = '', fechafin = '', historia = '', eps = '') {
    let tipoVista = $('#tipo_vista').val();

    $.ajax({
        url: "{{route('medcol.dispensado1a')}}",
        method: 'POST',
        data: {
                fechaini, fechafin, historia, eps,
                tipo_vista: tipoVista,
                _token: "{{ csrf_token() }}"
              },
        success: function (response) {
            
            // Guardar datos para exportación
            window.lastAgrupadoData = response.data;
            window.lastAgrupadoColumns = response.dynamic_columns;
            
            // Mostrar botón de exportar totales
            $('#exportarTotales').show();
            
            if (tipoVista === 'tabla') {
                renderDataTableAgrupado(response);
            } else if (tipoVista === 'tarjetas') {
                renderTarjetasAgrupadas(response);
            } else if (tipoVista === 'resumen') {
                renderResumenAgrupado(response);
            }
        }
    });
}



function renderDataTableAgrupado(response) {
    
    $('#contenedor_tabla').show(); // Mostrar tabla
    $('#contenedor_tarjetas').hide(); // Ocultar tarjetas
    
    
    if ($.fn.DataTable.isDataTable('#dispensadocliagrupado')) {
        $('#dispensadocliagrupado').DataTable().destroy();
    }
    $('#dispensadocliagrupado thead').empty();

    let data = response.data;
    let dynamicColumns = response.dynamic_columns;

    let dataTableColumns = [
        { data: 'idusuario', title: 'Documento' },
        { data: 'paciente', title: 'Paciente' },
        { data: 'centroprod', title: 'CentroProduccion' }
    ];

    let $headerRow = $('<tr></tr>');
    $headerRow.append('<th>Documento</th><th>Paciente</th><th>CentroProduccion</th>');

    dynamicColumns.forEach(function (col) {
        dataTableColumns.push({
            data: col.key,
            title: col.name,
            defaultContent: '',
            className: 'compact-cell'
        });
        $headerRow.append('<th>' + col.name + '</th>');
    });

    $('#dispensadocliagrupado thead').append($headerRow);

    $('#dispensadocliagrupado').DataTable({
        data: data,
        lengthMenu: [[25, 50, 100, 500, -1],[25, 50, 100, 500, "Mostrar Todo"]],
        columns: dataTableColumns,
        language: idioma_espanol,
        responsive: false,
        scrollX: true,
        dom: 'Blfrtip',
        buttons: ['copy', 'excel', 'csv', 'pdf']
    });
}

function renderTarjetasAgrupadas(response) {
    
    $('#contenedor_tabla').hide(); // Ocultar tabla
    $('#contenedor_tarjetas').show().html(''); // Mostrar tarjetas y limpiar
    
    
    $('#dispensadocliagrupado_wrapper').hide(); // Oculta tabla
    $('#contenedor_tarjetas').show().html(''); // Muestra tarjetas

    let dynamicColumns = response.dynamic_columns;
    let data = response.data;

    data.forEach(paciente => {
        let tarjeta = `
        <div class="col-md-6 mb-3">
            <div class="card border-info shadow-sm">
                <div class="card-header bg-info text-white">
                    <strong>${paciente.paciente}</strong> - ${paciente.idusuario} (${paciente.centroprod})
                </div>
                <div class="card-body">
        `;

        dynamicColumns.forEach(col => {
            let medicamentos = paciente[col.key] || '';
            tarjeta += `
                <div class="mb-2">
                    <strong>${col.name}:</strong><br>
                    <div style="font-size: 13px; line-height: 1.4;">${medicamentos}</div>
                </div>
            `;
        });

        tarjeta += `
                </div>
            </div>
        </div>`;

        $('#contenedor_tarjetas').append(tarjeta);
    });
}

function renderResumenAgrupado(response) {
    $('#dispensadocliagrupado_wrapper').hide();
    $('#contenedor_tarjetas').show().html('');

    let dynamicColumns = response.dynamic_columns;
    let data = response.data;

    data.forEach(paciente => {
        let tarjeta = `
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-bold">
                    ${paciente.paciente} (${paciente.idusuario})
                    <span class="badge bg-light text-dark float-end">${paciente.centroprod}</span>
                </div>
                <div class="card-body">
                    <div class="timeline timeline-one-side">
        `;

        dynamicColumns.forEach(col => {
            let meds = paciente[col.key] || '';
            let items = meds
                .replace(/<\/?ul[^>]*>/g, '') // Quita <ul>
                .replace(/<li>/g, '')         // Quita <li>
                .replace(/<\/li>/g, '')       // Quita </li>
                .split('<br>')               // Divide si vienen con <br>
                .filter(Boolean);            // Elimina vacíos

            if (items.length === 0) {
                tarjeta += `
                <div class="timeline-block mb-3">
                    <span class="timeline-step">
                        <i class="fas fa-pills text-muted"></i>
                    </span>
                    <div class="timeline-content">
                        <small class="text-muted font-weight-bold">${col.name}</small>
                        <p class="text-sm text-muted mb-0">Sin medicamentos</p>
                    </div>
                </div>`;
            } else {
                items.forEach(med => {
                    tarjeta += `
                    <div class="timeline-block mb-3">
                        <span class="timeline-step">
                            <i class="fas fa-capsules text-info"></i>
                        </span>
                        <div class="timeline-content">
                            <small class="text-muted font-weight-bold">${col.name}</small>
                            <p class="text-sm mt-1 mb-0">${med}</p>
                        </div>
                    </div>`;
                });
            }
        });

        tarjeta += `
                    </div>
                </div>
            </div>
        </div>`;

        $('#contenedor_tarjetas').append(tarjeta);
    });
}





        $('#tipo_vista').change(function () {
            $('#buscar').click(); // Vuelve a ejecutar la búsqueda con el nuevo formato
        });


        // ============================================
        // EXPORTAR SOLO TOTALES A EXCEL
        // ============================================
        $('#exportarTotales').on('click', function() {
            if (!window.lastAgrupadoData || !window.lastAgrupadoColumns) {
                Swal.fire({
                    title: 'Primero debes realizar una búsqueda',
                    icon: 'warning',
                    confirmButtonText: 'Cerrar'
                });
                return;
            }
            
            exportarSoloTotales(window.lastAgrupadoData, window.lastAgrupadoColumns);
        });

        function extractTotal(htmlString) {
            if (!htmlString || htmlString === '') return 0;
            
            // Buscar el patrón "Subtotal: $XX,XXX.XX" o "Subtotal: $XX.XXX,XX"
            const match = htmlString.match(/Subtotal:\s*\$\s*([\d.,]+)/);
            if (match && match[1]) {
                // Convertir formato colombiano (1.234.567,89) a número
                let cleanNumber = match[1];
                // Eliminar puntos de miles
                cleanNumber = cleanNumber.replace(/\./g, '');
                // Reemplazar coma decimal por punto
                cleanNumber = cleanNumber.replace(',', '.');
                return parseFloat(cleanNumber) || 0;
            }
            return 0;
        }

        function exportarSoloTotales(data, dynamicColumns) {
            const exportData = [];
            
            // === HEADERS ===
            const headers = ['Documento', 'Paciente', 'EPS'];
            dynamicColumns.forEach(col => headers.push(col.name));
            headers.push('TOTAL GENERAL'); // Columna de suma total
            exportData.push(headers);
            
            // === PROCESAR CADA FILA ===
            data.forEach(row => {
                const exportRow = [
                    row.idusuario,
                    row.paciente,
                    row.centroprod
                ];
                
                let totalPaciente = 0;
                
                // Agregar solo los totales de cada mes
                dynamicColumns.forEach(col => {
                    const monthKey = col.key;
                    const cellValue = row[monthKey] || '';
                    const total = extractTotal(cellValue);
                    exportRow.push(total);
                    totalPaciente += total;
                });
                
                // Agregar total del paciente
                exportRow.push(totalPaciente);
                
                exportData.push(exportRow);
            });
            
            // === FILA DE TOTALES POR COLUMNA ===
            const totalsRow = ['', 'TOTAL POR MES', ''];
            let granTotal = 0;
            
            dynamicColumns.forEach((col, index) => {
                let monthTotal = 0;
                data.forEach(row => {
                    const cellValue = row[col.key] || '';
                    monthTotal += extractTotal(cellValue);
                });
                totalsRow.push(monthTotal);
                granTotal += monthTotal;
            });
            
            totalsRow.push(granTotal); // Gran total
            exportData.push(totalsRow);
            
            // === CREAR EXCEL ===
            const ws = XLSX.utils.aoa_to_sheet(exportData);
            
            // Formato de columnas
            const colWidths = [
                { wch: 15 }, // Documento
                { wch: 30 }, // Paciente
                { wch: 20 }, // EPS
            ];
            dynamicColumns.forEach(() => colWidths.push({ wch: 18 }));
            colWidths.push({ wch: 20 }); // TOTAL GENERAL
            ws['!cols'] = colWidths;
            
            // Aplicar formato de número a las celdas numéricas
            const range = XLSX.utils.decode_range(ws['!ref']);
            for (let R = 1; R <= range.e.r; R++) { // Empezar desde fila 1 (después de headers)
                for (let C = 3; C <= range.e.c; C++) { // Columnas de meses + total
                    const cellAddress = XLSX.utils.encode_cell({ r: R, c: C });
                    if (ws[cellAddress] && typeof ws[cellAddress].v === 'number') {
                        ws[cellAddress].z = '#,##0.00'; // Formato de número con decimales
                    }
                }
            }
            
            // Crear workbook y descargar
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Totales');
            
            const eps = $('#eps option:selected').text() || 'TODOS';
            const fechaini = $('#fechaini').val() || 'inicio';
            const fechafin = $('#fechafin').val() || 'fin';
            const fileName = `Totales_${eps}_${fechaini}_${fechafin}.xlsx`;
            
            XLSX.writeFile(wb, fileName);
            
            Swal.fire({
                title: 'Excel generado correctamente',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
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