<!-- home-footer.php -->
<footer class="site-footer">
    <div class="footer-container">
        <!-- Top Section: Logo + Quick Links + Contact -->
        <div class="footer-top">
            <div class="footer-brand">
                <img src="icon/LOGO.png" alt="SmartSmile Dental Clinic" class="footer-logo">
                <h3>Brade Dental Clinic</h3>
                <p>Your smile, our priority.</p>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="appointments.php">Book Appointment</a></li>
                    <li><a href="account-settings.php">Account Settings</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>Contact Us</h4>
                <p><i class="fas fa-map-marker-alt"></i> Zarate St, San Fabian, 2433 Pangasinan</p>
                <p><i class="fas fa-phone-alt"></i> (+63) 967-528-9922</p>
                <p><i class="fas fa-envelope"></i> rubelinbrade0601@gmail.com</p>
                <div class="social-icons">
                    <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-messenger"></i></a>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Copyright + Business Hours -->
        <div class="footer-bottom">
            <div class="business-hours">
                <h4>Clinic Hours</h4>
                <p>Monday – Friday: 8:00 AM – 5:00 PM</p>
                <p>Saturday: 8:00 AM – 12:00 PM</p>
                <p>Sunday: Closed</p>
            </div>

            <div class="copyright">
                <p>© <?= date("Y") ?> SmartSmile System. All Rights Reserved.</p>
                <p>Designed & Developed with care.</p>
            </div>
        </div>
    </div>
</footer>

<!-- Font Awesome for icons (add if not already in your header) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* Footer Styles */
.site-footer {
    background: #0a4d6e; /* Deep teal/blue – professional dental color */
    color: #e0f7ff;
    padding: 60px 0 30px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-top {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 40px;
    margin-bottom: 50px;
}

.footer-brand img {
    max-width: 140px;
    margin-bottom: 15px;
}

.footer-brand h3 {
    color: #4fc3f7;
    margin: 0 0 10px;
    font-size: 1.6rem;
}

.footer-links h4,
.footer-contact h4,
.business-hours h4 {
    color: #4fc3f7;
    margin-bottom: 20px;
    font-size: 1.3rem;
}

.footer-links ul {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 10px;
}

.footer-links a {
    color: #b0e0ff;
    text-decoration: none;
    transition: color 0.3s;
}

.footer-links a:hover {
    color: #ffffff;
}

.footer-contact p {
    margin: 8px 0;
}

.social-icons a {
    color: white;
    font-size: 1.4rem;
    margin-right: 15px;
    transition: transform 0.3s;
}

.social-icons a:hover {
    transform: scale(1.2);
}

.footer-bottom {
    border-top: 1px solid #1e6a8f;
    padding-top: 30px;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    font-size: 0.95rem;
}

.business-hours p {
    margin: 6px 0;
}

.copyright {
    text-align: center;
    opacity: 0.9;
}

@media (max-width: 768px) {
    .footer-bottom {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
}
</style>