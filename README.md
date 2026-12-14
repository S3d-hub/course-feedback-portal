# Course Feedback Portal (SENG 362 – Option 4, Education)

A small dynamic web application where students rate and review their courses, and an admin manages courses and reads all feedback.

- **Front end:** HTML, CSS (responsive, mobile-first), JavaScript validation
- **Server side:** PHP 8 (no framework), MVC architecture
- **Database:** MySQL / MariaDB (PDO + prepared statements)
- **Login:** register / log in / log out, passwords hashed with `password_hash`
- **Main resource – Feedback:** full Create / Read / Update / Delete
- **Extra:** course management (admin CRUD), anonymous feedback, filter by course, average rating per course, CSRF protection, XSS escaping, role-based access

## Setup (XAMPP on Windows)

1. Install XAMPP and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the `course-feedback-portal` folder into `C:\xampp\htdocs\`.
3. Open <http://localhost/phpmyadmin> → **Import** → choose `database/schema.sql` → **Go**.
   (or from a terminal: `C:\xampp\mysql\bin\mysql.exe -u root < database\schema.sql`)
4. If your MySQL user/password is not `root` with an empty password, edit `config/config.php`.
5. Open <http://localhost/course-feedback-portal/public/>.

Alternative without Apache: `C:\xampp\php\php.exe -S 127.0.0.1:8088 -t public` then open <http://127.0.0.1:8088>.

### Demo accounts (created by the database script)

| Role    | Email               | Password   |
|---------|---------------------|------------|
| Admin   | admin@example.com   | Admin123   |
| Student | student@example.com | Student123 |

## Project structure (MVC)

```
config/config.php            database settings
public/                      web root (only folder exposed to the browser)
  index.php                  front controller + router
  css/style.css              responsive styles
  js/validation.js           client-side validation
app/
  core/                      Database (PDO), base Controller, Validator, helpers
  models/                    User, Course, Feedback   (Model – data access)
  controllers/               Auth, Feedback, Course   (Controller – request handling)
  views/                     PHP templates            (View – HTML output)
database/schema.sql          tables + demo data
tests/e2e.ps1                17 automated end-to-end test cases
docs/                        project plan, test report, Lighthouse report, Git workflow
```

## Running the tests

With the app running on port 8088 and a freshly imported database:

```powershell
powershell -ExecutionPolicy Bypass -File tests\e2e.ps1
```
