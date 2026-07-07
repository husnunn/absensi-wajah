<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Scan Wajah Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <style>
        body { 
            background-color: #ffffff; 
            color: #121212; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0; 
            padding: 15px; 
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .camera-container { 
            position: relative; 
            width: 100%; 
            max-width: 640px; 
            aspect-ratio: 4/3; 
            background-color: #000; 
            border: 4px solid #0d6efd; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 0 20px rgba(13, 110, 253, 0.2); 
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        canvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        
        .header-title { font-weight: 800; color: #212529; margin-bottom: 5px; font-size: clamp(1.5rem, 5vw, 2rem); }
        .sub-title { color: #6c757d; font-size: clamp(0.9rem, 3vw, 1.1rem); margin-bottom: 20px; }
        #status-text { font-size: clamp(1rem, 4vw, 1.25rem); }

        body.light-active .camera-container {
            border: 15px solid #ffffff !important;
            box-shadow: 0 0 70px rgba(255, 255, 255, 1) !important;
        }

    </style>
</head>
<body>

    <h2 class="header-title">PRESENSI WAJAH AI</h2>
    <p class="sub-title">Arahkan wajah Anda ke dalam bingkai kamera</p>

    <div id="status-text" class="text-primary mb-3 fw-bold">
        ⏳ Memuat model kecerdasan buatan (Mode Cepat)...
    </div>

    <div class="camera-container">
        <video id="video" autoplay muted playsinline></video>
        <canvas id="overlay"></canvas>
    </div>

    <div class="d-flex gap-2 flex-wrap justify-content-center">
        <button id="btnLight" class="btn btn-warning px-4 py-2 fw-bold rounded-pill text-dark">
            <i class="fas fa-lightbulb"></i> Bantuan Cahaya
        </button>
        <a href="<?= site_url('admin') ?>" class="btn btn-outline-secondary px-4 py-2 fw-bold rounded-pill" id="btnKembali">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('overlay');
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        const statusText = document.getElementById('status-text');
        
        let faceMatcher;
        let isProcessing = false;

        const MODEL_URL = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights';
        const detectorOptions = new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.5 });

        function putarSuara(teks) {
            if ('speechSynthesis' in window) {
                const suara = new SpeechSynthesisUtterance(teks);
                suara.lang = 'id-ID';
                suara.rate = 1.0;
                window.speechSynthesis.speak(suara);
            }
        }

        document.getElementById('btnLight').addEventListener('click', function() {
            document.body.classList.toggle('light-active');
            if (document.body.classList.contains('light-active')) {
                this.innerHTML = '<i class="fas fa-lightbulb"></i> Matikan Cahaya';
                this.classList.replace('btn-warning', 'btn-dark');
                this.classList.replace('text-dark', 'text-white');
            } else {
                this.innerHTML = '<i class="fas fa-lightbulb"></i> Bantuan Cahaya';
                this.classList.replace('btn-dark', 'btn-warning');
                this.classList.replace('text-white', 'text-dark');
            }
        });

        async function initAI() {
            try {
                statusText.innerText = "⏳ Memuat data Model AI...";
                await Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                    faceapi.nets.faceLandmark68TinyNet.loadFromUri(MODEL_URL),
                    faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                ]);

                statusText.innerText = "⏳ Menghubungkan ke Database...";
                await ambilDataWajahDatabase();
                
                statusText.innerText = "⏳ Membuka Kamera...";
                mulaiKamera();
            } catch (error) {
                statusText.className = "text-danger mb-3 fw-bold";
                statusText.innerText = "❌ Terjadi kesalahan sistem.";
            }
        }

        async function ambilDataWajahDatabase() {
            try {
                const respon = await fetch('<?= site_url('admin/get-vektor') ?>');
                const dataSiswa = await respon.json();
                if (!dataSiswa || dataSiswa.length === 0) { faceMatcher = null; return; }

                const labeledDescriptors = dataSiswa.map(siswa => {
                    const arrayVektor = JSON.parse(siswa.vektor_wajah);
                    const float32Vektor = new Float32Array(arrayVektor);
                    return new faceapi.LabeledFaceDescriptors(`${siswa.nisn}|${siswa.nama}`, [float32Vektor]);
                });
                faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.45); 
            } catch (error) { faceMatcher = null; }
        }

        function mulaiKamera() {
            navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
            .then(stream => { video.srcObject = stream; })
            .catch(err => {
                statusText.className = "text-danger mb-3 fw-bold";
                statusText.innerText = "❌ Kamera tidak dapat diakses.";
            });
        }

        video.addEventListener('play', () => {
            const displaySize = { width: video.clientWidth, height: video.clientHeight };
            faceapi.matchDimensions(canvas, displaySize);
            setTimeout(() => {
                statusText.className = "text-success mb-3 fw-bold";
                statusText.innerText = "🟢 Sistem Siap! Silakan menghadap kamera.";
                mulaiScanWajah();
            }, 500);
        });

        async function mulaiScanWajah() {
            async function scanFrame() {
                if (isProcessing) {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    setTimeout(scanFrame, 500); 
                    return;
                }

                const dynamicDisplaySize = { width: video.clientWidth, height: video.clientHeight };
                if (canvas.width !== dynamicDisplaySize.width || canvas.height !== dynamicDisplaySize.height) {
                    faceapi.matchDimensions(canvas, dynamicDisplaySize);
                }

                try {
                    const detection = await faceapi.detectSingleFace(video, detectorOptions).withFaceLandmarks(true).withFaceDescriptor();
                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    if (detection) {
                        const resizedDetection = faceapi.resizeResults(detection, dynamicDisplaySize);
                        let label = 'unknown';

                        if (faceMatcher) {
                            const bestMatch = faceMatcher.findBestMatch(resizedDetection.descriptor);
                            label = bestMatch.toString();
                        }

                        const box = resizedDetection.detection.box;
                        const x = dynamicDisplaySize.width - box.x - box.width;
                        const y = box.y;
                        const w = box.width;
                        const h = box.height;

                        let boxColor = '#198754'; 
                        let textLabel = '';

                        if (label.includes("unknown")) {
                            boxColor = '#dc3545'; 
                            textLabel = "Wajah Asing";
                        } else {
                            const splitLabel = label.split(" (")[0];
                            const nisn = splitLabel.split("|")[0];
                            const nama = splitLabel.split("|")[1];
                            textLabel = nama;

                            isProcessing = true;
                            prosesAbsensi(nisn, nama);
                        }

                        ctx.strokeStyle = boxColor;
                        ctx.lineWidth = 3;
                        ctx.strokeRect(x, y, w, h);

                        ctx.fillStyle = boxColor;
                        ctx.font = 'bold 14px Arial';
                        ctx.textBaseline = 'top';
                        const textWidth = ctx.measureText(textLabel).width;
                        ctx.fillRect(x - 2, y - 26, textWidth + 12, 26);

                        ctx.fillStyle = '#ffffff';
                        ctx.fillText(textLabel, x + 4, y - 20);
                    }
                } catch (e) {}
                setTimeout(scanFrame, 100);
            }
            scanFrame();
        }

        async function prosesAbsensi(nisn, nama) {
            statusText.className = "text-warning mb-3 fw-bold";
            statusText.innerText = `🔄 Mencatat: ${nama}...`;

            try {
                const formData = new FormData();
                formData.append('nisn', nisn);

                const respon = await fetch('<?= site_url('admin/catat-kehadiran') ?>', { method: 'POST', body: formData });
                const hasil = await respon.json();

                if (hasil.status === 'success') {
                    if (hasil.presensi_status === 'Terlambat') {
                        statusText.className = "text-danger mb-3 fw-bold fs-4";
                        statusText.innerText = `⚠️ BERHASIL (TERLAMBAT): ${nama}!`;
                        putarSuara(`Presensi berhasil, tapi kamu terlambat, ${nama}.`);
                    } else {
                        statusText.className = "text-success mb-3 fw-bold fs-4";
                        statusText.innerText = `✅ BERHASIL: ${nama}!`;
                        putarSuara(`Presensi berhasil, selamat belajar ${nama}.`);
                    }
                } else if (hasil.status === 'already' || hasil.status === 'sudah_absen') {
                    statusText.className = "text-info mb-3 fw-bold fs-5";
                    statusText.innerText = `ℹ️ ${nama} sudah absen.`;
                    putarSuara(`Kamu sudah absen hari ini, ${nama}.`);
                } else {
                    statusText.className = "text-danger mb-3 fw-bold fs-5";
                    statusText.innerText = `❌ Gagal: ${hasil.message}`;
                    putarSuara(`Maaf, presensi gagal.`);
                }
            } catch (err) {
                statusText.className = "text-danger mb-3 fw-bold fs-5";
                statusText.innerText = "❌ Gagal terhubung ke server.";
            }

            setTimeout(() => {
                isProcessing = false;
                statusText.className = "text-success mb-3 fw-bold";
                statusText.innerText = "🟢 Sistem Siap! Silakan menghadap kamera.";
            }, 3500); 
        }

        initAI();
    </script>
</body>
</html>