<?php
$page  = 'appointments';
$title = 'Book Appointment - Medicare Plus';
include 'includes/header.php';
include 'config/database.php';

$message = '';
if (isset($_POST['submit'])) {
    $pid  = (int)($_POST['patient_id'] ?? 0);
    $did  = (int)($_POST['doctor_id']  ?? 0);
    $date = trim($_POST['date']        ?? '');
    $notes= trim($_POST['notes']       ?? '');

    if ($pid <= 0 || $did <= 0 || $date === '') {
        $message = '<p class="msg error">Please choose a patient, doctor and date.</p>';
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO appointments (patient_id, doctor_id, appointment_date, notes)
             VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iiss', $pid, $did, $date, $notes);
        if (mysqli_stmt_execute($stmt)) {
            $message = '<p class="msg success">Appointment booked successfully!</p>';
        } else {
            $message = '<p class="msg error">Error: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
        }
        mysqli_stmt_close($stmt);
    }
}

$patients = mysqli_query($conn, "SELECT id, name FROM patients ORDER BY name");
$doctors  = mysqli_query($conn, "SELECT id, name, specialization FROM doctors ORDER BY name");
?>

<section class="appointment-intro">
  <h3>Book an Appointment</h3>
  <p>Select a registered patient and doctor, then choose a date.</p>
</section>

<section class="appointment-form-section">
  <?php echo $message; ?>
  <form class="appointment-form" method="POST">
    <div class="form-row">
      <label>Patient:</label>
      <select name="patient_id" required>
        <option value="">-- Select Patient --</option>
        <?php while ($p = mysqli_fetch_assoc($patients)): ?>
          <option value="<?php echo (int)$p['id']; ?>">
            <?php echo htmlspecialchars($p['name']); ?> (ID: <?php echo (int)$p['id']; ?>)
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-row">
      <label>Doctor:</label>
      <select name="doctor_id" required>
        <option value="">-- Select Doctor --</option>
        <?php while ($d = mysqli_fetch_assoc($doctors)): ?>
          <option value="<?php echo (int)$d['id']; ?>">
            <?php echo htmlspecialchars($d['name']); ?>
            <?php if (!empty($d['specialization'])): ?>
              — <?php echo htmlspecialchars($d['specialization']); ?>
            <?php endif; ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-row">
      <label>Date:</label>
      <input type="date" name="date" required>
    </div>
    <div class="form-row">
      <label>Notes:</label>
      <textarea name="notes" rows="3" placeholder="Optional notes"></textarea>
    </div>
    <div class="form-submit">
      <button type="submit" name="submit" class="btn">Book Appointment</button>
    </div>
  </form>
  <p style="margin-top:1em;">
    No patient registered yet?
    <a href="register_patient.php">Register a patient</a> first.
  </p>
</section>

<?php include 'includes/footer.php'; ?>
