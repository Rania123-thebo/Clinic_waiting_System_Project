# 🏥 Clinic Waiting System

A web-based application that reduces crowding and waiting time in clinics. Patients can get a digital token online, track their queue position and see the estimated waiting time without standing in a long line. Doctors and receptionists manage the queue through secure dashboards.

**🌐 Live Demo:** [https://myclinicproject.infinityfree.io](https://myclinicproject.infinityfree.io)

---

## 📌 Features

### For Patients
- Generate an online token for any doctor
- Separate token numbering for each doctor, restarting from 1 every day
- Check token status using doctor and token number
- Live queue information: current token being served, patients ahead and estimated waiting time
- "Your turn is near" alert when 2 or fewer patients are ahead
- Auto-refresh of the status page every 15 seconds
- Doctors page with specialization, availability and average time per patient

### For Doctors
- Secure login
- Personal dashboard showing today's patients
- **Call Next** button to call the next waiting token
- **Completed** button to finish a consultation
- Summary cards for Waiting, Called and Completed patients
- Auto-refresh every 20 seconds

### For Receptionists
- Secure login
- Dashboard showing all of today's tokens for every doctor
- Create walk-in tokens for patients who visit the clinic in person
- Summary cards and auto-refresh every 20 seconds

### Security
- Passwords stored as hashes (`password_verify`)
- Prepared statements to prevent SQL injection
- Session-based, role-protected dashboards

---

## 🛠️ Technologies Used

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, Bootstrap 5, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local Server | XAMPP |
| Hosting | InfinityFree |

---

## 📁 Project Structure

```
clinic/
│
├── css/
│   └── style.css                  # Custom styles (hero section, cards, navbar)
│
├── about.php                      # About page
├── check_token.php                # Patients check their token status and waiting time
├── contact.php                    # Contact form and clinic details
├── db.php                         # Database connection and timezone settings
├── doctor_dashboard.php           # Doctor dashboard (Call Next / Completed)
├── doctors.php                    # List of doctors
├── footer.php                     # Common footer
├── get_token.php                  # Token generation form
├── header.php                     # Common header and navigation bar
├── index.php                      # Home page
├── login.php                      # Staff login (doctor / receptionist)
├── logout.php                     # Ends the session
└── receptionist_dashboard.php     # Receptionist dashboard
```

---

## 🗄️ Database

Database name: `clinic_db`

| Table | Purpose | Main Columns |
|---|---|---|
| `doctors` | Doctor information | `id`, `name`, `specialization`, `availability`, `avg_minutes` |
| `patients` | Patient information | `id`, `name`, `phone`, `age` |
| `tokens` | Daily tokens | `id`, `token_number`, `patient_id`, `doctor_id`, `token_date`, `token_time`, `status` |
| `users` | Staff accounts | `id`, `name`, `username`, `password` (hashed), `role`, `doctor_id` |

**Token status values:** `Waiting` → `Called` → `Completed`

**User roles:** `doctor`, `receptionist`, `admin`

**Estimated waiting time** = number of waiting patients ahead × the doctor's `avg_minutes`.

---

## 🚀 How to Run Locally (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the `clinic` folder into:
   ```
   C:\xampp\htdocs\
   ```
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and create a database named:
   ```
   clinic_db
   ```
4. Create the tables (`doctors`, `patients`, `tokens`, `users`) or import the project's `.sql` file into `clinic_db`.
5. Check the connection settings in `db.php` (XAMPP defaults):
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $dbname = "clinic_db";
   ```
6. Open the project in your browser:
   ```
   http://localhost/clinic/
   ```

---

## 🔐 Staff Login

Open the **Login** page and sign in with a staff account stored in the `users` table. The system redirects each user to the correct dashboard based on their role (doctor or receptionist).

---

## ☁️ Deployment

The project is deployed on InfinityFree free hosting.

- **Live URL:** [https://myclinicproject.infinityfree.io](https://myclinicproject.infinityfree.io)
- On the hosting server, `db.php` uses the database host, username, password and database name provided by InfinityFree instead of the local XAMPP values.

---

## 👩‍💻 Author

**Rania**
CMS ID: 023-24-0453
BSCS-V, Section-A
Sukkur IBA University

---

© 2026 Clinic Waiting System
