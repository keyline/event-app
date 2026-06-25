@extends('layouts.app')
@section('title','QR Check-in')
@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-1">Camera scanner</h5>
                        <p class="text-muted small mb-0">Point the camera at the pass QR. Check-in runs automatically after a valid scan.</p>
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="toggleCamera">Stop</button>
                </div>

                <div class="bg-dark rounded overflow-hidden position-relative" style="min-height:370px;">
                    <div id="qrReader" class="w-100 h-100"></div>
                </div>
                <div id="cameraStatus" class="alert alert-info py-2 px-3 mt-3 mb-0">Starting camera...</div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Manual check-in</h5>
                <form id="scannerForm" method="post" action="{{ route('scanner.check') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">QR token or registration ID</label>
                        <input class="form-control form-control-lg" id="qrTokenInput" name="qr_token" autofocus required placeholder="Scan or enter REG-...">
                    </div>
                    <button class="btn btn-primary">Validate and Check In</button>
                </form>
                <hr>
                <p class="text-muted mb-0">You can enter the printed ID, for example <span class="fw-semibold">REG-20260624-ILF45D</span>. USB scanners still work here too.</p>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
(() => {
    const statusBox = document.getElementById('cameraStatus');
    const toggleButton = document.getElementById('toggleCamera');
    const input = document.getElementById('qrTokenInput');
    const form = document.getElementById('scannerForm');
    const readerId = 'qrReader';

    let scanner = null;
    let running = false;
    let submitting = false;

    const setStatus = (message, type = 'info') => {
        statusBox.className = `alert alert-${type} py-2 px-3 mt-3 mb-0`;
        statusBox.textContent = message;
    };

    const stopCamera = async () => {
        if (!scanner || !running) {
            return;
        }

        toggleButton.disabled = true;
        await scanner.stop();
        scanner.clear();
        running = false;
        toggleButton.disabled = false;
        toggleButton.textContent = 'Start';
        setStatus('Camera stopped. You can still use manual check-in.', 'secondary');
    };

    const submitScan = async decodedText => {
        if (submitting || !decodedText) {
            return;
        }

        submitting = true;
        input.value = decodedText.trim();
        setStatus('QR detected. Checking in...', 'success');
        await stopCamera();
        form.submit();
    };

    const startCamera = async () => {
        if (!window.Html5Qrcode) {
            toggleButton.disabled = true;
            setStatus('QR scanner library could not load. Check internet connection or use manual check-in.', 'warning');
            return;
        }

        try {
            toggleButton.disabled = true;
            scanner = scanner || new Html5Qrcode(readerId);

            const cameras = await Html5Qrcode.getCameras();
            if (!cameras.length) {
                setStatus('No camera found. Use manual check-in or connect a camera.', 'warning');
                toggleButton.disabled = true;
                return;
            }

            const backCamera = cameras.find(camera => /back|rear|environment/i.test(camera.label));
            await scanner.start(
                backCamera?.id || cameras[0].id,
                { fps: 10, qrbox: { width: 220, height: 220 } },
                submitScan
            );

            running = true;
            toggleButton.disabled = false;
            toggleButton.textContent = 'Stop';
            setStatus('Camera ready. Place the pass QR inside the square.', 'success');
        } catch (error) {
            setStatus('Camera could not start. Allow camera permission, then use Start again.', 'danger');
            toggleButton.disabled = false;
            toggleButton.textContent = 'Start';
        }
    };

    toggleButton.addEventListener('click', async () => {
        if (running) {
            await stopCamera();
        } else {
            await startCamera();
        }
    });

    if (navigator.mediaDevices?.getUserMedia) {
        startCamera();
    } else {
        toggleButton.disabled = true;
        setStatus('Camera access is not available in this browser. Use manual check-in instead.', 'warning');
    }
})();
</script>
@endsection
