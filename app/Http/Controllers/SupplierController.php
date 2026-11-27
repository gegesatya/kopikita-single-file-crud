<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    protected function validateSupplier(Request $request): array
    {
        return $request->validate([
            'name'      => 'required|string|max:255',
            'specialty' => 'required|string|max:100',
            'email'     => 'nullable|email|max:255',
            'phone'     => 'nullable|string|max:30',
            'address'   => 'nullable|string',
        ], [
            'name.required'      => 'Nama pemasok wajib diisi.',
            'specialty.required' => 'Spesialisasi bahan wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
        ]);
    }

    public function index()
    {
        $suppliers = Supplier::withCount('menus')->latest()->paginate(10);
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        Supplier::create($this->validateSupplier($request));
        return redirect()->route('suppliers.index')->with('success', 'Pemasok bahan berhasil ditambahkan!');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validateSupplier($request));
        return redirect()->route('suppliers.index')->with('success', 'Data pemasok berhasil diperbarui!');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Pemasok berhasil dihapus!');
    }
}
