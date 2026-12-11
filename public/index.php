<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';

// Check if custom doctor photo exists, else fallback to SVG placeholder
$photoPath = 'assets/images/dr-keroni.svg';
foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
    if (file_exists(__DIR__ . "/assets/images/dr-keroni.{$ext}")) {
        $photoPath = "assets/images/dr-keroni.{$ext}";
        break;
    }
}

// Search & Status Filter (READ with prepared statements)
$search = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$sql = "SELECT * FROM appointments WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (patient_name LIKE :search OR visit_reason LIKE :search OR patient_phone LIKE :search)";
    $params[':search'] = "%{$search}%";
}

if ($statusFilter !== '') {
    $sql .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

$sql .= " ORDER BY appointment_date ASC, appointment_time ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();

// Dashboard summary counts
$statsStmt = $pdo->query("
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Scheduled' THEN 1 ELSE 0 END) AS scheduled,
        SUM(CASE WHEN status = 'In Consultation' THEN 1 ELSE 0 END) AS active_consult,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed
    FROM appointments
");
$stats = $statsStmt->fetch() ?: ['total' => 0, 'scheduled' => 0, 'active_consult' => 0, 'completed' => 0];

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dr. Keroni Frederick | Patient &amp; Appointment Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="topbar">
  <div class="brand">St. George's Medical Practice</div>
  <div class="badge-role">Attending Physician: Dr. Keroni Frederick, MD</div>
</header>

<main class="container">

  <!-- Doctor Profile Hero Section -->
  <section class="doctor-hero">
    <img src="<?= htmlspecialchars($photoPath) ?>" alt="Dr. Keroni Frederick" class="doctor-avatar">
    <div class="doctor-info">
      <h1>Dr. Keroni Frederick, MD</h1>
      <div class="specialty">General Practice &amp; Preventive Medicine &bull; Saint George's, Grenada</div>
      <p>Welcome to the clinical patient management portal. Manage daily patient consultations, schedule upcoming visits, update clinical notes, and track treatment statuses in real time.</p>
    </div>
  </section>

  <!-- Live Practice Metrics -->
  <section class="stats-grid">
    <div class="stat-card">
      <div class="label">Total Patient Records</div>
      <div class="value"><?= (int)$stats['total'] ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Scheduled Visits</div>
      <div class="value"><?= (int)$stats['scheduled'] ?></div>
    </div>
    <div class="stat-card">
      <div class="label">In Consultation</div>
      <div class="value"><?= (int)$stats['active_consult'] ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Completed</div>
      <div class="value"><?= (int)$stats['completed'] ?></div>
    </div>
  </section>

  <?php if ($msg === 'created'): ?>
    <div class="alert alert-success">New patient appointment record created successfully.</div>
  <?php elseif ($msg === 'updated'): ?>
    <div class="alert alert-success">Patient appointment record updated successfully.</div>
  <?php elseif ($msg === 'deleted'): ?>
    <div class="alert alert-success">Patient record removed from schedule.</div>
  <?php endif; ?>

  <!-- Search, Filter, and Create Button -->
  <div class="toolbar">
    <form method="GET" action="index.php" class="search-form">
      <input type="text" name="search" placeholder="Search patient, phone, or reason..." value="<?= htmlspecialchars($search) ?>">
      <select name="status">
        <option value="">All Statuses</option>
        <?php foreach (['Scheduled', 'In Consultation', 'Completed', 'Cancelled'] as $st): ?>
          <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-secondary">Filter</button>
      <?php if ($search !== '' || $statusFilter !== ''): ?>
        <a href="index.php" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </form>

    <a href="create.php" class="btn btn-primary">+ New Patient Appointment</a>
  </div>

  <!-- Appointments Table (READ) -->
  <div class="table-card">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Patient Name</th>
          <th>Age</th>
          <th>Phone</th>
          <th>Reason for Visit</th>
          <th>Date &amp; Time</th>
          <th>Status</th>
          <th>Doctor's Notes</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($appointments)): ?>
          <tr>
            <td colspan="9" style="text-align:center; padding: 2rem; color: #64748b;">
              No patient appointments found. Click <strong>+ New Patient Appointment</strong> to add one.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($appointments as $row): ?>
            <?php $pillClass = 'pill-' . str_replace(' ', '-', $row['status']); ?>
            <tr>
              <td>#<?= (int)$row['id'] ?></td>
              <td><strong><?= htmlspecialchars($row['patient_name']) ?></strong></td>
              <td><?= (int)$row['patient_age'] ?></td>
              <td><?= htmlspecialchars($row['patient_phone']) ?></td>
              <td><?= htmlspecialchars($row['visit_reason']) ?></td>
              <td>
                <?= htmlspecialchars(date('M d, Y', strtotime($row['appointment_date']))) ?><br>
                <small style="color:#64748b;"><?= htmlspecialchars(date('g:i A', strtotime($row['appointment_time']))) ?></small>
              </td>
              <td><span class="pill <?= htmlspecialchars($pillClass) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
              <td><?= htmlspecialchars($row['doctor_notes'] ?: '—') ?></td>
              <td style="white-space: nowrap;">
                <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-edit">Edit</a>
                <form action="delete.php" method="POST" style="display:inline;" onsubmit="return confirm('Delete appointment for <?= htmlspecialchars(addslashes($row['patient_name'])) ?>?');">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <button type="submit" class="btn btn-delete">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</main>
</body>
</html>
