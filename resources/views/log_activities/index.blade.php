@extends('layout.master')

@section('title', 'Log Activity')

@section('content')


<div class="container mb-5">
    <!-- @if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Sukses!</strong> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold text-dark">Riwayat Activity & Login System</h5>

            <form action="{{ route('log_activities.clear') }}" method="POST"
                onsubmit="return confirm('Apakah Anda yakin ingin menghapus SELURUH riwayat log?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Bersihkan All
                    Log</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="logTable" class="table table-striped table-hover align-middle w-100">
                    <thead class="table-dark">
                        <tr>
                            <th width="40">No</th>
                            <th>Pengguna</th>
                            <th>Aktivitas (Subject)</th>
                            <th>URL & Method</th>
                            <th>Alamat IP</th>
                            <th>Browser / Agent</th>
                            <th>Waktu Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $index => $log)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($log->user)
                                <span class="fw-semibold text-primary">{{ $log->user->name }}</span><br>
                                <small class="text-muted">{{ $log->user->email}}</small>
                                @else
                                <span class="badge bg-secondary">Tamu / Guest</span>
                                @endif
                            </td>
                            <td>
                                @if(str_contains($log->subject, 'Berhasil'))
                                <span class="badge bg-success">{{ $log->subject }}</span>
                                @elseif(str_contains($log->subject, 'Gagal'))
                                <span class="badge bg-danger">{{ $log->subject}}</span>
                                @else
                                <span class="badge bg-info text-dark">{{ $log->subject }}</span>
                                @endif
                            </td>
                            <td>
                                <small><span class="badge bg-outline-dark border">{{ $log->method }}</span> {{ $log->url }}</small>

                            </td>
                            <td><span class="badge bg-dark">{{ $log->ip_address}}</span></td>
                            <td><small class="text-muted">{{ Str::limit($log->agent, 40) }}</small></td>
                            <td><small class="fw-bold">{{ $log->created_at->format('d M Y H:i:s') }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#logTable').DataTable({
            "order": [
                [6, "desc"]
            ], // Urutkan berdasarkan waktu paling baru
            "language": {
                "sSearch": "Cari Log:",
                "sLengthMenu": "Tampilkan _MENU_ log",
                "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ log"
            }
        });
    });
</script>

@endsection