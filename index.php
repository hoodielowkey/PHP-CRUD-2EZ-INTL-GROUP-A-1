<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error = "";
if (isset($_SESSION['user_name'])) {
    header("Location: dashboard.php");
    exit();
} elseif (isset($_SESSION['user_email'])) {
    header("Location: mob-dashboard.php");
    exit();
}
?>

<style>
    .password-wrapper {
    position: relative;
    width: 100%;
}

.password-wrapper input {
    padding-right: 60px;
    box-sizing: border-box;
}

.show-password-btn {
    position: absolute;
    right: 50px;
    top: 50%;
    transform: translateY(-50%);

    border: none;
    background: transparent;
    color: #666;

    font-size: 13px;
    cursor: pointer;
    padding: 4px 6px;
}

.show-password-btn:hover {
    color: #222;
}
</style>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/index.css?v=<?php echo time(); ?>">
    <title>Welcome to our clinic!</title>
</head>
<body>
    <?php include 'header.php'; ?>

    <!-- Start of Main Content -->
    <main class="main-content">
        
        <!-- Start of Left Box -->
        <div class="left-box">
            <div class="carousel">
                <div class="carousel-item active"><img src="icon/LOGO.png" alt="Home">
                </div>
                
                <div class="carousel-item doctor-slide">
                    <div class="staff-member">
                        <img src="icon/staff.png" alt="Dentist 1">
                        <p>Dentist 1</p>
                    </div>
                    <div class="staff-member">
                        <img src="icon/staff.png" alt="Dentist 2">
                        <p>Dentist 2</p>
                    </div>
                    <div class="staff-member">
                        <img src="icon/staff.png" alt="Receptionist">
                        <p>Receptionist</p>
                    </div>
                </div>
                
                <div class="carousel-item">
                    
                    <div class="services-list">
                        <?php
                        include "config/connOnly.php";
                        
                        $result = mysqli_query($conn, "SELECT service_name FROM services WHERE active = 'yes' ORDER BY id ASC");
                
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $name = htmlspecialchars($row['service_name']);
                                echo '<div class="service-item">';
                                echo '<h4>' . $name . '</h4>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p style="text-align:center; color:#777; grid-column: 1 / -1;">No active services available at the moment.</p>';
                        }
                        ?>
                    </div>
                </div>
                
                <div class="carousel-item">
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1916.4743347667395!2d120.402771!3d16.119956!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33916ff241740fcf%3A0xf57353641a1ea037!2sBRADE%20DENTAL%20CLINIC!5e0!3m2!1sen!2sph!4v1754931521997!5m2!1sen!2sph" 
                        style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                </div>
                
                <div class="carousel-item contact-slide">
                    <p>CONTACT US</p>
                    <p>Email: rubelinbrade0601@gmail.com | Phone: (+63) 967-528-9922</p>
                    <p>Address: Zarate St, San Fabian, 2433 Pangasinan</p>
                </div>

                <div class="carousel-controls">
                    <button data-slide="0" class="active"></button>
                    <button data-slide="1"></button>
                    <button data-slide="2"></button>
                    <button data-slide="3"></button>
                    <button data-slide="4"></button>
                </div>
            </div>
        </div>
        <!-- End of left box -->
        
        <!-- Start of login container -->
        <div class="login-container">
            <h2>Login</h2>
            <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form action="mob-auth.php" method="post">
                <div class="input-group">
                    <label for="Email">Email or username</label>
                    <input type="text" name="username" id="username" placeholder="Enter email or username" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            placeholder="Enter password" 
                            required
                        >
                
                        <button 
                            type="button" 
                            class="show-password-btn" 
                            id="showPasswordBtn"
                        >
                            Show
                        </button>
                    </div>
                </div>
                <button class="btn" type="submit">Login</button>
            </form>
            <br>
            
            <label>Book Appointment Now! <a href="book-appointment.php">Click here</a></label>
        </div>
        <!-- End of login container -->
        
    </main>
    <!-- End of main content -->

    <?php include 'footer.php'; ?>

    <script>
    const passwordInput = document.getElementById("password");
    const showPasswordBtn = document.getElementById("showPasswordBtn");
    
    showPasswordBtn.addEventListener("click", () => {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            showPasswordBtn.textContent = "Hide";
        } else {
            passwordInput.type = "password";
            showPasswordBtn.textContent = "Show";
        }
    });        
        
    document.addEventListener("DOMContentLoaded", () => {
        const slides = document.querySelectorAll(".carousel-item");
        const buttons = document.querySelectorAll(".carousel-controls button");
        let currentIndex = 0;
        let intervalTime = 5000; // 5 seconds
        let autoSlide;

        function showSlide(index) {
            // remove active from all
            slides.forEach(slide => slide.classList.remove("active"));
            buttons.forEach(b => b.classList.remove("active"));

            // activate current
            slides[index].classList.add("active");
            buttons[index].classList.add("active");
            currentIndex = index;
        }

        // manual controls
        buttons.forEach((btn, i) => {
            btn.addEventListener("click", () => {
                showSlide(i);
                resetAutoSlide(); // restart timer when manually clicked
            });
        });

        // auto-slide
        function startAutoSlide() {
            autoSlide = setInterval(() => {
                let nextIndex = (currentIndex + 1) % slides.length;
                showSlide(nextIndex);
            }, intervalTime);
        }

        function resetAutoSlide() {
            clearInterval(autoSlide);
            startAutoSlide();
        }

        // start when page loads
        startAutoSlide();
    });
    </script>

</body>
</html>
