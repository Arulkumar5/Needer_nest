# NEEDERS NEST — Database Setup Guide (XAMPP & phpMyAdmin)

## 1. Start Apache & MySQL in XAMPP
1. Open **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL** (ensure port `3306` is running).

## 2. Import the Database in phpMyAdmin
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click the **Import** tab at the top (or create `needers_nest` first — the SQL file creates it automatically).
3. Click **Choose File** and select:
   `webpage/database/needers_nest.sql`
4. Scroll down and click **Import** (or **Go**).

## 3. Verify Tables Created
Click **`needers_nest`** in the left sidebar of phpMyAdmin and verify all **12 tables** are present:
1. `users`
2. `courses` (seeded with 8 courses)
3. `course_categories` (seeded with School / College / Adults mappings)
4. `trainers` (seeded with 4 verified mentors)
5. `batches`
6. `classes`
7. `enrollments`
8. `feedback`
9. `payments`
10. `contact_messages`
11. `announcements`
12. `login_attempts`

## 4. Create Your First Admin Account
1. Register a normal account at `http://localhost/needers_nest/pages/registration.html` (this hashes your password securely with `password_hash()`).
2. In phpMyAdmin → `needers_nest` → **SQL**, run:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'your-admin-email@example.com';
   ```
3. Sign in at `http://localhost/needers_nest/pages/login.html` — you will be redirected to `admin-dashboard.html`.

## 5. Place Project in XAMPP `htdocs`
For PHP testing in later phases, copy or symlink the `webpage/` folder into `C:\xampp\htdocs\needers_nest\` so it is accessible at:
`http://localhost/needers_nest/`
