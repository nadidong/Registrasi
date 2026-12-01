import {
    FaceDetector,
    FilesetResolver
} from "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14";

// ==========================================
// VARIABEL UTAMA
// ==========================================

let faceDetector = null;
let cameraStream = null;
let animationId = null;


// ==========================================
// MEMULAI KAMERA DAN DETEKSI WAJAH
// ==========================================

async function mulaiDeteksiWajah() {
    const video = document.getElementById("kameraWajah");
    const status = document.getElementById("statusWajah");

    if (!video || !status) {
        console.error("Elemen kamera atau status wajah tidak ditemukan.");
        return;
    }

    try {
        status.textContent = "Memuat sistem deteksi wajah...";

        // Memuat MediaPipe
        if (!faceDetector) {
            const vision = await FilesetResolver.forVisionTasks(
                "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm"
            );

            faceDetector = await FaceDetector.createFromOptions(vision, {
                baseOptions: {
                    modelAssetPath:
                        "https://storage.googleapis.com/mediapipe-models/face_detector/blaze_face_short_range/float16/1/blaze_face_short_range.tflite",
                    delegate: "GPU"
                },
                runningMode: "VIDEO"
            });
        }

        // Mengaktifkan kamera
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: "user",
                width: { ideal: 640 },
                height: { ideal: 480 }
            },
            audio: false
        });

        video.srcObject = cameraStream;
        video.style.display = "block";

        await video.play();

        status.textContent =
            "Kamera aktif. Posisikan wajah di depan kamera.";

        deteksiBerulang();

    } catch (error) {
        console.error("Kesalahan kamera:", error);

        status.textContent =
            "Kamera gagal diaktifkan. Periksa izin kamera dan koneksi internet.";

        hentikanKamera();
    }
}


// ==========================================
// PROSES DETEKSI WAJAH BERULANG
// ==========================================

function deteksiBerulang() {
    const video = document.getElementById("kameraWajah");
    const status = document.getElementById("statusWajah");
    const tombolAmbilFoto = document.getElementById("btnAmbilFoto");
    const inputWajah = document.getElementById("wajah_terdeteksi");

    if (!faceDetector || !video || video.readyState < 2) {
        animationId = requestAnimationFrame(deteksiBerulang);
        return;
    }

    const hasil = faceDetector.detectForVideo(
        video,
        performance.now()
    );

    if (hasil.detections.length > 0) {
        status.textContent =
            "Wajah terdeteksi. Pertahankan posisi wajah.";

        if (tombolAmbilFoto) {
            tombolAmbilFoto.disabled = false;
            tombolAmbilFoto.style.opacity = "1";
            tombolAmbilFoto.style.cursor = "pointer";
        }

    } else {
        status.textContent =
            "Wajah belum terdeteksi. Arahkan wajah ke kamera.";

        if (tombolAmbilFoto) {
            tombolAmbilFoto.disabled = true;
            tombolAmbilFoto.style.opacity = "0.5";
            tombolAmbilFoto.style.cursor = "not-allowed";
        }

        if (inputWajah) {
            inputWajah.value = "0";
        }
    }

    animationId = requestAnimationFrame(deteksiBerulang);
}


// ==========================================
// MENGAMBIL / MENGONFIRMASI DETEKSI WAJAH
// ==========================================

function ambilFotoWajah() {
    const video = document.getElementById("kameraWajah");
    const status = document.getElementById("statusWajah");
    const inputWajah = document.getElementById("wajah_terdeteksi");

    if (!video || !status || !inputWajah) {
        return;
    }

    if (!faceDetector || !cameraStream || video.readyState < 2) {
        status.textContent = "Aktifkan kamera terlebih dahulu.";
        return;
    }

    const hasil = faceDetector.detectForVideo(
        video,
        performance.now()
    );

    if (hasil.detections.length === 0) {
        status.textContent = "Wajah belum terdeteksi. Coba lagi.";
        inputWajah.value = "0";
        return;
    }

    inputWajah.value = "1";

    status.textContent =
        "Wajah berhasil terdeteksi. Silakan lanjutkan pendaftaran.";
}


// ==========================================
// MENGHENTIKAN KAMERA
// ==========================================

function hentikanKamera() {
    if (animationId !== null) {
        cancelAnimationFrame(animationId);
        animationId = null;
    }

    if (cameraStream) {
        cameraStream.getTracks().forEach(track => track.stop());
        cameraStream = null;
    }

    const video = document.getElementById("kameraWajah");
    const status = document.getElementById("statusWajah");
    const tombolAmbilFoto = document.getElementById("btnAmbilFoto");
    const inputWajah = document.getElementById("wajah_terdeteksi");

    if (video) {
        video.srcObject = null;
    }

    if (status) {
        status.textContent = "Kamera dihentikan.";
    }

    if (tombolAmbilFoto) {
        tombolAmbilFoto.disabled = true;
        tombolAmbilFoto.style.opacity = "0.5";
        tombolAmbilFoto.style.cursor = "not-allowed";
    }

    if (inputWajah) {
        inputWajah.value = "0";
    }
}


// ==========================================
// MENGHUBUNGKAN FUNGSI KE HALAMAN WEBSITE
// ==========================================

window.mulaiDeteksiWajah = mulaiDeteksiWajah;
window.hentikanKamera = hentikanKamera;
window.ambilFotoWajah = ambilFotoWajah;
