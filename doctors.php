<?php
$page  = 'doctors';
$title = 'Our Doctors - Medicare Plus Hospital';
include 'includes/header.php';
include 'config/database.php';

$result = mysqli_query($conn, "SELECT name, specialization, contact FROM doctors ORDER BY name ASC");
?>

<section class="intro">
  <h3>Our Doctors</h3>
  <p>Meet our team of qualified specialists.</p>
</section>

<section class="appointment-form-section">
  <table class="data-table">
    <thead>
      <tr><th>Name</th><th>Specialization</th><th>Contact</th></tr>
    </thead>
    <tbody>
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['specialization']); ?></td>
          <td><?php echo htmlspecialchars($row['contact']); ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="3">No doctors registered yet.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</section>

<?php include 'includes/footer.php'; ?>
