<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Mahasiswa::all());
    }

    public function store(Request $request): JsonResponse
    {
        $mahasiswa = Mahasiswa::create($request->validate($this->rules()));

        return response()->json($mahasiswa, 201);
    }

    public function show(Mahasiswa $mahasiswa): JsonResponse
    {
        return response()->json($mahasiswa);
    }

    public function update(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $mahasiswa->update($request->validate($this->rules($mahasiswa, $request->isMethod('patch'))));

        return response()->json($mahasiswa->refresh());
    }

    public function destroy(Mahasiswa $mahasiswa): JsonResponse
    {
        $mahasiswa->delete();

        return response()->json(null, 204);
    }

    private function rules(?Mahasiswa $mahasiswa = null, bool $partial = false): array
    {
        $required = $partial ? ['sometimes', 'required'] : ['required'];

        return [
            'nim' => [...$required, 'string', 'max:20', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa)],
            'nama' => [...$required, 'string', 'max:100'],
            'prodi' => [...$required, 'string', 'max:100'],
            'angkatan' => [...$required, 'integer', 'between:1900,2100'],
        ];
    }
}
