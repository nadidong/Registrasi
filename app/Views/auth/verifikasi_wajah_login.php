
<?php
$bahasa = session()->get('bahasa') ?? 'id';
$bahasaInggris = $bahasa === 'en';

helper('url');
include_once APPPATH . 'Views/layout/bahasa.php';
?>

<!DOCTYPE html>
<html lang="<?= $bahasaInggris ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $bahasaInggris ? 'Face Verification' : 'Verifikasi Wajah' ?> | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
            background: linear-gradient(135deg, #eaf6ff, #f5fff8);
            color: #243447;
        }

        .card {
            width: 100%;
            max-width: 480px;
            padding: 32px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(7, 81, 138, .12);
        }

        .brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .brand h2 {
            color: #0878c9;
            font-size: 24px;
            margin-bottom: 6px;
        }

        .brand p {
            color: #27a65b;
            font-size: 13px;
        }

        h1 {
            color: #07518a;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .camera-box {
            overflow: hidden;
            background: #102a43;
            border-radius: 13px;
            position: relative;
        }

        video {
            display: block;
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            transform: scaleX(-1);
        }

        .guide {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .face-guide {
            width: 58%;
            height: 78%;
            border: 2px dashed rgba(255,255,255,.85);
            border-radius: 50%;
        }

        .status {
            margin-top: 14px;
            padding: 12px;
            border-radius: 9px;
            background: #eef7ff;
            color: #07518a;
            font-size: 13px;
            line-height: 1.6;
        }

        .status.error {
            background: #fff0f0;
            color: #b42318;
        }

        .status.success {
            background: #eaf8ef;
            color: #18723b;
        }

        .instructions {
            margin-top: 15px;
            padding: 14px;
            border-radius: 10px;
            background: #f7fbff;
            border: 1px solid #d7e9f6;
            color: #475569;
            font-size: 12px;
            line-height: 1.8;
        }

        .instructions strong {
            color: #07518a;
        }

        .btn {
            width: 100%;
            padding: 13px;
            margin-top: 15px;
            border: none;
            border-radius: 10px;
            background: #0878c9;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            background: #07518a;
        }

        .btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .back {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #0878c9;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #fff0f0;
            color: #b42318;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 480px) {
            .card {
                padding: 25px 20px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<main class="card">

    <div class="brand">
        <h2>BPJAMSOSTEK</h2>
        <p>BPJS Ketenagakerjaan</p>
    </div>

    <h1>
        <?= $bahasaInggris ? 'Face Verification' : 'Autentikasi Wajah' ?>
    </h1>

    <p class="description">
        <?= $bahasaInggris
            ? 'Your NIK and password have been verified. Please look directly at the camera to complete sign-in.'
            : 'NIK dan kata sandi berhasil diperiksa. Silakan hadapkan wajah langsung ke kamera untuk menyelesaikan proses login.' ?>
    </p>

    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="message" role="alert"><?= esc($error) ?></div>
    <?php endif; ?>

    <div class="camera-box">
        <video id="videoWajah" autoplay muted playsinline></video>
        <div class="guide">
            <div class="face-guide"></div>
        </div>
    </div>

    <div class="status" id="statusKamera" aria-live="polite">
        <?= $bahasaInggris
            ? 'Preparing the camera and face recognition system...'
            : 'Menyiapkan kamera dan sistem pengenalan wajah...' ?>
    </div>

    <div class="instructions">
        <strong><?= $bahasaInggris ? 'Before verification:' : 'Sebelum melakukan verifikasi:' ?></strong>
        <ul style="padding-left:18px;">
            <li><?= $bahasaInggris ? 'Look straight at the camera.' : 'Hadapkan wajah lurus ke kamera.' ?></li>
            <li><?= $bahasaInggris ? 'Make sure only one face is visible.' : 'Pastikan hanya ada satu wajah yang terlihat.' ?></li>
            <li><?= $bahasaInggris ? 'Use sufficient lighting.' : 'Gunakan pencahayaan yang cukup.' ?></li>
            <li><?= $bahasaInggris ? 'Remove glasses and masks.' : 'Lepaskan kacamata dan masker.' ?></li>
            <li><?= $bahasaInggris ? 'Keep your face inside the guide.' : 'Posisikan wajah di dalam bingkai panduan.' ?></li>
        </ul>
    </div>

    <form
        id="formVerifikasi"
        action="<?= site_url('verifikasi-wajah-login') ?>"
        method="post"
    >
        <?= csrf_field() ?>

        <input
            type="hidden"
            name="face_descriptor"
            id="face_descriptor"
        >

        <button type="submit" class="btn" id="btnVerifikasi" disabled>
            <?= $bahasaInggris ? 'Verify My Face' : 'Verifikasi Wajah Saya' ?>
        </button>
    </form>

    <a href="<?= site_url('login') ?>" class="back">
        ← <?= $bahasaInggris ? 'Back to Login' : 'Kembali ke Login' ?>
    </a>

</main>

<script>
    const video = document.getElementById('videoWajah');
    const statusKamera = document.getElementById('statusKamera');
    const btnVerifikasi = document.getElementById('btnVerifikasi');
    const formVerifikasi = document.getElementById('formVerifikasi');
    const inputDescriptor = document.getElementById('face_descriptor');

    const bahasaInggris = <?= $bahasaInggris ? 'true' : 'false' ?>;
    const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model';

    let streamKamera = null;
    let modelSiap = false;
    let sedangMemproses = false;

    function tampilkanStatus(pesan, jenis = '') {
        statusKamera.textContent = pesan;
        statusKamera.className = 'status ' + jenis;
    }

    async function mulaiKamera() {
        try {
            tampilkanStatus(
                bahasaInggris
                    ? 'Loading face recognition models...'
                    : 'Memuat model pengenalan wajah...'
            );

            if (!window.faceapi) {
                throw new Error(
                    bahasaInggris
                        ? 'Face recognition library could not be loaded.'
                        : 'Pustaka pengenalan wajah gagal dimuat.'
                );
            }

            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
            ]);

            modelSiap = true;

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error(
                    bahasaInggris
                        ? 'Your browser does not support camera access.'
                        : 'Browser tidak mendukung akses kamera.'
                );
            }

            streamKamera = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                }
            });

            video.srcObject = streamKamera;

            await new Promise((resolve, reject) => {
                video.onloadedmetadata = resolve;
                video.onerror = reject;
            });

            await video.play();

            tampilkanStatus(
                bahasaInggris
                    ? 'Camera is ready. Look straight at the camera, then click Verify My Face.'
                    : 'Kamera siap. Hadapkan wajah lurus ke kamera, lalu tekan tombol Verifikasi Wajah Saya.',
                'success'
            );

            btnVerifikasi.disabled = false;

        } catch (error) {
            console.error(error);

            let pesanError = error.message || (
                bahasaInggris
                    ? 'Camera initialization failed.'
                    : 'Kamera gagal diaktifkan.'
            );

            if (error.name === 'NotAllowedError') {
                pesanError = bahasaInggris
                    ? 'Camera permission was denied. Allow camera access in your browser.'
                    : 'Izin kamera ditolak. Izinkan akses kamera melalui pengaturan browser.';
            } else if (error.name === 'NotFoundError') {
                pesanError = bahasaInggris
                    ? 'No camera was found on this device.'
                    : 'Kamera tidak ditemukan pada perangkat ini.';
            }

            tampilkanStatus(pesanError, 'error');
            btnVerifikasi.disabled = true;
        }
    }

    function hentikanKamera() {
        if (streamKamera) {
            streamKamera.getTracks().forEach(track => track.stop());
            streamKamera = null;
        }

        video.srcObject = null;
    }

    formVerifikasi.addEventListener('submit', async function(event) {
        event.preventDefault();

        if (!modelSiap || !streamKamera || sedangMemproses) {
            return;
        }

        sedangMemproses = true;
        btnVerifikasi.disabled = true;

        tampilkanStatus(
            bahasaInggris
                ? 'Reading your face. Please stay still...'
                : 'Sedang membaca wajah. Mohon tetap diam...'
        );

        try {
            const opsi = new faceapi.TinyFaceDetectorOptions({
                inputSize: 416,
                scoreThreshold: 0.35
            });

            const semuaWajah = await faceapi.detectAllFaces(video, opsi);

            if (semuaWajah.length === 0) {
                throw new Error(
                    bahasaInggris
                        ? 'No face detected. Position your face in the camera.'
                        : 'Wajah tidak terdeteksi. Posisikan wajah di depan kamera.'
                );
            }

            if (semuaWajah.length > 1) {
                throw new Error(
                    bahasaInggris
                        ? 'More than one face detected. Make sure only your face is visible.'
                        : 'Terdeteksi lebih dari satu wajah. Pastikan hanya wajah kamu yang terlihat.'
                );
            }

            const hasil = await faceapi
                .detectSingleFace(video, opsi)
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!hasil) {
                throw new Error(
                    bahasaInggris
                        ? 'Your face could not be read clearly. Please try again.'
                        : 'Wajah belum terbaca dengan jelas. Silakan coba kembali.'
                );
            }

            const descriptor = Array.from(hasil.descriptor);

            if (descriptor.length !== 128) {
                throw new Error(
                    bahasaInggris
                        ? 'Invalid face data. Please try again.'
                        : 'Data wajah tidak valid. Silakan coba kembali.'
                );
            }

            inputDescriptor.value = JSON.stringify(descriptor);

            tampilkanStatus(
                bahasaInggris
                    ? 'Face scan completed. Checking your identity...'
                    : 'Pemindaian wajah selesai. Memeriksa kecocokan identitas...',
                'success'
            );

            hentikanKamera();

            // Kirim descriptor ke server untuk dibandingkan dengan data tersimpan.
            formVerifikasi.submit();

        } catch (error) {
            console.error(error);

            tampilkanStatus(
                error.message || (
                    bahasaInggris
                        ? 'Face verification failed. Please try again.'
                        : 'Verifikasi wajah gagal. Silakan coba kembali.'
                ),
                'error'
            );

            sedangMemproses = false;
            btnVerifikasi.disabled = false;
        }
    });

    window.addEventListener('beforeunload', hentikanKamera);

    // Kamera otomatis aktif saat halaman verifikasi dibuka.
    mulaiKamera();
</script>

</body>
</html>
