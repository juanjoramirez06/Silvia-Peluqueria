@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1 class="text-gold fw-bold">Panel principal</h1>
            <hr class="border-gold">
        </div>
    </div>

    <div class="row">
        {{-- Usuarios --}}
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="small-box" style="background-color: #2d2d2d; color: #f1c40f; border: 1px solid #f1c40f;">
                <div class="inner">
                    <h3>{{ $total_usuarios }}</h3>
                    <p>Usuarios</p>
                </div>
                <div class="icon text-gold">
                    <i class="bi bi-person-badge fs-1"></i>
                </div>
                <a href="{{ url('admin/usuarios') }}" class="small-box-footer fw-bold text-gold">
                    Más información <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- Clientes --}}
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="small-box" style="background-color: #1e1e1e; color: #f1c40f; border: 1px solid #f1c40f;">
                <div class="inner">
                    <h3>{{ $total_clientes }}</h3>
                    <p>Clientes</p>
                </div>
                <div class="icon text-gold">
                    <i class="bi bi-people-fill fs-1"></i>
                </div>
                <a href="{{ url('admin/clientes') }}" class="small-box-footer fw-bold text-gold">
                    Ver clientes <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- Horarios --}}
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="small-box" style="background-color: #3a3a3a; color: #f1c40f; border: 1px solid #f1c40f;">
                <div class="inner">
                    <h3>{{ $total_horarios }}</h3>
                    <p>Horarios registrados</p>
                </div>
                <div class="icon text-gold">
                    <i class="bi bi-clock-history fs-1"></i>
                </div>
                <a href="{{ url('admin/horarios') }}" class="small-box-footer fw-bold text-gold">
                    Ver horarios <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>

        {{-- Citas --}}
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="small-box" style="background-color: #000; color: #f1c40f; border: 1px solid #f1c40f;">
                <div class="inner">
                    <h3>{{ $total_citas }}</h3>
                    <p>Citas agendadas</p>
                </div>
                <div class="icon text-gold">
                    <i class="bi bi-calendar-check fs-1"></i>
                </div>
                <a href="{{ url('admin/citas') }}" class="small-box-footer fw-bold text-gold">
                    Ver citas <i class="bi bi-arrow-right-circle ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Estilos personalizados --}}
<style>
.text-gold {
    color: #f1c40f !important;
}
.border-gold {
    border-color: #f1c40f !important;
}
.small-box {
    transition: all 0.3s ease;
}
.small-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 15px rgba(241, 196, 15, 0.4);
}
</style>
@endsection
