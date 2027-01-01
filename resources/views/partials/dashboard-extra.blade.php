<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Tren Pendaftaran Mahasiswa {{ now()->year }}</h6>
            <canvas id="chartTren" height="110"></canvas>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Aksi Cepat</h6>
            <div class="d-grid gap-2 mb-3">
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i> Tambah Mahasiswa</a>
                <a href="{{ route('mahasiswa.export') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV</a>
            </div>
            @if(auth()->user()->isAdmin() && $aktivitasTerbaru->isNotEmpty())
                <h6 class="fw-bold small text-uppercase text-muted mt-3">Aktivitas terbaru</h6>
                <ul class="list-unstyled small mb-2">
                    @foreach($aktivitasTerbaru as $log)
                        <li class="mb-1">
                            <span class="badge bg-{{ ['created'=>'success','updated'=>'warning','deleted'=>'danger'][$log->action] ?? 'secondary' }}">{{ ['created'=>'Tambah','updated'=>'Ubah','deleted'=>'Hapus'][$log->action] ?? $log->action }}</span>
                            {{ $log->subject_label }} <span class="text-muted">· {{ $log->created_at->diffForHumans() }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('riwayat') }}" class="small">Lihat semua →</a>
            @endif
            <div class="small text-muted mt-3"><i class="bi bi-keyboard me-1"></i>Tekan <kbd>Ctrl</kbd>+<kbd>K</kbd> untuk pencarian cepat.</div>
        </div></div>
    </div>
</div>
<script>
window.addEventListener('load', () => {
    const c = document.getElementById('chartTren');
    if (!window.Chart || !c) return;
    const g = c.getContext('2d').createLinearGradient(0, 0, 0, 280);
    g.addColorStop(0, 'rgba(99,102,241,.45)'); g.addColorStop(1, 'rgba(6,182,212,0)');
    new Chart(c, {
        type: 'line',
        data: { labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{ label: 'Mahasiswa baru', data: @json($trenBulanan), fill: true, backgroundColor: g,
                borderColor: '#6366f1', borderWidth: 3, tension: .4, pointRadius: 4, pointBackgroundColor: '#06b6d4' }] },
        options: { plugins: { legend: { display: false } }, animation: { duration: 1400, easing: 'easeOutQuart' },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
    });
});
</script>
