<?php
$page = $page ?? '';
$title = $title ?? 'Medicare Plus Hospital';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($title); ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <div class="logo-title">
      <img src="images/logo.png" alt="Hospital Logo" class="logo">
      <h1>Medicare Plus Hospital</h1>
    </div>
    <nav>
      <ul class="menu">
        <li><a href="index.php" class="<?php echo $page==='home'?'active':''; ?>">Home</a></li>
        <li><a href="about.php" class="<?php echo $page==='about'?'active':''; ?>">About</a></li>
        <li><a href="doctors.php" class="<?php echo $page==='doctors'?'active':''; ?>">Doctors</a></li>
        <li><a href="services.php" class="<?php echo $page==='services'?'active':''; ?>">Services</a></li>
        <li>
          <a href="#" class="<?php echo in_array($page, ['reg_patient','reg_doctor','appointments'])?'active':''; ?>">Register</a>
          <ul class="dropdown">
            <li><a href="register_patient.php">Register Patient</a></li>
            <li><a href="register_doctor.php">Register Doctor</a></li>
            <li><a href="appointments.php">Book Appointment</a></li>
          </ul>
        </li>
        <li>
          <a href="#" class="<?php echo in_array($page, ['v_patients','v_doctors','v_appts'])?'active':''; ?>">Records</a>
          <ul class="dropdown">
            <li><a href="view_patients.php">View Patients</a></li>
            <li><a href="view_doctors.php">View Doctors</a></li>
            <li><a href="view_appointments.php">View Appointments</a></li>
          </ul>
        </li>
        <li><a href="contact.php" class="<?php echo $page==='contact'?'active':''; ?>">Contact</a></li>
      </ul>
    </nav>
  </header>
  <main>
