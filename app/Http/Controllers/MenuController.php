<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Outlet;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    protected function validateMenu(Request $request, ?Menu $menu = null): array
    {
        return $request->validate([
            'outlet_id'    => 'required|exists:outlets,id',
            'supplier_id'  => 'required|exists:suppliers,id',
            'code'         => ['required', 'string', 'max:30', Rule::unique('menus', 'code')->ignore($menu?->id)],
            'name'         => 'required|string|max:255',
            'type'         => ['required', Rule::in(array_keys(Menu::TYPES))],
            'price'        => 'required|integer|min:0',
            'stock'        => 'required|integer|min:0',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
            'description'  => 'nullable|string',
        ], [
            'outlet_id.required'   => 'Silakan pilih cabang outlet.',
            'outlet_id.exists'     => 'Cabang outlet yang dipilih tidak valid.',
            'supplier_id.required' => 'Silakan pilih pemasok bahan utama.',
            'supplier_id.exists'   => 'Pemasok bahan yang dipilih tidak valid.',
            'code.required'        => 'Kode menu wajib diisi.',
            'code.unique'          => 'Kode menu ini sudah dipakai pada hidangan lain.',
            'name.required'        => 'Nama hidangan wajib diisi.',
            'type.required'        => 'Silakan pilih jenis hidangan.',
            'price.required'       => 'Harga jual wajib diisi.',
            'price.min'            => 'Harga jual tidak boleh negatif.',
            'stock.required'       => 'Stok porsi harian wajib diisi.',
            'stock.min'            => 'Stok porsi tidak boleh negatif.',
            'image.image'          => 'File yang diunggah harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'            => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    public function index(Request $request)
    {
        $query = Menu::with(['outlet', 'supplier'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('outlet_id')) {
            $query->where('outlet_id', $request->input('outlet_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $menus     = $query->paginate(10)->withQueryString();
        $outlets   = Outlet::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $types     = Menu::TYPES;

        return view('menus.index', compact('menus', 'outlets', 'suppliers', 'types'));
    }

    public function store(Request $request)
    {
        $data = $this->validateMenu($request);
        unset($data['remove_image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()->route('menus.index')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validateMenu($request, $menu);
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if ($request->hasFile('image')) {
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menus', 'public');
        } elseif ($removeImage && $menu->image) {
            if (Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = null;
        }

        $menu->update($data);

        return redirect()->route('menus.index')->with('success', 'Data menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus!');
    }
}
