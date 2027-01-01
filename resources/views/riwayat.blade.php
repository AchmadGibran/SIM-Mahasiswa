@extends('layouts.app')
@section('title', 'Riwayat Aktivitas')
@section('page-title', 'Riwayat Aktivitas')
@section('content')
<div class="card"><div class="card-body">
    <p class="text-muted small">Jejak audit: siapa menambah, mengubah, dan menghapus data mahasiswa/prodi.</p>
    <div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Data</th><th>Perubahan</th></tr></thead>
        <tbody>
        @forelse($logs as $log)
            <tr>
                <td class="text-nowrap small">{{ $log->created_at->format('d M Y H:i') }}<div class="text-muted">{{ $log->created_at->diffForHumans() }}</div></td>
                <td>{{ $log->user?->name ?? 'Sistem' }}<div class="small text-muted">{{ $log->ip_address }}</div></td>
                <td><span class="badge bg-{{ ['created'=>'success','updated'=>'warning','deleted'=>'danger'][$log->action] ?? 'secondary' }}">{{ ['created'=>'Ditambah','updated'=>'Diubah','deleted'=>'Dihapus'][$log->action] ?? $log->action }}</span></td>
                <td>{{ class_basename($log->subject_type) }}: <strong>{{ $log->subject_label }}</strong></td>
                <td class="small">
                    @if($log->changes)
                        <details><summary>{{ count($log->changes) }} kolom</summary>
                            @foreach($log->changes as $kolom => $v)
                                <div><code>{{ $kolom }}</code>: {{ is_scalar($v['dari'] ?? null) ? $v['dari'] : '-' }} → <strong>{{ is_scalar($v['ke'] ?? null) ? $v['ke'] : '-' }}</strong></div>
                            @endforeach
                        </details>
                    @else - @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $logs->links() }}
</div></div>
@endsection
