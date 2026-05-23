<?php
$page  = 'home';
$title = 'Medicare Plus Hospital - Home';
include 'includes/header.php';
?>

<section class="hero">
  <img src="images/hero-hospital1.jpg" class="hero-img" style="display:block;">
  <img src="images/hero-hospital2.jpg" class="hero-img">
  <img src="images/hero-hospital3.jpg" class="hero-img">
  <div class="hero-text">
    <h2>Welcome to Medicare Plus Hospital</h2>
    <p>Delivering world-class healthcare with compassion and innovation.</p>
    <a href="appointments.php" class="btn">Book Appointment</a>
  </div>
</section>

<section class="intro">
  <h3>About Our Hospital</h3>
  <p>At Medicare Plus Hospital, we are dedicated to delivering exceptional patient care
     and advanced medical treatments with compassion and innovation.</p>
</section>

<section class="highlights">
  <div class="card">
    <h4>24/7 Emergency</h4>
    <p>Round-the-clock emergency care with skilled professionals and modern facilities.</p>
  </div>
  <div class="card">
    <h4>Expert Doctors</h4>
    <p>Our doctors are highly qualified specialists in their respective fields.</p>
  </div>
  <div class="card">
    <h4>Modern Labs</h4>
    <p>State-of-the-art diagnostic and surgical equipment for accurate results.</p>
  </div>
</section>

<script>
let slideIndex = 0;
const slides = document.querySelectorAll(".hero-img");

function showSlides() {
  slides.forEach(s => {
    s.style.display = "none";
    s.style.opacity = "0";
  });
  slideIndex = (slideIndex + 1) > slides.length ? 1 : slideIndex + 1;
  slides[slideIndex - 1].style.display = "block";
  setTimeout(() => { slides[slideIndex - 1].style.opacity = "1"; }, 50);
  setTimeout(showSlides, 4000);
}

document.addEventListener("DOMContentLoaded", () => {
  slides.forEach(s => {
    s.style.transition = "opacity 0.8s ease-in-out";
  });
  showSlides();
});
</script>

<?php include 'includes/footer.php'; ?>
