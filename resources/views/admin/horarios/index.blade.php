@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Listado de horarios</h1>
</div>
<hr>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Horarios registrados</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.horarios.create') }}" class="btn btn-primary">Registrar nuevo</a>
                </div>
            </div>

            <div class="card-body">
                <table id="example1" class="table table-striped table-bordered table-hover table-sm">
                    <thead style="background-color: #c0c0c0;">
                        <tr>
                            <th>#</th>
                            <th>Estilista</th>
                            <th>Día de atención</th>
                            <th>Hora inicio</th>
                            <th>Hora final</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $contador = 1; @endphp
                        @foreach($horarios as $horario)
                        <tr>
                            <td>{{ $contador++ }}</td>
                            <td>{{ $horario->usuario->name }}</td>
                            <td>{{ ucfirst($horario->dia) }}</td>
                            <td>{{ $horario->hora_inicio }}</td>
                            <td>{{ $horario->hora_fin }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.horarios.show', $horario->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.horarios.edit', $horario->id) }}" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.horarios.destroy', $horario->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este horario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <script>
                    $(function () {
                        $("#example1").DataTable({
                            pageLength: 10,
                            language: {
                                emptyTable: "No hay información",
                                info: "Mostrando _START_ a _END_ de _TOTAL_ Horarios",
                                infoEmpty: "Mostrando 0 a 0 de 0 Horarios",
                                infoFiltered: "(Filtrado de _MAX_ total Horarios)",
                                lengthMenu: "Mostrar _MENU_ Horarios",
                                loadingRecords: "Cargando...",
                                processing: "Procesando...",
                                search: "Buscador:",
                                zeroRecords: "Sin resultados encontrados",
                                paginate: {
                                    first: "Primero",
                                    last: "Último",
                                    next: "Siguiente",
                                    previous: "Anterior"
                                }
                            },
                            responsive: true,
                            lengthChange: true,
                            autoWidth: false,
                            buttons: [
                                {
                                    extend: 'collection',
                                    text: 'Reportes',
                                    orientation: 'landscape',
                                    buttons: ['copy', 'pdf', 'csv', 'excel', 'print']
                                },
                                {
                                    extend: 'colvis',
                                    text: 'Visor de columnas',
                                    collectionLayout: 'fixed three-column'
                                }
                            ]
                        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                    });
                </script>
            </div>
        </div>
    </div>
</div>

<br>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Calendario de atención de estilistas</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover table-sm table-bordered text-center" style="font-size: 15px;">
                    <thead>
                        <tr>
                            <th>Hora</th>
                            <th>Lunes</th>
                            <th>Martes</th>
                            <th>Miércoles</th>
                            <th>Jueves</th>
                            <th>Viernes</th>
                            <th>Sábado</th>
                            <th>Domingo</th>
                        </tr>
                    </thead>
<tbody>
    @php
        $horas = ['08:00 - 09:00', '09:00 - 10:00', '10:00 - 11:00', '11:00 - 12:00', '12:00 - 13:00', '13:00 - 14:00', '14:00 - 15:00', '15:00 - 16:00', '16:00 - 17:00', '17:00 - 18:00', '18:00 - 19:00', '19:00 - 20:00', '20:00 - 21:00'];
        $diasSemana = ['LUNES', 'MARTES', 'MIERCOLES', 'JUEVES', 'VIERNES', 'SABADO', 'DOMINGO'];
    @endphp
    @foreach($horas as $bloque)
        @php
            list($hora_inicio, $hora_fin) = explode(' - ', $bloque);
        @endphp
        <tr>
            <td>{{ $bloque }}</td>
            @foreach($diasSemana as $dia)
                @php
                    $nombres = [];
                    foreach($horarios as $horario){
                        if (
                            strtoupper($horario->dia) == $dia &&
                            strtotime($hora_inicio) >= strtotime($horario->hora_inicio) &&
                            strtotime($hora_inicio) < strtotime($horario->hora_fin)
                        ) {
                            $nombres[] = $horario->usuario->name;
                        }
                    }
                    $nombre = implode('<br>', $nombres);
                @endphp
                <td style="white-space: normal;">{!! $nombre !!}</td>
            @endforeach
        </tr>
    @endforeach
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection