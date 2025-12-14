<?php
session_start();
require_once __DIR__ . '/../backend/db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    redirect('login.php'); // this points to frontend/login.php
}

// Redirect admin users to admin dashboard
if (($_SESSION['role'] ?? '') === 'admin') {
    redirect('admin_dashboard.php');
}

// Force login for unknown roles
if (($_SESSION['role'] ?? '') !== 'student') {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student Dashboard - StudiPort</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div style="background: linear-gradient(135deg, #0f2027, #203a43, #2c7744); min-height:100vh; padding:20px; display:flex; flex-direction:column; align-items:center;">

    <!-- Header with Logout -->
    <div style="width:100%; max-width:1000px; display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
      <h1 style="color:#c5ff5d; margin:0; font-size:2.5rem;">Student Dashboard</h1>
      <div style="display:flex; gap:1rem; align-items:center;">
        <div class="notif-wrapper">
          <div class="notif-bell" onclick="toggleNotifications(event)">
            🔔
            <span id="notifBadge" class="notif-badge">0</span>
          </div>

          <div id="notifDropdown" class="notif-dropdown">
            <div class="notif-header">Notifications</div>
            <ul id="notifList" class="notif-list"></ul>
          </div>
        </div>
        <a href="../backend/logout.php" class="btn btn-secondary" style="margin:0; width:auto;">Logout</a>
      </div>
    </div>

    <!-- Welcome Section -->
    <div style="background:rgba(0,0,0,0.5); backdrop-filter:blur(10px); border-radius:16px; padding:2rem; border:1px solid rgba(255,255,255,0.1); max-width:1000px; width:100%; margin-bottom:2rem;">
      <h2 style="color:#fff; margin-top:0;">Welcome, <?= htmlspecialchars($_SESSION['fullname'] ?? 'Student') ?></h2>
      <p style="color:#ddd;">From here you can request official documents and view the status of your requests.</p>
    </div>

    <!-- Request Form Section -->
    <div style="background:rgba(0,0,0,0.5); backdrop-filter:blur(10px); border-radius:16px; padding:2rem; border:1px solid rgba(255,255,255,0.1); max-width:1000px; width:100%; margin-bottom:2rem;">
      <h3 style="color:#c5ff5d; margin-top:0;">Request a Document</h3>
      <form id="requestForm" action="../backend/request_handler.php" method="POST" style="display:flex; flex-direction:column; gap:1.2rem;">
        <div style="display:flex; flex-direction:column;">
          <label for="document_type" style="color:#fff; margin-bottom:0.5rem; font-weight:600;">Document Type</label>
          <select id="document_type" name="document_type" required style="padding:10px; border-radius:8px; border:none; background:#1e1e1e; color:#fff; font-size:1rem;">
            <option value="">-- Select Document --</option>
            <option value="Transcript of Records">Transcript of Records</option>
            <option value="Certificate of Enrollment">Certificate of Enrollment</option>
            <option value="Good Moral Certificate">Good Moral Certificate</option>
            <option value="Grade Evaluation">Grade Evaluation</option>
            <option value="Clearance Certificate">Clearance Certificate</option>
          </select>
        </div>
        <div style="display:flex; flex-direction:column;">
          <label for="reason" style="color:#fff; margin-bottom:0.5rem; font-weight:600;">Reason (Optional)</label>
          <textarea id="reason" name="reason" rows="4" style="padding:10px; border-radius:8px; border:none; background:#1e1e1e; color:#fff; font-size:1rem; font-family:inherit;" placeholder="Enter your reason for requesting this document..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:auto; align-self:flex-start; margin-top:0.5rem;">Submit Request</button>
      </form>
    </div>

    <!-- Requests Status Section -->
    <div style="background:rgba(0,0,0,0.5); backdrop-filter:blur(10px); border-radius:16px; padding:2rem; border:1px solid rgba(255,255,255,0.1); max-width:1000px; width:100%;">
      <h3 style="color:#c5ff5d; margin-top:0;">Your Requests</h3>
      <div id="requestsList" style="display:flex; flex-direction:column; gap:1rem;">
        <!-- Requests will be loaded here -->
      </div>
    </div>
  </div>

  <!-- Inline JS to load requests -->
  <script>
  document.addEventListener("DOMContentLoaded", () => {
    const requestsContainer = document.getElementById("requestsList");
    if (!requestsContainer) return;

    fetch('../backend/get_requests.php')
      .then(response => {
        if (!response.ok) throw new Error(`HTTP error ${response.status}`);
        return response.json();
      })
      .then(data => {
        if (data.requests) {
          if (data.requests.length === 0) {
            requestsContainer.innerHTML =
              "<p style='color:#999;'>No requests yet. Submit one above to get started.</p>";
            return;
          }

          requestsContainer.innerHTML = data.requests.map(req => {
            let statusColor = "#ffeb3b"; // pending by default
            if (req.status === "approved") statusColor = "#00ff00";
            else if (req.status === "rejected") statusColor = "#ff0000";

            const reasonBlock = req.reason
              ? '<div style="color:#bbb; font-size:0.85rem; margin-top:0.3rem;">Reason: ' +
                req.reason +
                '</div>'
              : '';

            return `
              <div style="background:rgba(255,255,255,0.05); padding:1rem; border-radius:8px; border-left:4px solid ${statusColor};">
                <div style="color:#c5ff5d; font-weight:bold;">${req.document_type}</div>
                <div style="color:#ddd; font-size:0.9rem; margin-top:0.3rem;">
                  Status: <span style="color:${statusColor};">${String(req.status).toUpperCase()}</span>
                </div>
                ${reasonBlock}
                <div style="color:#888; font-size:0.8rem; margin-top:0.3rem;">
                  Requested: ${new Date(req.created_at).toLocaleDateString()}
                </div>
              </div>
            `;
          }).join('');

        } else if (data.error) {
          requestsContainer.innerHTML =
            `<p style="color: red;">${data.error}</p>`;
        }
      })
      .catch(err => {
        console.error("Error loading requests:", err);
        requestsContainer.innerHTML =
          "<p style='color: red;'>Error loading requests.</p>";
      });

  });

  // Notification functions
  function toggleNotifications(event) {
    event.stopPropagation();

    const dropdown = document.getElementById('notifDropdown');
    const isOpen = dropdown.style.display === 'block';

    dropdown.style.display = isOpen ? 'none' : 'block';

    if (!isOpen) {
      fetch('../backend/mark_notifications_read.php');
      document.getElementById('notifBadge').style.display = 'none';
    }
  }

  function loadNotifications() {
    fetch('../backend/get_notifications.php')
      .then(r => r.json())
      .then(data => {
        const list = document.getElementById('notifList');
        const badge = document.getElementById('notifBadge');
        list.innerHTML = '';

        if (!data.notifications || data.notifications.length === 0) {
          list.innerHTML = '<li style="color:#aaa; padding:10px;">No notifications</li>';
          badge.textContent = '0';
          return;
        }

        badge.textContent = data.notifications.length;

        data.notifications.forEach(n => {
          const isApproved = n.message.toLowerCase().includes('approved');
          const isRejected = n.message.toLowerCase().includes('rejected');
          const className = isApproved ? 'approved' : isRejected ? 'rejected' : '';

          list.innerHTML += `
            <li class="${className}">
              ${n.message}
              <div class="notif-time">${new Date(n.created_at).toLocaleString()}</div>
            </li>
          `;
        });
      });
  }

  // Load notifications on page load
  document.addEventListener('DOMContentLoaded', loadNotifications);

  // Close when clicking outside
  document.addEventListener('click', () => {
    document.getElementById('notifDropdown').style.display = 'none';
  });
  </script>

  <script>
  fetch('../backend/get_notifications.php')
    .then(res => res.json())
    .then(data => {
      const list = document.getElementById('notifList');
      const badge = document.getElementById('notifBadge');

      list.innerHTML = '';
      let unread = 0;

      if (data.notifications.length === 0) {
        list.innerHTML = '<li>No notifications</li>';
        return;
      }

      data.notifications.forEach(n => {
        if (!n.is_read) unread++;

        const statusClass = n.message.includes('APPROVED')
          ? 'approved'
          : n.message.includes('REJECTED')
          ? 'rejected'
          : '';

        list.innerHTML += `
          <li class="${statusClass}">
            ${n.message}
            <span class="notif-time">${n.created_at}</span>
          </li>
        `;
      });

      if (unread > 0) {
        badge.textContent = unread;
        badge.style.display = 'inline';
      }
    });
  </script>

</body>
</html>