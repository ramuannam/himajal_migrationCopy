<!-- canvas_view.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Canvas Image Draw</title>
</head>
<body>
    <canvas id="myCanvas" width="500" height="500" style="border:1px solid black;"></canvas>


    <button onclick="saveCanvasImage()">Save Image to Database</button>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // drawCanvas.js
        const canvas = document.getElementById('myCanvas');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;
        let lastX = 0;
        let lastY = 0;

        canvas.addEventListener('mousedown', (e) => {
            isDrawing = true;
            [lastX, lastY] = [e.offsetX, e.offsetY];
        });

        canvas.addEventListener('mousemove', draw);

        canvas.addEventListener('mouseup', () => isDrawing = false);
        canvas.addEventListener('mouseout', () => isDrawing = false);

        function draw(e) {
            if (!isDrawing) return;
            ctx.beginPath();
            ctx.moveTo(lastX, lastY);
            ctx.lineTo(e.offsetX, e.offsetY);
            ctx.stroke();
            [lastX, lastY] = [e.offsetX, e.offsetY];
        }

        function saveCanvasImage() {
            const imageData = canvas.toDataURL(); // Convert canvas image to base64 data
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url('service/drawdata'); ?>',
                data: { image_data: imageData },
                success: function (response) {
                    alert('Image saved successfully.');
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    alert('Failed to save image.');
                }
            });
        }
    </script>
</body>
</html>