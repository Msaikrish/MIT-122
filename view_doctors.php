<?php
$page  = 'v_doctors';
$title = 'Doctor List - Medicare Plus';
include 'includes/header.php';
include 'config/database.php';

$result = mysqli_query($conn, "SELECT id, name, specialization, contact FROM doctors ORDER BY id DESC");
?>

<section class="appointment-intro">
  <h3>Registered Doctors</h3>
</section>

<section class="appointment-form-section">
  <table class="data-table">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Specialization</th><th>Contact</th></tr>
    </thead>
    <tbody>
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
      <?php while ($r = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo htmlspecialchars($r['specialization']); ?></td>
          <td><?php echo htmlspecialchars($r['contact']); ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="4">No doctors registered yet.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>

<?php include 'includes/footer.php'; ?>
