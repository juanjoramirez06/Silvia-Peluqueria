@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Listado de clientes</h1>
</div>
<hr>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Clientes registrados</h3>
            </div>

            <div class="card-body">
                <table class="table table-striped table-bordered table-hover table-sm">
                    <thead style="background-color: #c0c0c0;">
                        <tr>
                            <th>#</th>
                            <th>Nombre completo</th>
                            <th>Correo</th>
                            <th>Celular</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clientes as $index => $cliente)
                        <tr>
                           <td>{{ $loop->iteration }}</td>
                            <td>{{ $cliente->nombres }} {{ $cliente->apellidos }}</td>
                            <td>{{ $cliente->correo }}</td>
                            <td>{{ $cliente->celular ?? '—' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.clientes.show', $cliente->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.clientes.edit', $cliente->id) }}" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $clientes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection