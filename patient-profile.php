<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// Fetch visit history from archive table
$visits = [];
$sql = "
    SELECT
        GROUP_CONCAT(
            ap.description COLLATE utf8mb4_general_ci
            ORDER BY ap.id
            SEPARATOR ', '
        ) AS service,
        a.amount_paid,
        a.created_at,
        a.status
    FROM archive a
    LEFT JOIN archive_procedures ap
        ON ap.archive_id = a.id
    WHERE a.patient_name = ?
    GROUP BY
        a.id,
        a.amount_paid,
        a.created_at,
        a.status

    UNION ALL

    SELECT
        service,
        NULL AS amount_paid,
        appointment_datetime AS created_at,
        status
    FROM official
    WHERE patient_name = ?

    UNION ALL

    SELECT
        service,
        NULL AS amount_paid,
        appointment_datetime AS created_at,
        status
    FROM appointments
    WHERE patient_name = ?

    ORDER BY created_at DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "<pre>";
    echo $conn->errno . "\n";
    echo $conn->error;
    echo "</pre>";
}

$stmt->bind_param("sss", $patient_name, $patient_name, $patient_name); // bind for all three
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $visits[] = $row;
}

$stmt->close();
?>

<style>
.btn-delete {
    margin-top:15px;
    background:#dc3545;
    color:#fff;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    cursor:pointer;
    transition:.5s;
}

.btn-delete:hover {
    background:#bb2d3b;
}
</style>

