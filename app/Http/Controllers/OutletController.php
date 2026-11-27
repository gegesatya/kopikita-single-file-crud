<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutletController extends Controller
{
    protected function validateOutlet(Request $request, ?Outlet $outlet = null): array
    {
        return $request->validate([
            'code'    => ['required', 'string', 'max:20', Rule::unique('outlets', 'code')->ignore($outlet?->id)],
            'name'    => 'required|string|max:255',
            'city'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ], [
            'code.required' => 'Kode cabang wajib diisi.',
            'code.unique'   => 'Kode cabang ini sudah terdaftar.',
            'name.required' => 'Nama cabang outlet wajib diisi.',
            'city.required' => 'Kota lokasi cabang wajib diisi.',
        ]);
    }

    public function index()
    {
        $outlets = Outlet::withCount('menus')->latest()->paginate(10);
        return view('outlets.index', compact('outlets'));
    }

    public function store(Request $request)
    {
        Outlet::create($this->validateOutlet($request));
        return redirect()->route('outlets.index')->with('success', 'Cabang outlet berhasil ditambahkan!');
    }

    public function update(Request $request, Outlet $outlet)
    {
        $outlet->update($this->validateOutlet($request, $outlet));
        return redirect()->route('outlets.index')->with('success', 'Data cabang outlet berhasil diperbarui!');
    }

    public function destroy(Outlet $outlet)
    {
        $outlet->delete();
        return redirect()->route('outlets.index')->with('success', 'Cabang outlet berhasil dihapus!');
    }
}
