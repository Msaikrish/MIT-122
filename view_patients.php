<?php
$page  = 'v_patients';
$title = 'Patient List - Medicare Plus';
include 'includes/header.php';
include 'config/database.php';

$result = mysqli_query($conn, "SELECT id, name, age, gender, contact, created_at FROM patients ORDER BY id DESC");
?>

<section class="appointment-intro">
  <h3>Registered Patients</h3>
  <p>All patient records currently in the system.</p>
</section>

<section class="appointment-form-section">
  <table class="data-table">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th><th>Registered</th></tr>
    </thead>
    <tbody>
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
      <?php while ($r = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo (int)$r['age']; ?></td>
          <td><?php echo htmlspecialchars($r['gender']); ?></td>
          <td><?php echo htmlspecialchars($r['contact']); ?></td>
          <td><?php echo htmlspecialchars($r['created_at']); ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6">No patients registered yet.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>

<?php include 'includes/footer.php'; ?>
