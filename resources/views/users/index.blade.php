@extends('layout.master')

@section('judul', 'Data User')

@section('content')
    <!-- ================= TABLE / DATATABLE PAGE ================= -->
              <!-- Basic Bootstrap Table -->
              <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Daftar Pengguna (User)</h5>
                    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">+ Tambah User Baru</a>
                </div>
                <div class="table-responsive text-nowrap p-4">
                  <table id="myTable" class="table">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Nama Lengkap</th>
                        <th>Alamat Email</th>
                        <th>Tanggal Dibuat</th>
                        <th style="width: 220px; min-width: 220px;">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                            <td class="text-center">
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; justify-content: center; align-items: center; gap: 5px; width: max-content; margin: auto;"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                    
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data user. Silakan tambah data baru.</td>
                        </tr>
                    @endforelse
                </tbody>

                  </table>
                </div>
              </div>
              <div class="card-footer bg-white py-3">
        <!-- Menampilkan Pagination Link -->
        {{ $users->links() }}
    </div>
</div>

@endsection

@push('scripts')
  <script>
    $(document).ready(function(){
      $('#myTable').DataTable({
        
      })
    })
  </script>
@endpush