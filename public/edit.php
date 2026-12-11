<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = :id");
$stmt->execute([':id' => $id]);
$appointment = $stmt->fetch();

if (!$appointment) {
    header('Location: index.php');
    exit;
}

$errors = [];
$patient_name     = $appointment['patient_name'];
$patient_age      = $appointment['patient_age'];
$patient_phone    = $appointment['patient_phone'];
$visit_reason     = $appointment['visit_reason'];
$appointment_date = $appointment['appointment_date'];
$appointment_time = substr($appointment['appointment_time'], 0, 5);
$status           = $appointment['status'];
$doctor_notes     = $appointment['doctor_notes'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name     = trim($_POST['patient_name'] ?? '');
    $patient_age      = (int)($_POST['patient_age'] ?? 0);
    $patient_phone    = trim($_POST['patient_phone'] ?? '');
    $visit_reason     = trim($_POST['visit_reason'] ?? '');
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $status           = trim($_POST['status'] ?? 'Scheduled');
    $doctor_notes     = trim($_POST['doctor_notes'] ?? '');

    if ($patient_name === '') $errors[] = 'Patient full name is required.';
    if ($patient_age < 0 || $patient_age > 130) $errors[] = 'Please enter a valid patient age.';
    if ($patient_phone === '') $errors[] = 'Patient contact phone is required.';
    if ($visit_reason === '') $errors[] = 'Reason for visit is required.';
    if ($appointment_date === '') $errors[] = 'Appointment date is required.';
    if ($appointment_time === '') $errors[] = 'Appointment time is required.';

    $allowedStatuses = ['Scheduled', 'In Consultation', 'Completed', 'Cancelled'];
    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'Invalid appointment status selected.';
    }

    if (empty($errors)) {
        $updateStmt = $pdo->prepare("
            UPDATE appointments SET
                patient_name = :patient_name,
                patient_age = :patient_age,
                patient_phone = :patient_phone,
                visit_reason = :visit_reason,
                appointment_date = :appointment_date,
                appointment_time = :appointment_time,
                status = :status,
                doctor_notes = :doctor_notes
            WHERE id = :id
        ");
        $updateStmt->execute([
            ':patient_name'     => $patient_name,
            ':patient_age'      => $patient_age,
            ':patient_phone'    => $patient_phone,
            ':visit_reason'     => $visit_reason,
            ':appointment_date' => $appointment_date,
            ':appointment_time' => $appointment_time,
            ':status'           => $status,
            ':doctor_notes'     => $doctor_notes !== '' ? $doctor_notes : null,
            ':id'               => $id,
        ]);

        header('Location: index.php?msg=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Appointment #<?= (int)$id ?> | Dr. Keroni Frederick</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="topbar">
  <div class="brand">St. George's Medical Practice</div>
  <div class="badge-role">Dr. Keroni Frederick, MD</div>
</header>

<main class="container">
  <div class="form-card">
    <h2>Update Patient Appointment (#<?= (int)$id ?>)</h2>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <ul style="margin-left:1.2rem;">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= (int)$id ?>">
      <div class="form-grid">
        <div class="form-group">
          <label for="patient_name">Patient Full Name *</label>
          <input type="text" id="patient_name" name="patient_name" value="<?= htmlspecialchars($patient_name) ?>" required>
        </div>

        <div class="form-group">
          <label for="patient_age">Age *</label>
          <input type="number" id="patient_age" name="patient_age" min="0" max="130" value="<?= htmlspecialchars((string)$patient_age) ?>" required>
        </div>

        <div class="form-group">
          <label for="patient_phone">Phone Number *</label>
          <input type="text" id="patient_phone" name="patient_phone" value="<?= htmlspecialchars($patient_phone) ?>" required>
        </div>

        <div class="form-group">
          <label for="status">Visit Status *</label>
          <select id="status" name="status">
            <?php foreach (['Scheduled', 'In Consultation', 'Completed', 'Cancelled'] as $st): ?>
              <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="appointment_date">Appointment Date *</label>
          <input type="date" id="appointment_date" name="appointment_date" value="<?= htmlspecialchars($appointment_date) ?>" required>
        </div>

        <div class="form-group">
          <label for="appointment_time">Appointment Time *</label>
          <input type="time" id="appointment_time" name="appointment_time" value="<?= htmlspecialchars($appointment_time) ?>" required>
        </div>

        <div class="form-group full">
          <label for="visit_reason">Reason for Visit *</label>
          <input type="text" id="visit_reason" name="visit_reason" value="<?= htmlspecialchars($visit_reason) ?>" required>
        </div>

        <div class="form-group full">
          <label for="doctor_notes">Doctor's Consultation Notes</label>
          <textarea id="doctor_notes" name="doctor_notes" rows="3"><?= htmlspecialchars($doctor_notes) ?></textarea>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Record</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</main>

</body>
</html>
