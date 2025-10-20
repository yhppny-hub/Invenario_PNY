@extends('layouts.master')

@section('title', 'Detalle del producto')

@section('content')
<div class="glassify-page">
  <div class="container-xxl p-3 glassify-shell">

    {{-- Encabezado --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-eye fs-5 text-primary"></i>
        <h2 class="h5 mb-0">Detalle del producto</h2>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Productos</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $product->description }}</li>
        </ol>
      </nav>
    </div>

    {{-- Tarjeta principal --}}
    <div class="card shadow-sm border-0">
      <div class="card-header brand d-flex align-items-center justify-content-between text-white">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-box-seam"></i>
          <span class="fw-semibold">Información del producto</span>
        </div>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-light btn-sm">
          <i class="bi bi-pencil-square me-1"></i> Editar
        </a>
      </div>

      <div class="card-body py-4">
        <div class="row g-3">
          {{-- Código --}}
          <div class="col-md-3">
            <div class="info-box">
              <div class="info-label text-muted small">Código</div>
              <div class="info-value fw-semibold">
                <span class="badge bg-light border text-dark px-3 py-2">{{ $product->code }}</span>
              </div>
            </div>
          </div>

          {{-- Stock --}}
          <div class="col-md-3">
            <div class="info-box">
              <div class="info-label text-muted small">Stock</div>
              <div class="info-value fw-semibold">
                @if($product->stock > 0)
                  <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                    <i class="bi bi-check2 me-1"></i>{{ $product->stock }}
                  </span>
                @else
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                    <i class="bi bi-exclamation-octagon me-1"></i> {{ $product->stock }}
                  </span>
                @endif
              </div>
            </div>
          </div>

          {{-- Fecha --}}
          <div class="col-md-3">
            <div class="info-box">
              <div class="info-label text-muted small">Fecha de acta</div>
              <div class="info-value fw-semibold">
                <i class="bi bi-calendar3 me-1 text-primary"></i>
                {{ \Carbon\Carbon::parse($product->date_products)->format('Y-m-d') }}
              </div>
            </div>
          </div>

          {{-- Almacén --}}
          <div class="col-md-3">
            <div class="info-box">
              <div class="info-label text-muted small">Almacén</div>
              <div class="info-value fw-semibold">
                <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2">
                  <i class="bi bi-building me-1"></i> {{ $product->warehouse }}
                </span>
              </div>
            </div>
          </div>

          {{-- Descripción --}}
          <div class="col-12 mt-3">
            <div class="info-box">
              <div class="info-label text-muted small">Descripción</div>
              <div class="info-value fw-semibold fs-6">
                <i class="bi bi-card-text text-secondary me-1"></i>
                {{ $product->description }}
              </div>
            </div>
          </div>

          {{-- Categoría y Unidad --}}
          <div class="col-md-6 mt-3">
            <div class="info-box">
              <div class="info-label text-muted small">Categoría</div>
              <div class="info-value fw-semibold">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                  <i class="bi bi-tags me-1"></i> {{ $product->categories }}
                </span>
              </div>
            </div>
          </div>
          <div class="col-md-6 mt-3">
            <div class="info-box">
              <div class="info-label text-muted small">Unidad de medida</div>
              <div class="info-value fw-semibold">
                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">
                  <i class="bi bi-rulers me-1"></i> {{ $product->extent }}
                </span>
              </div>
            </div>
          </div>

          {{-- Estado dinámico --}}
          <div class="col-12 mt-4">
            <div class="text-center">
              @if($product->stock > 0)
                <i class="bi bi-box-seam text-success fs-1 d-block mb-2"></i>
                <span class="fw-semibold text-success">Producto disponible</span>
              @else
                <i class="bi bi-x-octagon text-danger fs-1 d-block mb-2"></i>
                <span class="fw-semibold text-danger">Producto agotado</span>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="card-footer bg-light d-flex justify-content-between">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i> Volver
        </a>

        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar este producto definitivamente?');">
          @csrf
          @method('DELETE')
          <button class="btn btn-danger">
            <i class="bi bi-trash me-1"></i> Eliminar
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Estilos locales para uniformar con el resto del panel --}}
<style>
  .brand {
    background: linear-gradient(90deg, #2f55d4 0%, #6a11cb 100%);
  }
  .info-box {
    background: rgba(255,255,255,.3);
    border-radius: 12px;
    padding: 10px 14px;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.2);
  }
  .info-label { font-size: 0.85rem; }
  .info-value { font-size: 1rem; }
</style>
@endsection
