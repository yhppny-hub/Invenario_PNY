@extends('layouts.master')

@section('content')
    {{-- ====== MENSAJES FLASH ====== --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    {{-- ====== HEADER + BREADCRUMB ====== --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-box-seam fs-5 text-primary"></i>
            <h2 class="h5 mb-0">Productos</h2>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Productos</a></li>
                <li class="breadcrumb-item active" aria-current="page">Listado</li>
            </ol>
        </nav>
    </div>

    {{-- ====== KPI (opcional) ====== --}}
    @if (!empty($stats))
        <div class="row g-3 mb-2">
            <div class="col-12 col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">Total productos</div>
                            <div class="h4 mb-0">{{ number_format($stats['total'] ?? 0) }}</div>
                        </div>
                        <i class="bi bi-collection fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">En stock (&gt; 0)</div>
                            <div class="h4 mb-0">{{ number_format($stats['in_stock'] ?? 0) }}</div>
                        </div>
                        <i class="bi bi-check2-circle fs-2 text-success"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">Agotados (= 0)</div>
                            <div class="h4 mb-0">{{ number_format($stats['out_stock'] ?? 0) }}</div>
                        </div>
                        <i class="bi bi-exclamation-octagon fs-2 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ====== FILTROS (panel existente, sin cambios) ====== --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label small text-muted">Buscar</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="Código o descripción…">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted">Categoría</label>
                    <select name="category" class="form-select">
                        <option value="">Todas</option>
                        @foreach ($categories ?? [] as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                                {{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted">Almacén</label>
                    <select name="warehouse" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($warehouses ?? [] as $wh)
                            <option value="{{ $wh }}" {{ request('warehouse') === $wh ? 'selected' : '' }}>
                                {{ $wh }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted">Ordenar por</label>
                    <select name="sort" class="form-select">
                        @php $sort = request('sort','date_products'); @endphp
                        <option value="date_products" {{ $sort === 'date_products' ? 'selected' : '' }}>Fecha</option>
                        <option value="code" {{ $sort === 'code' ? 'selected' : '' }}>Código</option>
                        <option value="description" {{ $sort === 'description' ? 'selected' : '' }}>Descripción</option>
                        <option value="stock" {{ $sort === 'stock' ? 'selected' : '' }}>Stock</option>
                        <option value="categories" {{ $sort === 'categories' ? 'selected' : '' }}>Categoría</option>
                        <option value="warehouse" {{ $sort === 'warehouse' ? 'selected' : '' }}>Almacén</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted">Dirección</label>
                    <select name="dir" class="form-select">
                        @php $dir = request('dir','desc'); @endphp
                        <option value="asc" {{ $dir === 'asc' ? 'selected' : '' }}>Asc</option>
                        <option value="desc" {{ $dir === 'desc' ? 'selected' : '' }}>Desc</option>
                    </select>
                </div>

                {{-- ... HEADER + BREADCRUMB se queda igual --}}

                {{-- ====== FILTROS (panel existente, sin cambios) ====== --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">

                            {{-- ... tus campos de filtros tal cual --}}

                            <div class="col-12 d-flex gap-2 justify-content-between mt-2">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i> Filtrar</button>
                                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Limpiar
                                    </a>
                                </div>

                                <div class="d-flex gap-2">
                                    {{-- ✅ Exportar Excel conservando filtros --}}
                                    <a href="{{ route('products.export', request()->query()) }}"
                                        class="btn btn-outline-success">
                                        <i class="bi bi-file-earmark-excel"></i> Exportar Excel
                                    </a>

                                    <a href="{{ route('products.create') }}" class="btn btn-success">
                                        <i class="bi bi-plus-circle me-1"></i> Nuevo
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- ====== TABLA ====== --}}
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light position-sticky" style="top:0; z-index:1;">
                    <tr>
                        <th style="width:110px">Código</th>
                        <th>Descripción</th>
                        <th class="text-end" style="width:120px">Stock</th>
                        <th style="width:120px">Unidad</th>
                        <th style="width:160px">Categoría</th>
                        <th style="width:160px">Almacén</th>
                        <th style="width:140px">Fecha</th>
                        <th class="text-end" style="width:150px">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                        <tr class="align-middle">
                            <td class="fw-semibold">
                                <span class="badge rounded-pill bg-light border text-dark">{{ $p->code }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $p->description }}</div>
                                <div class="text-muted small">#{{ $p->id }}</div>
                            </td>
                            <td class="text-end">
                                @if ($p->stock > 0)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-check2 me-1"></i>{{ $p->stock }}
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        <i class="bi bi-exclamation-octagon me-1"></i>{{ $p->stock }}
                                    </span>
                                @endif
                            </td>
                            <td><span
                                    class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">{{ $p->extent }}</span>
                            </td>
                            <td><span
                                    class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $p->categories }}</span>
                            </td>
                            <td><span
                                    class="badge bg-info-subtle text-info border border-info-subtle">{{ $p->warehouse ?? '—' }}</span>
                            </td>
                            <td>
                                <span class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ \Illuminate\Support\Str::of(optional($p->date_products)->format('Y-m-d') ?? $p->date_products)->toString() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('products.show', $p) }}" class="btn btn-sm btn-outline-primary"
                                        title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-secondary"
                                        title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    {{-- 🔴 Eliminar directo sin modal (form por fila) --}}
                                    <form method="POST" action="{{ route('products.destroy', $p) }}"
                                        class="d-inline delete-form">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-btn"
                                            data-name="{{ $p->description }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="text-center py-5">
                                    <div class="mb-2"><i class="bi bi-inboxes fs-1 text-muted"></i></div>
                                    <h6 class="text-muted">No hay productos que coincidan con tu búsqueda.</h6>
                                    <div class="mt-2">
                                        <a href="{{ route('products.create') }}" class="btn btn-success btn-sm">
                                            <i class="bi bi-plus-circle me-1"></i> Crear producto
                                        </a>
                                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Limpiar filtros
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="text-muted small">
                        Mostrando {{ $products->firstItem() }}–{{ $products->lastItem() }} de {{ $products->total() }}
                    </div>
                    <div>
                        {{ $products->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- ====== SCRIPT: eliminar directo con confirm() ====== --}}
    <script>
        (function() {
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.delete-btn');
                if (!btn) return;

                const form = btn.closest('.delete-form');
                if (!form) return;

                const name = btn.getAttribute('data-name') || 'este producto';
                if (confirm('¿Eliminar definitivamente "' + name + '"?')) {
                    form.submit(); // POST con _method=DELETE
                }
            }, {
                passive: true
            });
        })();
    </script>
@endsection
