<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Scanner</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">
<script src="https://unpkg.com/@zxing/library@latest"></script>

<style>
#preview {
  width: 100%;
  border: 2px solid #ccc;
  border-radius: 8px;
}
button {
  width: 100%;
  margin-top: 10px;
}
</style>
</head>

<body>
<div class="container-fluid">
  <div class="row">
    <div class="col-12 text-center mt-2">
      <h5>Scan QR Code</h5>
    </div>

    <div class="col-12">
      <!-- The ZXing library displays the live camera stream in this video element. -->
      <video id="preview" playsinline muted></video>
    </div>

    <div class="col-12">
      <!-- Camera access is started only by a user click; this is required by mobile browsers. -->
      <button id="startScan" type="button" class="btn btn-primary">Start Scan</button>
      <!-- Accessible space for camera-permission and camera-device error messages. -->
      <p id="cameraStatus" class="text-danger mt-2 mb-0" role="alert" aria-live="polite"></p>
    </div>
  </div>
</div>

<script>
// Create one ZXing reader instance. It controls both the camera stream and QR decoding.
const codeReader = new ZXing.BrowserQRCodeReader();

// Cache page elements once so the scanner can update them while it is running.
const videoElement = document.getElementById('preview');
const startButton = document.getElementById('startScan');
const cameraStatus = document.getElementById('cameraStatus');

// Prevent a second button press from opening the camera more than once.
let isScanning = false;

// Convert browser camera errors into messages that a packer can act on.
function showCameraError(error) {
  // Keep the original browser error in DevTools for technical troubleshooting.
  console.error('Unable to start QR camera:', error);

  // Camera APIs are generally unavailable on HTTP production sites; HTTPS is required.
  if (!window.isSecureContext) {
    cameraStatus.textContent = 'Camera access requires HTTPS. Open this page using the secure site URL.';
  // The browser or user has denied the permission prompt.
  } else if (error && (error.name === 'NotAllowedError' || error.name === 'SecurityError')) {
    cameraStatus.textContent = 'Camera permission was blocked. Allow camera access in your browser settings and try again.';
  // The device has no camera that the browser can use.
  } else if (error && error.name === 'NotFoundError') {
    cameraStatus.textContent = 'No camera was found on this device.';
  // Another app, browser tab, or the device camera app currently owns the camera.
  } else if (error && error.name === 'NotReadableError') {
    cameraStatus.textContent = 'The camera is already being used by another app or browser tab. Close it and try again.';
  } else {
    cameraStatus.textContent = 'Unable to start the camera. Please try again.';
  }
}

// Stop a temporary camera stream so ZXing can open the selected camera for scanning.
function stopStream(stream) {
  stream.getTracks().forEach(track => track.stop());
}

// Ask for permission, then return the best available camera device ID.
async function getPreferredCameraId() {
  // This runs from the button-click handler. Mobile browsers require camera permission
  // to be requested from a direct user action, rather than during page load.
  const permissionStream = await navigator.mediaDevices.getUserMedia({
    // Request the outward-facing camera where it is available (usually the back camera).
    video: { facingMode: { ideal: 'environment' } },
    // QR scanning does not require microphone permission.
    audio: false
  });

  // Permission has now been granted. Close this temporary stream before ZXing starts its own.
  stopStream(permissionStream);

  // Device labels are normally available only after permission has been granted.
  const devices = await codeReader.getVideoInputDevices();
  if (!devices.length) {
    throw new DOMException('No video input device found.', 'NotFoundError');
  }

  // Prefer a clearly named back/rear camera. If no label matches, use the first device.
  const backCamera = devices.find(device => /back|rear|environment/i.test(device.label));
  return (backCamera || devices[0]).deviceId;
}

// The complete scan flow starts only when the packer presses Start Scan.
startButton.addEventListener('click', async () => {
  // Ignore repeated taps while permission is being requested or scanning is active.
  if (isScanning) {
    return;
  }

  // Detect older browsers and HTTP contexts that do not expose the camera API.
  if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
    showCameraError(new DOMException('Camera API is unavailable.', 'SecurityError'));
    return;
  }

  // Lock the button to prevent multiple simultaneous camera streams.
  isScanning = true;
  startButton.disabled = true;
  cameraStatus.classList.remove('text-danger');
  cameraStatus.classList.add('text-muted');
  cameraStatus.textContent = 'Requesting camera access...';

  try {
    // Wait until permission and device selection are complete before starting ZXing.
    const selectedDeviceId = await getPreferredCameraId();
    cameraStatus.textContent = 'Point the camera at the QR code.';

    // ZXing repeatedly attempts to decode frames from the live video stream.
    await codeReader.decodeFromVideoDevice(selectedDeviceId, videoElement, result => {
      // Most camera frames do not contain a QR code; keep scanning in that case.
      if (!result) {
        return;
      }

      // A QR code was decoded. Read its value and immediately release the camera.
      const content = result.text;
      codeReader.reset();

      // Encode the scanned value so special characters cannot break the redirect URL.
      window.location.href =
        "<?php echo base_url(); ?>packer/viewscandata/" +
        "<?= $trans_id ?>/" + encodeURIComponent(content);
    });
  } catch (error) {
    // Camera setup failed. Restore the button so the user can correct the issue and retry.
    isScanning = false;
    startButton.disabled = false;
    cameraStatus.classList.remove('text-muted');
    cameraStatus.classList.add('text-danger');
    showCameraError(error);
  }
});
</script>
</body>
</html>
