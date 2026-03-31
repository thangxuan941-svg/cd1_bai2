<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductStockRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%' . $search . '%'))
            ->latest('id')
            ->get();

        $summary = [
            'totalProducts' => Product::count(),
            'totalQuantity' => (int) Product::sum('quantity'),
            'lowStock' => Product::whereBetween('quantity', [1, 4])->count(),
            'outOfStock' => Product::where('quantity', 0)->count(),
        ];

        return view('products.index', compact('products', 'summary', 'search'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return redirect()
            ->back()
            ->with('success', 'Thêm sản phẩm thành công.');
    }

    public function updateStock(UpdateProductStockRequest $request, Product $product): RedirectResponse
    {
        $product->update([
            'quantity' => $request->validated('quantity'),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Cập nhật tồn kho thành công.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->back()
            ->with('success', 'Xóa sản phẩm thành công.');
    }
}
