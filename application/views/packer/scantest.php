<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Scanner</title>

<link rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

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
      <video id="preview" playsinline muted></video>
    </div>

    <div class="col-12">
      <button id="startScan" class="btn btn-primary">
        Start Scan
      </button>
    </div>
  </div>
</div>

<script>
const codeReader = new ZXing.BrowserQRCodeReader();
const videoElement = document.getElementById('preview');
let selectedDeviceId = null;

// Get camera list (allowed without permission)
codeReader.getVideoInputDevices()
.then(videoInputDevices => {

  if (!videoInputDevices.length) {
    alert('No camera found');
    return;
  }

  // ✅ Prefer BACK camera
  selectedDeviceId = videoInputDevices[0].deviceId;

  videoInputDevices.forEach(device => {
    if (device.label.toLowerCase().includes('back')) {
      selectedDeviceId = device.deviceId;
    }
  });
});

// ✅ Start camera ONLY on button click (iOS rule)
document.getElementById('startScan').addEventListener('click', () => {

  if (!selectedDeviceId) {
    alert('Camera not ready');
    return;
  }

  codeReader.decodeFromVideoDevice(
    selectedDeviceId,
    videoElement,
    (result, err) => {
      if (result) {

        let content = result.text;

        // Stop camera
        codeReader.reset();

        // Redirect
        window.location.href =
          "<?php echo base_url(); ?>packer/viewscandata/" +
          "<?= $trans_id ?>/" + content;
      }
    }
  );
});
</script>

</body>
</html>
