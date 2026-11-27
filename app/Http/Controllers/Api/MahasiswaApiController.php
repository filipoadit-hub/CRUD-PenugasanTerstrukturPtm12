<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaApiController extends Controller
{
    public function index()
    {
        return response()->json(Mahasiswa::latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswas,nim'],
            'nama' => ['required', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:100'],
            'angkatan' => ['required', 'integer', 'between:1900,2100'],
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json($mahasiswa, 201);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return response()->json($mahasiswa);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $required = $request->isMethod('put') ? ['required'] : ['sometimes', 'required'];

        $validated = $request->validate([
            'nim' => array_merge($required, ['string', 'max:20', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)]),
            'nama' => array_merge($required, ['string', 'max:100']),
            'prodi' => array_merge($required, ['string', 'max:100']),
            'angkatan' => array_merge($required, ['integer', 'between:1900,2100']),
        ]);

        $mahasiswa->update($validated);

        return response()->json($mahasiswa);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->noContent();
    }
}