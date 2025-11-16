<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Entry + Human Detection</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Tailwind (Optional) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        video, canvas, img {
            width: 100%;
            border-radius: 10px;
        }
        #capturedImage {
            border: 3px solid #4B5563;
        }
        .camera-area {
            position: relative;
        }
        #canvas {
            position: absolute;
            top: 0;
            left: 0;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="container mt-5 p-4 bg-white rounded shadow-lg">
    <h2 class="text-center text-2xl font-bold mb-4 text-gray-700">
        Visitor Entry + Human Detection
    </h2>

    <div class="row g-4">

        <!-- Visitor Form -->
        <div class="col-md-6">
            <form id="visitorForm" action="save.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input name="name" required type="text" class="form-control" placeholder="Enter full name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input name="phone" required type="tel" class="form-control" placeholder="Enter phone number">
                </div>

                <div class="mb-3">
                    <label class="form-label">Purpose of Visit</label>
                    <input name="purpose" required type="text" class="form-control" placeholder="Purpose of visit">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" required class="form-control" placeholder="Enter address"></textarea>
                </div>

                <input type="hidden" id="photoInput" name="photo">

                <button type="submit" class="btn btn-primary w-100 mt-3">
                    Submit Entry
                </button>

            </form>
        </div>

        <!-- Camera + Human Detection -->
        <div class="col-md-6 text-center">

            <div class="camera-area mb-3">
                <video id="video" autoplay></video>
                <canvas id="canvas"></canvas>
            </div>

            <button id="captureBtn" class="btn btn-success w-100">
                Capture Photo Manually
            </button>

            <h5 class="mt-4 text-lg font-bold">Captured Photo:</h5>
            <img id="capturedImage" src="">
        </div>
    </div>
</div>

<!-- TensorFlow + COCO SSD -->
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@3.9.0"></script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/coco-ssd"></script>

<script>
let video = document.getElementById("video");
let canvas = document.getElementById("canvas");
let ctx = canvas.getContext("2d");
let capturedImage = document.getElementById("capturedImage");

// Access Camera
navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => { video.srcObject = stream; })
    .catch(() => alert("Camera not accessible!"));

// Load Model
let model;
cocoSsd.load().then(m => {
    model = m;
    detectFrame();
});

// Live Human Detection
function detectFrame() {
    model.detect(video).then(predictions => {
        drawPredictions(predictions);

        const humanDetected = predictions.some(p => p.class === "person" && p.score > 0.60);
        if (humanDetected) autoCapture();  

        requestAnimationFrame(detectFrame);
    });
}

// Draw bounding boxes
function drawPredictions(predictions) {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    predictions.forEach(p => {
        if (p.class === "person" && p.score > 0.60) {
            ctx.lineWidth = 3;
            ctx.strokeStyle = "lime";
            ctx.font = "18px Arial";
            ctx.fillStyle = "lime";

            ctx.beginPath();
            ctx.rect(...p.bbox);
            ctx.stroke();
            ctx.fillText("Human: " + Math.round(p.score * 100) + "%", p.bbox[0], p.bbox[1] - 5);
        }
    });
}

// Auto Capture when human detected
let autoCaptured = false;

function autoCapture() {
    if (autoCaptured) return;
    autoCaptured = true;

    setTimeout(() => { autoCaptured = false; }, 4000);

    capturePhoto();
}

// Manual Capture
$("#captureBtn").click(() => capturePhoto());

// Capture Photo Function
function capturePhoto() {
    let tempCanvas = document.createElement("canvas");
    tempCanvas.width = video.videoWidth;
    tempCanvas.height = video.videoHeight;
    
    let ctx2 = tempCanvas.getContext("2d");
    ctx2.drawImage(video, 0, 0, tempCanvas.width, tempCanvas.height);

    let imgData = tempCanvas.toDataURL("image/png");
    capturedImage.src = imgData;

    $("#photoInput").val(imgData);
}
</script>

</body>
</html>
