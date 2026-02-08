<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | ChronicCare</title>
<link rel="stylesheet" href="/CDPRS/css/styles.css">
<script defer src="/CDPRS/js/app.js"></script>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2>🩺 ChronicCare</h2>
  <a href="about.php">About</a>
  <a href="index.php">Dashboard</a>
  <a href="patients.php">Patients</a>
  <a href="records.php">Records</a>
  <a href="appointments.php">Appointments</a>
  <a href="insights.php">Insights</a>
  <a href="care-circle.php">Care Circle</a>
  <a href="settings.php">Settings</a>
<a href="log-measurement.php" class="btn btn-primary">
  + Log Measurement
</a>
</div>

<!-- Main Content -->
<div class="main">

  <!-- Topbar -->
  <div class="topbar">
    <input type="text" placeholder="Search patients, records...">
    <div style="display:flex; gap:20px; align-items:center;">
      <span>🔔</span>
      <span style="font-weight:600;">Dr. Admin ▾</span>
    </div>
  </div>

  <!-- Welcome Section -->
  <div style="margin-bottom:25px;">
    <h1 style="margin-bottom:5px;">Welcome Back, Doctor 👋</h1>
    <p style="color:#6b7280;">Here’s your chronic care overview for today</p>
  </div>

  <!-- Health Snapshot Cards -->
  <div class="card-grid">

    <div class="card">
      <h3>Blood Pressure</h3>
      <p style="font-size:28px;">120 / 80</p>
      <small style="color:green;">Stable</small>
    </div>

    <div class="card">
      <h3>Blood Sugar</h3>
      <p style="font-size:28px;">110 mg/dL</p>
      <small style="color:green;">Normal Range</small>
    </div>

    <div class="card">
      <h3>Heart Rate</h3>
      <p style="font-size:28px;">72 bpm</p>
      <small style="color:green;">Healthy</small>
    </div>

    <div class="card">
      <h3>Health Confidence</h3>
      <p style="font-size:28px;">85%</p>
      <small style="color:#2563eb;">High Stability</small>
    </div>
    

  </div>

  <!-- Quick Actions -->
  <div style="margin-top:30px;">
    <h2 style="margin-bottom:15px;">Quick Actions</h2>
    <div style="display:flex; gap:15px; flex-wrap:wrap;">
      <button class="btn">➕ Log Measurement</button>
      <button class="btn">📝 Add Symptom</button>
      <button class="btn btn-danger">🚨 Alert Doctor</button>
    </div>
  </div>

  <!-- Health Stability Panel -->
  <div class="card" style="margin-top:30px;">
    <h2>Health Stability Score</h2>
    <div style="margin-top:15px;">
      <div style="height:12px; background:#e5e7eb; border-radius:10px;">
        <div style="width:85%; height:12px; background:#2563eb; border-radius:10px;"></div>
      </div>
      <p style="margin-top:10px; color:#6b7280;">Overall condition stable. Continue monitoring sugar levels.</p>
    </div>
  </div>

  <!-- Timeline Section -->
  <div class="timeline">
    <h2 style="margin-bottom:15px;">Recent Health Events</h2>

    <div class="timeline-item">
      ✅ Medication dosage updated – 12 Jan 2026
    </div>

    <div class="timeline-item danger">
      ⚠ Elevated BP recorded – 10 Jan 2026
    </div>

    <div class="timeline-item">
      🧪 Lab report uploaded – 08 Jan 2026
    </div>

    <div class="timeline-item">
      👨‍⚕ Follow-up appointment completed – 05 Jan 2026
    </div>
    

  </div>
<!-- Footer -->
<footer class="footer">
 

  <div class="footer-center">
    <span>© 2026 ChronicCare</span>
    <span>•</span>
    <a href="#">Privacy</a>
    <span>•</span>
    <a href="#">Terms</a>
    <span>•</span>
    <a href="#">Support</a>
  </div>


</footer>

</div>

</body>
</html>
