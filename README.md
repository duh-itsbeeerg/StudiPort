📘 StudiPort – Student Clearance & Document Request System

StudiPort is a web-based student document request and clearance management system designed to streamline how students request official school documents and how administrators process, approve, or reject those requests.
The system integrates email notifications (EmailJS) and a built-in in-app notification system to ensure students receive timely updates about their requests.

🚀 Features
👩‍🎓 Student Features

Register and log in using email or username
Submit document requests (e.g., Certificate of Enrollment, Transcript of Records, Good Moral Certificate)
View request status (Pending, Approved, Rejected)
Receive email notifications when request status changes
Receive in-app notifications displayed inside the dashboard
Notification bell with unread count for real-time updates

👨‍💼 Admin Features
Secure admin authentication
View all student document requests
Approve or reject requests
Automatically trigger:
📧 Email notifications (via EmailJS)
🔔 In-app notifications (stored in database)

🛠️ Technologies Used
Frontend
HTML5
CSS3
JavaScript (Vanilla JS, Fetch API)

Backend
PHP (PDO)
PostgreSQL (Supabase / XAMPP PostgreSQL)
APIs & Services
EmailJS – Email Notification API
In-App Notification System (Custom API) – Database-driven notifications

📧 Email Notification API (EmailJS)
What is EmailJS?
EmailJS is a third-party client-side email API that allows the system to send real emails directly from JavaScript without configuring an SMTP server.

Why EmailJS?
No SMTP or mail server required
Easy to integrate for academic projects
Uses templates and public keys
Sends real emails to real users
When Emails Are Sent
When an admin approves a document request
When an admin rejects a document request
Email Content Includes
Student name
Document type
Request reason
Updated request status (Approved / Rejected)

🔔 In-App Notification System (Custom API)
What is the In-App Notification System?

The in-app notification system is a custom-built internal API that stores notifications in the database and displays them inside the student dashboard using a notification bell and dropdown panel.

Why In-App Notifications?

💯 100% free (no third-party cost)
Works even without email access
Provides instant feedback inside the system
Demonstrates backend and system design skills
How It Works
Student submits a document request
Admin approves or rejects the request
Backend inserts a notification record into the database
Student sees the notification via:
Notification bell badge
Notification dropdown panel
Notification Features
Unread notification counter
Timestamped notifications
Status-based visual indicators (Approved / Rejected)
Persistent (notifications are stored, not deleted on refresh)

🗂 Notification Table Structure
CREATE TABLE notifications (
  id SERIAL PRIMARY KEY,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  is_read BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

🧠 System Design Highlights

Separation of concerns (Frontend / Backend / API layer)
Uses AJAX (Fetch API) for real-time updates
Secure role-based access (Admin vs Student)
Scalable notification system (can be extended to SMS or push notifications)

🎓 Academic Justification

“StudiPort integrates both third-party APIs (EmailJS) and a custom-built in-app notification system to improve communication, responsiveness, and user experience while demonstrating real-world system architecture and backend design principles.”