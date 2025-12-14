<?php
session_start();
require_once __DIR__ . '/../backend/db.php';

// Ensure admin access
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - StudiPort</title>

<link rel="stylesheet" href="../style.css">

<style>
/* Quick table styling */
table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
th, td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.2); text-align: left; color: #fff; }
th { color: #c5ff5d; }
.status-approved { color: #00ff00; font-weight: bold; }
.status-rejected { color: #ff6b6b; font-weight: bold; }
.status-pending  { color: #ffeb3b; font-weight: bold; }
.action-btn { padding: 6px 10px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; margin-right:4px; }
.action-approve { background-color: #00ff00; color:#000; }
.action-reject  { background-color: #ff6b6b; color:#fff; }
</style>
</head>
<body>
<div style="min-height:100vh; padding:20px; background: linear-gradient(135deg, #0f2027, #203a43, #2c7744); display:flex; flex-direction:column; align-items:center;">

  <!-- Header -->
  <div style="width:100%; max-width:1100px; display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <h1 style="color:#c5ff5d;">Admin Dashboard</h1>
    <a href="../backend/logout.php" class="btn btn-secondary">Logout</a>
  </div>

  <!-- Welcome Section -->
  <div style="background:rgba(0,0,0,0.5); padding:2rem; border-radius:16px; margin-bottom:2rem; border:1px solid rgba(255,255,255,0.1); width:100%; max-width:1100px;">
    <h2 style="color:#fff;">Welcome, <?= htmlspecialchars($_SESSION['fullname'] ?? 'Admin') ?></h2>
    <p style="color:#ddd;">Manage and approve student document requests below.</p>
  </div>

  <!-- Requests Table -->
  <div style="background:rgba(0,0,0,0.5); padding:2rem; border-radius:16px; border:1px solid rgba(255,255,255,0.1); width:100%; max-width:1100px;">
    <h3 style="color:#c5ff5d;">All Requests</h3>
    <div style="overflow-x:auto;">
      <table id="requestsTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Email</th>
            <th>Document</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Requested At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- Filled by JS -->
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
// Load all requests for admin table
function loadRequests() {
  fetch('../backend/get_all_requests.php')
    .then(r => {
      if (!r.ok) throw new Error(`HTTP error ${r.status}`);
      return r.json();
    })
    .then(data => {
      const tbody = document.querySelector('#requestsTable tbody');
      if (data.requests && data.requests.length > 0) {
        tbody.innerHTML = data.requests.map(req => `
          <tr>
            <td>${req.id}</td>
            <td>${req.fullname}</td>
            <td>${req.email}</td>
            <td>${req.document_type}</td>
            <td>${req.reason ? req.reason : ''}</td>
            <td class="status-${req.status}">${String(req.status).toUpperCase()}</td>
            <td>${new Date(req.created_at).toLocaleString()}</td>
            <td>
              <button class="action-btn action-approve" onclick="updateStatus(${req.id}, 'approved')">Approve</button>
              <button class="action-btn action-reject" onclick="updateStatus(${req.id}, 'rejected')">Reject</button>
            </td>
          </tr>
        `).join('');
      } else {
        tbody.innerHTML = '<tr><td colspan="8" style="color:#999;">No requests yet.</td></tr>';
      }
    })
    .catch(err => {
      console.error(err);
      const tbody = document.querySelector('#requestsTable tbody');
      tbody.innerHTML = '<tr><td colspan="8" style="color:#f66;">Error loading requests.</td></tr>';
    });
}

function updateStatus(requestId, status) {
  fetch('../backend/approve_request.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: new URLSearchParams({
      request_id: requestId,
      status: status
    })
  })
  .then(r => r.json())
  .then(res => {
    if (!res.success) {
      alert(res.error || 'Error updating request');
      return;
    }

    // ✅ DEBUG (KEEP FOR NOW)
    console.log("Email sending to:", res.email);

    // ✅ SEND EMAIL TO STUDENT
    emailjs.send(
      "service_bxntspm",          // ✅ your service ID
      "template_s24g8y7",          // ✅ CORRECT template ID
      {
        to_email: res.email,
        student_name: res.fullname,
        document_type: res.document_type,
        reason: res.reason || "N/A",
        status: status.toUpperCase()
      }
    )
    .then(() => {
      console.log("✅ Email sent successfully");
    })
    .catch(err => {
      console.error("❌ EmailJS error:", err);
    });

    loadRequests();
  })
  .catch(err => {
    console.error(err);
    alert('Error updating request');
  });
}

document.addEventListener('DOMContentLoaded', loadRequests);
</script>

<script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>
<script>
  emailjs.init("dBR-hMJhhEuwIYmCB"); // <-- YOUR PUBLIC KEY
</script>

<script src="../script.js"></script>

</body>
</html>