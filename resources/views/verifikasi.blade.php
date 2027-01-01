<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Mahasiswa | SIM Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{min-height:100vh;display:grid;place-items:center;margin:0;background:linear-gradient(135deg,#312e81,#0e7490,#059669);background-size:200% 200%;animation:bg 12s ease infinite;font-family:"Segoe UI",sans-serif}
        @keyframes bg{50%{background-position:100% 100%}}
        .box{width:min(420px,92vw);background:#fff;border-radius:26px;padding:34px 28px;text-align:center;box-shadow:0 40px 80px -30px rgba(0,0,0,.6);animation:up .7s cubic-bezier(.2,.9,.3,1) both}
        @keyframes up{from{opacity:0;transform:translateY(30px) scale(.95)}}
        .ok{width:92px;height:92px;margin:0 auto 14px}
        .ok circle{stroke:#10b981;stroke-width:4;fill:none;stroke-dasharray:283;stroke-dashoffset:283;animation:d .8s .2s ease forwards}
        .ok path{stroke:#10b981;stroke-width:5;fill:none;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:60;stroke-dashoffset:60;animation:d .5s .9s ease forwards}
        @keyframes d{to{stroke-dashoffset:0}}
        .nim{font-family:ui-monospace,Menlo,monospace;letter-spacing:.14em}
    </style>
</head>
<body>
<div class="box">
    <svg class="ok" viewBox="0 0 100 100"><circle cx="50" cy="50" r="45"/><path d="M30 52l14 14 27-30"/></svg>
    <span class="badge text-bg-success mb-2">TERVERIFIKASI</span>
    <h4 class="fw-bold mb-1">{{ $mahasiswa->nama }}</h4>
    <div class="nim text-muted mb-3">{{ $mahasiswa->nim }}</div>
    <div class="fw-semibold">{{ $mahasiswa->prodi?->nama_prodi }}</div>
    <div class="small text-muted">{{ $mahasiswa->prodi?->fakultas }}</div>
    <hr>
    <div class="small text-muted">Data ini dikeluarkan oleh SIM Mahasiswa.</div>
</div>
</body>
</html>
