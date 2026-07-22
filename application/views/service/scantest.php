<!doctype html>
<html lang="en-US">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>QR Scanner</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">

<style>
#preview {
  width: 100%;
  height: auto;
  border: 2px solid #ccc;
  border-radius: 8px;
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
      <video id="preview" playsinline></video>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

<!-- ZXING LIBRARY -->
<script src="https://unpkg.com/@zxing/library@latest"></script>

<script>
const codeReader = new ZXing.BrowserQRCodeReader();
const videoElement = document.getElementById('preview');

codeReader.getVideoInputDevices()
.then(videoInputDevices => {

  if (videoInputDevices.length === 0) {
    alert('No camera found');
    return;
  }

  // Prefer back camera
  let selectedDeviceId = videoInputDevices[0].deviceId;
  videoInputDevices.forEach(device => {
    if (device.label.toLowerCase().includes('back')) {
      selectedDeviceId = device.deviceId;
    }
  });

  codeReader.decodeFromVideoDevice(
    selectedDeviceId,
    videoElement,
    (result, err) => {
      if (result) {

        let content = result.text; // SAME VARIABLE NAME

        // STOP CAMERA
        codeReader.reset();

        // SAME REDIRECT LOGIC AS YOUR CODE
        window.location.href =
          "<?php echo base_url(); ?>service/viewscandata/"
          + "<?= $bs_id ?>/"
          + "<?= $cus_gri_id ?>/"
          + content;
      }
    }
  );
})
.catch(err => {
  console.error(err);
  alert(err);
});
</script>

</body>
</html>
