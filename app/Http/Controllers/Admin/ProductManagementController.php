<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\AccountData;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductManagementController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')->withCount('images', 'accountData', 'availableAccounts')->paginate(15);
        return view('pages.admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        return view('pages.admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'specifications' => 'nullable|json',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'category_id' => 'nullable|exists:categories,id',
            'accounts' => 'nullable|array',
            'accounts.*.email' => 'required_with:accounts|email|max:255',
            'accounts.*.password' => 'required_with:accounts|string',
            'accounts.*.additional_info' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            $product = Product::create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'specifications' => $validated['specifications'] ?? null,
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'status' => $validated['status'],
                'category_id' => $validated['category_id'] ?? null,
            ]);

            // Save account data if provided
            $accountCount = 0;
            if (!empty($request->accounts)) {
    foreach ($request->accounts as $account) {
        if (!empty($account['email']) && !empty($account['password'])) {
            $product->accountData()->create([
                'email'           => $account['email'],
                'password'        => $account['password'],
                'additional_info' => $account['additional_info'] ?? null,
                'is_sold'         => false,
                'delivery_status' => 'pending', // ← TAMBAH BARIS INI (Bug 3)
            ]);
            $accountCount++;
        }
    }
                // Auto-update stock based on actual accounts
                if ($accountCount > 0) {
                    $product->update(['stock' => $product->availableAccounts()->count()]);
                }
            }

            // Upload images if provided
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('products/' . $product->id, 'public');
                    $isPrimary = $index === 0;
                    $product->images()->create([
                        'image_path' => $path,
                        'order' => $index + 1,
                        'is_primary' => $isPrimary,
                    ]);
                }
            }

            $msg = 'Produk berhasil dibuat!';
            if ($accountCount > 0) {
                $msg .= " {$accountCount} data akun ditambahkan.";
            }

            return redirect()
                ->route('admin.products.edit', $product)
                ->with('success', $msg);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal membuat produk: ' . $e->getMessage());
        }
    }

    public function edit(Product $product): View
    {
        $product->load('images', 'accountData');
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        return view('pages.admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'specifications' => 'nullable|json',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        try {
            $product->update($validated);

            return redirect()
                ->route('admin.products.edit', $product)
                ->with('success', 'Produk berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }

            $product->delete();

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Produk berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    public function uploadImages(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            $count = 0;
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('products/' . $product->id, 'public');
                    $isPrimary = $product->images()->count() === 0 && $index === 0;

                    $product->images()->create([
                        'image_path' => $path,
                        'order' => $product->images()->count() + 1,
                        'is_primary' => $isPrimary,
                    ]);
                    $count++;
                }
            }

            return redirect()
                ->route('admin.products.edit', $product)
                ->with('success', $count . ' gambar berhasil diupload!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload gambar: ' . $e->getMessage());
        }
    }

    public function deleteImage(ProductImage $image): RedirectResponse
    {
        try {
            $product = $image->product;
            Storage::disk('public')->delete($image->image_path);

            $wasPrimary = $image->is_primary;
            $image->delete();

            if ($wasPrimary && $product->images()->exists()) {
                $product->images()->first()->update(['is_primary' => true]);
            }

            return redirect()
                ->route('admin.products.edit', $product)
                ->with('success', 'Gambar berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus gambar: ' . $e->getMessage());
        }
    }

       public function addAccountData(Request $request, Product $product): RedirectResponse
    {
        try {
            $accountCount = 0;

            // FORMAT 1: Array (accounts[0][email], accounts[0][password])
                if ($request->has('accounts') && is_array($request->accounts)) {
        foreach ($request->accounts as $account) {
            if (!empty($account['email']) && !empty($account['password'])) {
                $product->accountData()->create([
                    'email'           => $account['email'],
                    'password'        => $account['password'],
                    'additional_info' => $account['additional_info'] ?? null,
                    'is_sold'         => false,
                    'delivery_status' => 'pending', // ← TAMBAH BARIS INI (Bug 3)
                ]);
                $accountCount++;
            }
        }
    }

           // FORMAT 2: Flat (email, password) — langsung dari input biasa
        elseif ($request->has('email') && $request->has('password')) {
            $request->validate([
                'email'           => 'required|string|max:255',
                'password'        => 'required|string',
                'additional_info' => 'nullable|string',
            ]);

            $product->accountData()->create([
                'email'           => $request->email,
                'password'        => $request->password,
                'additional_info' => $request->additional_info,
                'is_sold'         => false,
                'delivery_status' => 'pending', 
            ]);
            $accountCount = 1;

            }
            else {
                return back()->with('error', 'Tidak ada data akun yang dikirim.');
            }

            // Auto-update stock
            $product->update(['stock' => $product->availableAccounts()->count()]);

            return redirect()
                ->route('admin.products.edit', $product)
                ->with('success', "{$accountCount} data akun berhasil ditambahkan!");
        } catch (\Exception $e) {
            Log::error('addAccountData failed', ['error' => $e->getMessage(), 'input' => $request->all()]);
            return back()->with('error', 'Gagal menambahkan data akun: ' . $e->getMessage());
        }
    }

    public function deleteAccountData(AccountData $account): RedirectResponse
    {
        try {
            $product = $account->product;
            $account->delete();

            // Auto-update stock
            $product->update(['stock' => $product->availableAccounts()->count()]);

            return redirect()
                ->route('admin.products.edit', $product)
                ->with('success', 'Data akun berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data akun: ' . $e->getMessage());
        }
    }
}