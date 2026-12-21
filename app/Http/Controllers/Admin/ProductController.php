<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images'])->latest();

        if ($search = trim((string) $request->query('q'))) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId = $request->query('category')) {
            $query->where('category_id', $categoryId);
        }

        return view('admin.products.index', [
            'title' => 'Peralatan',
            'products' => $query->paginate(15)->withQueryString(),
            'categories' => Category::orderBy('sort_order')->get(),
            'search' => $search,
            'activeCategory' => $categoryId,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'title' => 'Peralatan baru',
            'product' => null,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'activities' => Activity::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $product = Product::create([
            'name' => $validated['name'],
            'slug' => $this->slugify($validated['name']),
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'specs' => $validated['specs'] ?? [],
            'daily_price' => $validated['daily_price'],
            'total_stock' => $validated['total_stock'],
            'maintenance_stock' => $validated['maintenance_stock'] ?? 0,
            'damaged_stock' => $validated['damaged_stock'] ?? 0,
            'condition_status' => $validated['condition_status'] ?? 'Excellent',
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $product->activities()->sync($validated['activity_ids'] ?? []);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        session()->flash('toast', ['message' => 'Peralatan dibuat', 'type' => 'success']);

        return redirect()->route('admin.products.index');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'title' => 'Ubah peralatan',
            'product' => $product->load('images', 'activities'),
            'categories' => Category::orderBy('sort_order')->get(),
            'activities' => Activity::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        $product->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'specs' => $validated['specs'] ?? [],
            'daily_price' => $validated['daily_price'],
            'total_stock' => $validated['total_stock'],
            'maintenance_stock' => $validated['maintenance_stock'] ?? 0,
            'damaged_stock' => $validated['damaged_stock'] ?? 0,
            'condition_status' => $validated['condition_status'] ?? $product->condition_status,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $product->activities()->sync($validated['activity_ids'] ?? []);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'path' => $path,
                    'sort_order' => $product->images()->count() + $index,
                ]);
            }
        }

        session()->flash('toast', ['message' => 'Peralatan diperbarui', 'type' => 'success']);

        return redirect()->route('admin.products.index');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->bookingItems()->exists()) {
            $product->update(['is_active' => false]);
            session()->flash('toast', ['message' => 'Peralatan dinonaktifkan (punya riwayat sewa)', 'type' => 'info']);

            return redirect()->route('admin.products.index');
        }

        foreach ($product->images()->get() as $image) {
            $this->deleteImageFile($image->path);
        }

        $product->images()->delete();
        $product->activities()->detach();
        $product->delete();

        session()->flash('toast', ['message' => 'Peralatan dihapus', 'type' => 'info']);

        return redirect()->route('admin.products.index');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $this->deleteImageFile($image->path);
        $image->delete();

        session()->flash('toast', ['message' => 'Gambar dihapus', 'type' => 'success']);

        return redirect()->back();
    }

    private function deleteImageFile(string $path): void
    {
        if (
            $path === '' ||
            str_starts_with($path, 'http://') ||
            str_starts_with($path, 'https://') ||
            str_starts_with($path, 'images/')
        ) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $uniqueSlug = $product ? ',' . $product->id : '';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200', 'unique:products,name' . $uniqueSlug],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:4000'],
            'specs' => ['nullable', 'array'],
            'specs.*.label' => ['required_with:specs', 'string', 'max:120'],
            'specs.*.value' => ['required_with:specs', 'string', 'max:300'],
            'daily_price' => ['required', 'numeric', 'min:0'],
            'total_stock' => ['required', 'integer', 'min:1'],
            'maintenance_stock' => ['nullable', 'integer', 'min:0'],
            'damaged_stock' => ['nullable', 'integer', 'min:0'],
            'condition_status' => ['nullable', 'string', 'max:40'],
            'activity_ids' => ['nullable', 'array'],
            'activity_ids.*' => ['exists:activities,id'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($product) {
            $newImageCount = count($request->file('images', []));

            if ($product->images()->count() + $newImageCount > 6) {
                throw ValidationException::withMessages([
                    'images' => 'Total gambar maksimal 6. Hapus gambar lama terlebih dahulu.',
                ]);
            }
        }

        return $validated;
    }

    private function slugify(string $name): string
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));
        $base = $slug;
        $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