<div class="profile-modern">
    
    <div class="profile-grid">
        <div class="profile-card">
            <span>Email</span>
            <strong><?php echo htmlspecialchars($email); ?></strong>
        </div>

        <div class="profile-card">
            <span>Contact</span>
            <strong><?php echo htmlspecialchars($contact); ?></strong>
        </div>

        <div class="profile-card wide">
            <span>Address</span>
            <strong><?php echo htmlspecialchars($address); ?></strong>
        </div>

        <div class="profile-card">
            <span>Profile Created</span>
            <strong><?php echo date("F j, Y", strtotime($created_at)); ?></strong>
        </div>
        
        <div class="profile-actions">
            <button type="button" class="add-btn print-profile-btn">
                Print Profile
            </button>
        </div>
    </div>

    <div class="history-dropdowns">
        
        <button type="button" class="history-toggle" onclick="toggleHistory('medicalHistory')">
            Dental & Medical History <span>See more</span>
        </button>
        
        <div class="history-image-box" id="medicalHistory">
            
            <?php
            $sql = mysqli_query($conn,"
                SELECT *
                FROM patient_medical_history
                WHERE patient_id=$id
                ORDER BY uploaded_at DESC
                ");
                
            $images=[];

            while($img=mysqli_fetch_assoc($sql)){
                $images[]=$img;
            }
            ?>
            
            <?php if (!empty($images)): ?>
            
            <img
                id="historyImage"
                src="<?= htmlspecialchars($images[0]['image_path']) ?>"
                class="zoomable-image"
                onclick="openImageModal(this.src)">
                
            <div class="gallery-controls">

                <button
                    type="button"
                    class="btn-view"
                    onclick="previousImage()">
                    ◀ Prev
                </button>
            
                <span id="counter">
                    1 / <?= count($images) ?>
                </span>
            
                <button
                    type="button"
                    class="btn-view"
                    onclick="nextImage()">
                    Next ▶
                </button>
            
            </div>
            
            <!-- Delete medical history -->
            <form
                action="actions/delete-medical-history.php"
                method="POST"
                onsubmit="return confirm('Remove this Dental & Medical History image?');">
    
                <input type="hidden" name="patient_id" value="<?= $id; ?>">
    
                <button style="margin-bottom: 15px;" type="submit" class="btn-delete">
                    Remove Image
                </button>
    
            </form>
            
            <?php else: ?>
            
            <p>No Dental & Medical History uploaded.</p>

            <?php endif; ?>
        
    <form action="actions/upload-medical-history.php" method="POST" enctype="multipart/form-data" class="historyUploadForm">
    <input type="hidden" name="patient_id" value="<?php echo $id; ?>">
    <input type="hidden" name="camera_capture" class="cameraCapture">

    <div class="upload-placeholder">

        <label class="btn-view">
            Choose File
            <input
                type="file"
                class="galleryInput"
                name="gallery_image[]"
                multiple
                accept="image/*"
                hidden>
        </label>

        <button type="button" class="btn-view openCameraBtn">
            Use Camera
        </button>

        <div class="cameraContainer" style="display:none; margin-top:15px;">
            <video class="cameraVideo" autoplay playsinline width="300"></video>

            <br><br>

            <button type="button" style="margin-bottom: 5px;" class="btn-view captureBtn" disabled>
                Capture Photo
            </button>

            <canvas class="cameraCanvas" style="display:none;"></canvas>

            <img class="previewImage"
                 style="display:none; max-width:300px; margin-top:10px;">
        </div>

        <button type="submit" class="btn-view uploadBtn" disabled>
            Upload Image
        </button>
    </div>
</form>
        
        </div>
    
    </div>
    
    <h3 class="history-title">Appointment History</h3>

    <div class="history-list">
        <?php if (!empty($visits)): ?>
            <?php foreach ($visits as $visit): ?>
                <div class="history-item">
                    <div class="history-dot"></div>

                    <div class="history-content">
                        <div class="history-top">
                            <strong>
                                <?= !empty($visit['amount_paid']) ? '₱' . number_format($visit['amount_paid'], 2) : '—'; ?>
                            </strong>
                        
                            <span class="status-pill status-<?php echo strtolower($visit['status']); ?>">
                                <?php echo strtoupper(htmlspecialchars($visit['status'])); ?>
                            </span>
                        </div>
                        
                        <p><strong>Procedure:</strong> <?= htmlspecialchars($visit['service'] ?: '—'); ?></p>
                        
                        <p>
                            <?= date("F j, Y", strtotime($visit['created_at'])); ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-history">
                No appointments found
            </div>
        <?php endif; ?>
    </div>
    
<!-- Uploading of images -->
<script>
document.querySelectorAll('.historyUploadForm').forEach(function(form) {
    let stream = null;

    const galleryInput = form.querySelector('.galleryInput');
    const cameraCapture = form.querySelector('.cameraCapture');
    const uploadBtn = form.querySelector('.uploadBtn');
    const openCameraBtn = form.querySelector('.openCameraBtn');
    const cameraContainer = form.querySelector('.cameraContainer');
    const cameraVideo = form.querySelector('.cameraVideo');
    const captureBtn = form.querySelector('.captureBtn');
    const cameraCanvas = form.querySelector('.cameraCanvas');
    const previewImage = form.querySelector('.previewImage');

    galleryInput.addEventListener('change', function () {
        cameraCapture.value = "";
        previewImage.style.display = "none";
        uploadBtn.disabled = galleryInput.files.length === 0;
    });

    openCameraBtn.addEventListener('click', async function () {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            alert("Camera is not supported on this browser.");
            return;
        }

        try {
           stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: "environment"
                },
                audio: false
            });

            cameraContainer.style.display = "block";
            cameraVideo.srcObject = stream;

            cameraVideo.onloadedmetadata = function () {
                cameraVideo.play();
                captureBtn.disabled = false;
            };

        } catch (err) {
            alert("Camera access failed: " + err.message);
            console.log(err);
        }
    });

    captureBtn.addEventListener('click', function () {
        if (cameraVideo.videoWidth === 0 || cameraVideo.videoHeight === 0) {
            alert("Camera is still loading. Please wait.");
            return;
        }

        cameraCanvas.width = cameraVideo.videoWidth;
        cameraCanvas.height = cameraVideo.videoHeight;

        const ctx = cameraCanvas.getContext('2d');
        ctx.drawImage(cameraVideo, 0, 0, cameraCanvas.width, cameraCanvas.height);

        const imageData = cameraCanvas.toDataURL('image/jpeg', 0.9);

        cameraCapture.value = imageData;
        galleryInput.value = "";

        previewImage.src = imageData;
        previewImage.style.display = "block";

        uploadBtn.disabled = false;

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }

        captureBtn.disabled = true;
    });
});

const images = <?= json_encode($images); ?>;

let index = 0;

function showImage(){

    document.getElementById("historyImage").src =
        images[index].image_path;

    document.getElementById("counter").innerHTML =
        (index+1)+" / "+images.length;
}

function nextImage(){

    if(index<images.length-1){
        index++;
        showImage();
    }
}

function previousImage(){

    if(index>0){
        index--;
        showImage();
    }
}

if (images.length > 0) {
    showImage();
}
</script>
</div>
