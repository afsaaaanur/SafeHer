# SafeHer


# SafeHer

**Your Safety, Our Priority.** SafeHer is a role-based web application where people can request emergency support or legal guidance, and responders and legal advisors handle those requests.

## Features

| Role | What they can do |
|---|---|
| **Help Seeker** | Register, log in, submit emergency or legal requests, track their own requests |
| **Emergency Responder** | Accept pending emergency requests and update status: On the way → Reached → Completed |
| **Legal Advisor** | Accept pending legal requests and update status: Handling → Completed |
| **Admin** | Create responder and advisor accounts, view requests, activate or deactivate accounts |

### Technical highlights
- Passwords hashed with `password_hash()` and checked with `password_verify()`
- Prepared statements for queries that take user input
- Session-based, role-based access for actions, with session ID regeneration on login
- Database transactions with row locking (`FOR UPDATE`) so two workers cannot accept the same request
- Server-side validation of registration data, including password strength
- AJAX help request forms

## Tech Stack
PHP, MySQL (MySQLi), HTML, CSS, JavaScript

## Project Structure
```
SafeHer/
├── controller/   # UserController.php: handles all form actions
├── model/        # database connection, table setup, user functions
└── view/         # pages, stylesheets and ajax.js
```

## Getting Started

### Prerequisites
[XAMPP](https://www.apachefriends.org/) (Apache, PHP and MySQL)

### Installation
1. Download the project and place the `SafeHer` folder inside XAMPP's `htdocs` folder.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Create the database and tables by visiting:
   ```
   http://localhost/SafeHer/model/setup.php
   ```
4. Open **phpMyAdmin**, select `safeher_db`, and run this SQL (the setup script does not create this table):
   ```sql
   CREATE TABLE IF NOT EXISTS request_assignments (
       id INT AUTO_INCREMENT PRIMARY KEY,
       request_id INT NOT NULL,
       worker_id INT NOT NULL,
       worker_role ENUM('responder', 'legal_advisor') NOT NULL,
       status VARCHAR(50) NOT NULL,
       assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       completed_at DATETIME NULL,
       FOREIGN KEY (request_id) REFERENCES requests(id),
       FOREIGN KEY (worker_id) REFERENCES users(id)
   );
   ```
5. Visit the app:
   ```
   http://localhost/SafeHer/view/index.php
   ```

The database connection uses XAMPP defaults (`localhost`, user `root`, empty password). Change `model/database.php` if yours differ.

### Default Admin Account (local testing only)
| Email | Password |
|---|---|
| `admin@gmail.com` | `admin123!` |

Change these credentials before any real deployment.

## Author
**Sayem Mahmud** · [GitHub](https://github.com/S-Ye-M) · [LinkedIn](https://linkedin.com/in/sayem-mahmud-228852298)
