<?php
$page  = 'reg_patient';
$title = 'Register Patient - Medicare Plus';
include 'includes/header.php';
include 'config/database.php';

$message = '';
if (isset($_POST['submit'])) {
    $name    = trim($_POST['name']    ?? '');
    $age     = (int)($_POST['age']    ?? 0);
    $gender  = trim($_POST['gender']  ?? '');
    $contact = trim($_POST['contact'] ?? '');

    if ($name === '' || $age <= 0) {
        $message = '<p class="msg error">Please enter a valid name and age.</p>';
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO patients (name, age, gender, contact) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'siss', $name, $age, $gender, $contact);
        if (mysqli_stmt_execute($stmt)) {
            $message = '<p class="msg success">Patient registered successfully!</p>';
        } else {
            $message = '<p class="msg error">Error: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<section class="appointment-intro">
  <h3>Register a New Patient</h3>
  <p>Fill in the patient's details to add them to our records.</p>
</section>

<section class="appointment-form-section">
  <?php echo $message; ?>
  <form class="appointment-form" method="POST">
    <div class="form-row">
      <label>Full Name:</label>
      <input type="text" name="name" required>
    </div>
    <div class="form-row">
      <label>Age:</label>
      <input type="number" name="age" min="0" max="130" required>
    </div>
    <div class="form-row">
      <label>Gender:</label>
      <select name="gender">
        <option value="">-- Select --</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
    </div>
    <div class="form-row">
      <label>Contact:</label>
      <input type="text" name="contact" placeholder="Phone or email">
    </div>
    <div class="form-submit">
      <button type="submit" name="submit" class="btn">Register Patient</button>
    </div>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
