<?php 
include('../includes/header.php');

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Aligned variables to match the HTML names below perfectly
    $first_name = trim(filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_SPECIAL_CHARS));
    $last_name = trim(filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

    if (empty($first_name) || empty($last_name) || empty($message)) {
        $error_message = "All form fields are mandatory. Please fill them out.";
    } elseif (!$email) {
        $error_message = "Please enter a valid email address format.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $first_name) || !preg_match("/^[a-zA-Z\s]+$/", $last_name)) {
        $error_message = "Names must contain letters only.";
    } else {
        $success_message = "Thank you, " . $first_name . "! Your message has been sent successfully. Our team will contact you soon.";
    }
}
?>

<main class="contact-page">
<section class="contact-container">
    <div class="contact-info">
        <h1>Contact Us</h1>
        <p>Have a question about MeowMart products or orders?
            Send us a message and our team will get back to you.
        </p>
        <div class="contact-details-list">
            <div class="contact-detail-item">
                <i class="bi bi-envelope"></i>
                <span>support@meowmart.com</span>
            </div>
            <div class="contact-detail-item">
                <i class="bi bi-telephone"></i>
                <span>+60 3-1234 5678</span>
            </div>
            <div class="contact-detail-item">
                <i class="bi bi-geo-alt"></i>
                <span>Cyberjaya, Selangor, Malaysia</span>
            </div>
        </div>
    </div>

    <div class="form-wrapper" style="flex: 1.2; width: 100%;">
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form id="contactForm" class="contact-form" action="contact.php" method="POST" novalidate>
            <div class="form-row">
                <div class="input-group">
                    <input type="text" id="firstName" name="first_name" placeholder="First Name" required>
                    <span class="error-msg" id="firstNameErr"></span>
                </div>
                <div class="input-group">
                    <input type="text" id="lastName" name="last_name" placeholder="Last Name" required>
                    <span class="error-msg" id="lastNameErr"></span>
                </div>
            </div>
            
            <div class="input-group">
                <input type="email" id="email" name="email" placeholder="Email Address" required>
                <span class="error-msg" id="emailErr"></span>
            </div>

            <div class="input-group">
                <textarea id="message" name="message" placeholder="Type your message here..." rows="6" required></textarea>
                <span class="error-msg" id="messageErr"></span>
            </div>

            <button type="submit" class="contact-submit-btn">Send Message</button>
        </form>
    </div>
</section>
</main>

<script src="/MeowMart/assets/js/validation.js"></script>

<?php include('../includes/footer.php'); ?>