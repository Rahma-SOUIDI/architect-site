<?php include 'header.php'; ?>

<section class="contact-section">

<h1>Contact Us</h1>

<form action="send.php" method="POST">

<input type="text" name="name" placeholder="Your Name" required>

<input type="email" name="email" placeholder="Your Email" required>

<textarea name="message" placeholder="Your Message"></textarea>

<button type="submit">Send Message</button>

</form>

</section>

<?php include 'footer.php'; ?>