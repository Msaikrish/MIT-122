<?php
$page  = 'reg_doctor';
$title = 'Register Doctor - Medicare Plus';
include 'includes/header.php';
include 'config/database.php';

$message = '';
if (isset($_POST['submit'])) {
    $name    = trim($_POST['name']           ?? '');
    $spec    = trim($_POST['specialization'] ?? '');
    $contact = trim($_POST['contact']        ?? '');

    if ($name === '') {
        $message = '<p class="msg error">Please enter the doctor\'s name.</p>';
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO doctors (name, specialization, contact) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sss', $name, $spec, $contact);
        if (mysqli_stmt_execute($stmt)) {
            $message = '<p class="msg success">Doctor registered successfully!</p>';
        } else {
            $message = '<p class="msg error">Error: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<section class="appointment-intro">
  <h3>Register a New Doctor</h3>
  <p>Add a doctor to the hospital directory.</p>
</section>

<section class="appointment-form-section">
  <?php echo $message; ?>
  <form class="appointment-form" method="POST">
    <div class="form-row">
      <label>Full Name:</label>
      <input type="text" name="name" required>
    </div>
    <div class="form-row">
      <label>Specialization:</label>
      <input type="text" name="specialization" placeholder="e.g. Cardiology">
    </div>
    <div class="form-row">
      <label>Contact:</label>
      <input type="text" name="contact" placeholder="Phone or email">
    </div>
    <div class="form-submit">
      <button type="submit" name="submit" class="btn">Register Doctor</button>
    </div>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
