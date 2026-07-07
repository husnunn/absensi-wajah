<?= $this->extend('layout/admin_template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">📸 Registrasi Wajah Siswa</h1>
    <a href="<?= site_url('admin/siswa') ?>" class="btn btn-secondary fw-bold">Kembali</a>
</div>

<div class="card shadow-sm text-center py-4 col-md-8 mx-auto">
    <div class="card-body">
        <p class="text-info font-monospace mb-4 fs-5">Siswa: <strong><?= $siswa['nama'] ?></strong> (NISN: <?= $siswa['nisn'] ?>)</p>

        <div id="status-loading" class="alert alert-warning d-inline-block px-4 py-2 shadow">
            <span class="spinner-border spinner-border-sm me-2"></span> Memuat Otak AI Face-API... Mohon Tunggu!
        </div>

        <div class="camera-box shadow-lg mt-2 mx-auto" style="position: relative; width: 640px; height: 480px; background-color: #000; border: 4px solid #17a2b8; border-radius: 10px; overflow: hidden;">
            <video id="video" autoplay muted playsinline style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></video>
            <canvas id="overlay" style="position: absolute; top: 0; left: 0; transform: scaleX(-1); pointer-events: none;"></canvas>
        </div>

        <div class="mt-4">
            <button id="btn-capture" class="btn btn-info btn-lg fw-bold text-dark px-5 shadow" disabled onclick="ambilWajah()">
                🔴 Kunci & Rekam Wajah
            </button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
    let videoStream;

    $(document).ready(function() {
        if (!document.getElementById('video')) return;

        const video = document.getElementById('video');
        const statusLoading = document.getElementById('status-loading');
        const btnCapture = document.getElementById('btn-capture');
        const MODEL_URL = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights';

        setTimeout(async function() {
            try {
                await Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                    faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                    faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                ]);

                statusLoading.className = "alert alert-success d-inline-block";
                statusLoading.innerHTML = "✨ AI Ready! Silakan menghadap kamera dengan tegak.";
                btnCapture.disabled = false;

                navigator.mediaDevices.getUserMedia({ video: true, audio: false })
                    .then(stream => {
                        videoStream = stream; 
                        video.srcObject = stream;
                    })
                    .catch(err => {
                        console.error("Camera error:", err);
                        statusLoading.className = "alert alert-danger d-inline-block";
                        statusLoading.innerHTML = "❌ Kamera tidak dapat diakses atau di-block browser.";
                    });
            } catch (error) {
                statusLoading.className = "alert alert-danger d-inline-block";
                statusLoading.innerHTML = "❌ Gagal memuat model AI. Cek folder public/models!";
                console.error(error);
            }
        }, 500);
    });

    async function ambilWajah() {
        const video = document.getElementById('video');
        const statusLoading = document.getElementById('status-loading');
        const btnCapture = document.getElementById('btn-capture');

        btnCapture.disabled = true;
        statusLoading.className = "alert alert-primary d-inline-block";
        statusLoading.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses wajah...';

        const deteksi = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                                     .withFaceLandmarks()
                                     .withFaceDescriptor();

        if (!deteksi) {
            statusLoading.className = "alert alert-danger d-inline-block";
            statusLoading.innerHTML = "❌ Wajah tidak ditemukan. Coba lagi!";
            btnCapture.disabled = false;
            return;
        }

        const vektorWajah = deteksi.descriptor; 
        const stringVektor = JSON.stringify(Array.from(vektorWajah));

        statusLoading.innerHTML = "🚀 Mengirim data ke database...";

        let formData = new FormData();
        formData.append('nisn', '<?= $siswa['nisn'] ?>');
        formData.append('vektor_wajah', stringVektor);

        fetch('<?= site_url('admin/simpan-vektor') ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                if (videoStream) {
                    videoStream.getTracks().forEach(track => track.stop());
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "Wajah <?= $siswa['nama'] ?> berhasil didaftarkan.",
                    confirmButtonColor: '#198754'
                }).then(() => {
                    window.location.href = '<?= site_url('admin/siswa') ?>';
                });
            } else {
                Swal.fire('Gagal!', 'Gagal menyimpan data ke database.', 'error');
                btnCapture.disabled = false;
            }
        })
        .catch(error => {
            console.error(error);
            Swal.fire('Error!', 'Terjadi kesalahan jaringan.', 'error');
            btnCapture.disabled = false;
        });
    }
</script>
<?= $this->endSection() ?>