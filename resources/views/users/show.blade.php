@extends('layout.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Detail Pengguna</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="140">ID User</th>
                        <td>: {{ $user->id }}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>: {{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: {{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Didaftarkan Pada</th>
                        <td>: {{ $user->created_at->translatedFormat('d F Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diubah</th>
                        <td>: {{ $user->updated_at->translatedFormat('d F Y H:i:s') }}</td>
                    </tr>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between">
                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit User Ini</a>
            </div>
        </div>
    </div>
</div>
@endsection
