
## 🏠 HostelHub — Hostel Management System
A role-based web application to manage hostel operations including room booking, leave management, complaints, and fee tracking.



## 🛠️ Tech Stack
- Frontend: HTML, CSS  
- Backend: PHP  
- Database: MySQL  
- Server: Apache (XAMPP/WAMP)

## 🚀 Features

### 👑 Admin
- Register students, wardens, and admins (only admin can create accounts)
- View & delete all users with role filtering
- Add and delete rooms
- View all leave requests with approve/reject
- Handle all complaints (mark resolved)
- View all fee records and total collected
- Dashboard with live stats

### 🏢 Warden
- View and approve/reject leave requests
- View and resolve complaints
- View all rooms with occupancy
- View student list with room assignments

### 🎓 Student
- Book available rooms
- Apply for leave
- Track own leave request status
- Submit complaints and view history
- Pay fees and view fee history
- Personal dashboard with stats

---

## 🔐 Authentication
- Secure password hashing using PHP `password_hash()` / `password_verify()`
- Session-based login with role guard on every page
- No public registration — only admin can create accounts

---

## 🛠️ Setup 
### 1. Database
1. Open **phpMyAdmin** 
2. Run `hostelhub_db_setup.sql`
3. This creates the `hostelhub` database with all tables and a default admin

### 2. Default Admin Login
| Field    | Value                  |
|----------|------------------------|
| Email    | admin@hostelhub.com    |
| Password | password               |




## 📁 File Structure

```
hostelhub/
├── db_connect.php          # Database connection
├── auth.php                # Session guard helpers
├── topbar.php              # Shared navigation bar
├── style.css               # Global stylesheet
├── index.php               # Smart redirect
├── login.php               # Login page
├── logout.php              # Session destroy
│
├── admin_dashboard.php     # Admin home
├── register_user.php       # Create student/warden/admin (admin only)
├── manage_users.php        # View/delete users (admin only)
├── manage_room.php         # Add/delete rooms (admin only)
│
├── warden_dashboard.php    # Warden home
├── view_students.php       # Student list (warden + admin)
│
├── student_dashboard.php   # Student home
├── room_booking.php        # Book a room
├── apply_leave.php         # Submit leave request
├── leave_status.php        # View own leave history
├── submit_complaints.php   # Submit + view own complaints
├── pay_fee.php             # Pay fee
├── my_fee_history.php      # View own fee records
│
├── view_leave_requests.php # All leave requests (admin + warden)
├── view_complaints.php     # All complaints (admin + warden)
├── view_fees.php           # All fee records (admin)
├── view_room.php           # Room occupancy (admin + warden)
│
└── hostelhub_db_setup.sql  # Database schema + seed data
```

---
## 📸 Screenshots

### Admin Dashboard
![Admin Dashboard](screenshots/admin_dashboard.png)

### Student Dashboard
![Student Dashboard](screenshots/student_dashboard.png)

### warden Dashboard
![Student Dashboard](screenshots/warden_dashboard.png)

### Rooms
![Room Booking](screenshots/rooms.png)

### Complaints 
![Room Booking](screenshots/complaints.png)




## 🚀 Future Improvements
- Prevent SQL Injection using prepared statements  
- Add charts for analytics dashboard  
- Email notification system  
- Improve UI using Bootstrap  
- Generate reports