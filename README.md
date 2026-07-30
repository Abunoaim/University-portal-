# University Portal — Teacher & Student Registration System

A PHP + MySQL web application where teachers register first, and students
register by selecting their teacher from a dropdown (populated live from
the database). Both roles share a single login page.

## Tech Stack
- PHP (PDO for database access)
- MySQL / MariaDB
- HTML/CSS (no external frameworks needed)

## Folder Structure
```
university_portal/
├── config/
│   └── db.php              -> database connection settings
├── assets/css/style.css    -> all styling
├── database.sql            -> run this first to create the database & tables
├── index.php                -> home page (choose Teacher/Student signup)
├── teacher_signup.php
├── student_signup.php
├── login.php                -> shared login for both roles
├── teacher_dashboard.php
├── student_dashboard.php
└── logout.php
```

## Setup Instructions (XAMPP / WAMP)

1. **Install XAMPP** (or WAMP) if not already installed, and start
   **Apache** and **MySQL** from the control panel.

2. **Copy the project folder**
   Place the entire `university_portal` folder inside your server's
   root directory:
   - XAMPP (Windows): `C:\xampp\htdocs\university_portal`
   - XAMPP (Mac/Linux): `/Applications/XAMPP/htdocs/university_portal`

3. **Create the database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click **Import**, choose the file `database.sql` from the project
     folder, and click **Go**.
   - This creates the `university_portal` database with `teachers` and
     `students` tables.

   (Alternatively, open the SQL tab in phpMyAdmin and paste the contents
   of `database.sql`, then run it.)

4. **Check database credentials**
   Open `config/db.php`. The defaults match a fresh XAMPP install:
   ```php
   $DB_HOST = "localhost";
   $DB_NAME = "university_portal";
   $DB_USER = "root";
   $DB_PASS = "";
   ```
   If your MySQL uses a different username/password, update these values.

5. **Run the project**
   Open your browser and go to:
   ```
   http://localhost/university_portal/
   ```

## How It Works

1. A **teacher signs up first** (`teacher_signup.php`) using their
   Teacher ID, name, email, department, designation, and password.
2. A **student signs up** (`student_signup.php`) and picks their
   teacher from a dropdown that is populated with all currently
   registered teachers (queried live from the `teachers` table).
3. Both roles log in through the same **login.php** page using email
   and password. The system checks the `teachers` table first, then
   the `students` table, and verifies the password using
   `password_verify()` against the hashed password stored at signup.
4. After login, teachers see their profile and a list of students who
   selected them; students see their profile and their teacher's info.

## Security Notes
- Passwords are hashed with PHP's `password_hash()` (bcrypt) — never
  stored in plain text.
- All database queries use PDO **prepared statements** to prevent SQL
  injection.
- Sessions (`session_start()`) are used to protect dashboard pages —
  visiting a dashboard URL directly without logging in redirects back
  to the login page.
- All user-submitted data is escaped with `htmlspecialchars()` before
  being displayed, to prevent XSS.

## Notes for Your Teacher/Examiner
- If the student signup page shows "No teachers have registered yet",
  register a teacher account first — the student form's teacher
  dropdown is populated dynamically from the database.
- A foreign key constraint links `students.teacher_id` to
  `teachers.teacher_id`, enforcing that a student can only select a
  teacher that actually exists.
