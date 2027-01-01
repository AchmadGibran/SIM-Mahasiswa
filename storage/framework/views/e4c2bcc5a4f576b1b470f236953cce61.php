<?php $__env->startSection('title', 'Kartu Mahasiswa'); ?>
<?php $__env->startSection('page-title', 'Kartu Tanda Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>
<style>
.ktm-stage{perspective:1100px;display:flex;justify-content:center;padding:2rem 0}
.ktm-wrap{animation:ktmIn .9s cubic-bezier(.2,.9,.3,1) both}
@keyframes ktmIn{from{opacity:0;transform:rotateY(-80deg) translateY(40px) scale(.85)}}
.ktm{width:min(460px,92vw);aspect-ratio:1.586;border-radius:24px;position:relative;overflow:hidden;color:#fff;padding:22px;
 background:linear-gradient(135deg,#4f46e5,#0891b2 55%,#10b981);box-shadow:0 35px 60px -22px rgba(79,70,229,.65);
 transform-style:preserve-3d;transition:transform .15s ease-out;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.ktm::before{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 30%,rgba(255,255,255,.38) 48%,transparent 62%);
 transform:translateX(var(--sx,-70%));mix-blend-mode:overlay;pointer-events:none}
.ktm::after{content:"";position:absolute;width:260px;height:260px;right:-90px;top:-100px;border-radius:50%;background:rgba(255,255,255,.12)}
.ktm .brand{font-size:.72rem;letter-spacing:.18em;text-transform:uppercase;opacity:.85}
.ktm .avatar{width:64px;height:64px;border-radius:18px;background:rgba(255,255,255,.2);backdrop-filter:blur(6px);display:grid;place-items:center;font-size:1.6rem;font-weight:700;border:1px solid rgba(255,255,255,.4)}
.ktm .nama{font-size:1.3rem;font-weight:700;line-height:1.15}
.ktm .nim{font-family:ui-monospace,Menlo,monospace;letter-spacing:.16em;font-size:1rem;opacity:.95}
.ktm .qr{position:absolute;right:20px;bottom:20px;background:#fff;border-radius:12px;padding:6px;line-height:0;z-index:2}
.ktm .qr-cap{position:absolute;right:20px;bottom:108px;font-size:.55rem;opacity:.85;width:96px;text-align:center}
@media print{body *{visibility:hidden}.ktm-stage,.ktm-stage *{visibility:visible}.ktm-stage{position:absolute;left:0;top:0;width:100%}.sidebar{display:none}}
</style>

<div class="ktm-stage">
  <div class="ktm-wrap">
    <div class="ktm" id="ktm">
        <div class="d-flex justify-content-between align-items-start">
            <div><div class="brand">SIM Mahasiswa</div><div class="fw-semibold">Kartu Tanda Mahasiswa</div></div>
            <div class="avatar"><?php echo e($mahasiswa->inisial); ?></div>
        </div>
        <div style="position:absolute;left:22px;bottom:22px;right:140px">
            <div class="nama"><?php echo e($mahasiswa->nama); ?></div>
            <div class="nim my-1"><?php echo e($mahasiswa->nim); ?></div>
            <div class="small"><?php echo e($mahasiswa->prodi?->nama_prodi); ?></div>
            <div class="small opacity-75"><?php echo e($mahasiswa->prodi?->fakultas); ?></div>
        </div>
        <div class="qr-cap">Pindai untuk verifikasi</div>
        <div class="qr" id="qr"></div>
    </div>
  </div>
</div>

<div class="d-flex justify-content-center gap-2 flex-wrap">
    <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak</button>
    <button class="btn btn-outline-secondary" id="copy"><i class="bi bi-link-45deg me-1"></i> Salin tautan verifikasi</button>
    <a href="<?php echo e(route('mahasiswa.show', $mahasiswa)); ?>" class="btn btn-outline-secondary">Kembali</a>
</div>
<p class="text-center text-muted small mt-3">QR hanya bisa dipindai perangkat lain jika aplikasi diakses lewat alamat yang bisa dijangkau (IP jaringan / domain), bukan <code>localhost</code>.</p>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    const url = <?php echo json_encode($verifyUrl, 15, 512) ?>;
    if (window.QRCode) new QRCode(document.getElementById('qr'), { text: url, width: 84, height: 84, correctLevel: QRCode.CorrectLevel.M });
    document.getElementById('copy').onclick = async function () {
        try { await navigator.clipboard.writeText(url); this.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin!'; } catch (e) { prompt('Salin tautan:', url); }
    };
    const card = document.getElementById('ktm');
    card.addEventListener('mousemove', e => {
        const r = card.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        card.style.transform = `rotateY(${x * 22}deg) rotateX(${-y * 22}deg)`;
        card.style.setProperty('--sx', (x * 140) + '%');
    });
    card.addEventListener('mouseleave', () => { card.style.transform = ''; card.style.setProperty('--sx', '-70%'); });
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ACER NITRO\Documents\STITEK\PBF Kelompok\SIM Update\resources\views/mahasiswa/kartu.blade.php ENDPATH**/ ?>