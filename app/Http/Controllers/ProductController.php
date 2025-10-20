<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index(Request $r)
    {
        $q = Product::query();

        if ($r->filled('q')) {
            $kw = $r->q;
            $q->where(function ($qq) use ($kw) {
                $qq->where('description', 'like', "%$kw%")
                    ->orWhere('code', 'like', "%$kw%");
            });
        }
        if ($r->filled('category'))  $q->where('categories', $r->category);
        if ($r->filled('warehouse')) $q->where('warehouse',  $r->warehouse);

        $sort = $r->get('sort', 'date_products');
        $dir  = $r->get('dir', 'desc');
        $allowed = ['date_products', 'code', 'description', 'stock', 'categories', 'warehouse'];
        if (!in_array($sort, $allowed)) $sort = 'date_products';
        if (!in_array($dir, ['asc', 'desc'])) $dir = 'desc';
        $q->orderBy($sort, $dir);

        $products   = $q->paginate(12)->withQueryString();
        $categories = Product::select('categories')->distinct()->pluck('categories')->filter()->values();
        $warehouses = Product::select('warehouse')->distinct()->pluck('warehouse')->filter()->values();

        $stats = [
            'total'     => Product::count(),
            'in_stock'  => Product::where('stock', '>', 0)->count(),
            'out_stock' => Product::where('stock', 0)->count(),
        ];

        // Ajusta el nombre de la vista si la tuya difiere
        return view('productos.lista', compact('products', 'categories', 'warehouses', 'stats'));
    }

    public function show(Product $product)
    {
        return view('productos.show', compact('product'));
    }

    public function create()
    {
        $nextCode = ((int) Product::max('code')) + 1;
        return view('productos.productos', compact('nextCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'          => ['required', 'integer', 'min:1', 'unique:products,code'],
            'description'   => ['required', 'string', 'min:3'],
            'stock'         => ['required', 'integer', 'min:0'],
            'categories'    => ['required', 'string', 'max:191'],
            'extent'        => ['required', 'string', 'max:50'],
            'warehouse'     => ['required', 'string', 'max:100'],
            'date_products' => ['required', 'date'],
        ]);

        Product::create($validated);

        return redirect()->route('products.create')->with('success', 'Producto agregado correctamente.');
    }

    public function edit(Product $p)
    {
        $nextCode = Product::max('code') ? Product::max('code') + 1 : 1;
        return view('productos.edit', ['product' => $p, 'nextCode' => $nextCode]);
    }

    public function update(Request $request, Product $p)
    {
        $data = $request->validate([
            'code'          => ['required', 'integer', 'min:1', Rule::unique('products', 'code')->ignore($p->id)],
            'stock'         => ['required', 'integer', 'min:0'],
            'date_products' => ['required', 'date'],
            'description'   => ['required', 'string', 'max:255'],
            'categories'    => ['required', 'string', 'max:100'],
            'extent'        => ['required', 'string', 'max:100'],
            'warehouse'     => ['required', 'string', 'max:100'],
        ]);

        $data['description'] = Str::of($data['description'])->trim()->squish()->upper('es_CO');

        $p->update($data);

        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $p)
    {
        // Si quieres permitir borrar siempre, deja así.
        // Si quieres bloquear con stock > 0, descomenta estas 3 líneas:
        if ((int) $p->stock > 0) {
            return back()->with('error', 'No puedes eliminar un producto con stock mayor que 0.');
        }

        try {
            $p->delete();
            return redirect()->route('products.index')->with('success', 'Producto eliminado correctamente.');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'No se puede eliminar porque está siendo usado en otros registros.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Ocurrió un error al eliminar el producto.');
        }
    }


    // ===== Servicios AJAX para el código =====
    public function checkCode(Request $request)
    {
        $code = $request->query('code');
        if (!is_numeric($code) || (int)$code < 1) {
            return response()->json(['exists' => false, 'valid' => false]);
        }
        $exists = Product::where('code', (int)$code)->exists();
        return response()->json(['exists' => $exists, 'valid' => true]);
    }

    public function nextCode()
    {
        $next = ((int) Product::max('code')) + 1;
        return response()->json(['next' => $next]);
    }
    // ===== Exportar productos =====
    public function export(Request $request)
    {
        // Simplemente pasamos los filtros tal cual (si no hay, exporta todo)
        return Excel::download(new ProductsExport($request->all()), 'productos.xlsx');
    }
}
