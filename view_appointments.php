<?php
$page  = 'v_appts';
$title = 'Appointments - Medicare Plus';
include 'includes/header.php';
include 'config/database.php';

$sql = "SELECT a.id, p.name AS patient, d.name AS doctor, d.specialization,
               a.appointment_date, a.notes, a.created_at
        FROM appointments a
        JOIN patients p ON p.id = a.patient_id
        JOIN doctors  d ON d.id = a.doctor_id
        ORDER BY a.appointment_date DESC, a.id DESC";
$result = mysqli_query($conn, $sql);
?>

<section class="appointment-intro">
  <h3>Booked Appointments</h3>
</section>

<section class="appointment-form-section">
  <table class="data-table">
    <thead>
      <tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Notes</th></tr>
    </thead>
    <tbody>
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
      <?php while ($r = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['patient']); ?></td>
          <td><?php echo htmlspecialchars($r['doctor']); ?></td>
          <td><?php echo htmlspecialchars($r['specialization']); ?></td>
          <td><?php echo htmlspecialchars($r['appointment_date']); ?></td>
          <td><?php echo htmlspecialchars($r['notes']); ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No appointments booked yet.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>

<?php include 'includes/footer.php'; ?>
