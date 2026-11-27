@extends('layouts.app')

@section('content')
<div class="container" data-mahasiswa-crud>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Data Mahasiswa</h1>
            <p class="text-muted mb-0">Kelola data melalui RESTful API mahasiswa.</p>
        </div>
        <span class="badge text-bg-secondary" data-api-status role="status">Memeriksa API...</span>
    </div>

    <div class="alert d-none" data-feedback role="alert"></div>

    <div class="card mb-4">
        <div class="card-header" data-form-title>Tambah Mahasiswa</div>
        <div class="card-body">
            <form data-mahasiswa-form>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input id="nim" name="nim" class="form-control" maxlength="20" required>
                    </div>
                    <div class="col-md-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input id="nama" name="nama" class="form-control" maxlength="100" required>
                    </div>
                    <div class="col-md-3">
                        <label for="prodi" class="form-label">Program Studi</label>
                        <input id="prodi" name="prodi" class="form-control" maxlength="100" required>
                    </div>
                    <div class="col-md-3">
                        <label for="angkatan" class="form-label">Angkatan</label>
                        <input id="angkatan" name="angkatan" type="number" min="1900" max="2100" class="form-control" required>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary" data-submit disabled>Simpan</button>
                    <button type="button" class="btn btn-outline-secondary d-none" data-cancel>Batalkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Daftar Mahasiswa</div>
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody data-mahasiswa-list>
                    <tr><td colspan="5" class="text-center text-muted py-4">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
