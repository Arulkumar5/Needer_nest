-- ============================================================
-- NEEDERS NEST - MySQL Database Schema (Phase 2)
-- Database: needers_nest
-- Engine: InnoDB | Charset: utf8mb4
-- ============================================================

CREATE DATABASE IF NOT EXISTS `needers_nest`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `needers_nest`;

-- ------------------------------------------------------------
-- 1. Users (Students & Administrators)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(80) NOT NULL,
  `last_name` VARCHAR(80) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `mobile` VARCHAR(25) NOT NULL,
  `user_category` ENUM('school', 'college', 'adult', 'jobseeker', 'other') NOT NULL DEFAULT 'school',
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'admin') NOT NULL DEFAULT 'student',
  `status` ENUM('active', 'pending', 'inactive') NOT NULL DEFAULT 'active',
  `referral_code` VARCHAR(50) DEFAULT NULL,
  `newsletter_opt_in` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Courses
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `topic` VARCHAR(80) NOT NULL,
  `level` ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL DEFAULT 'Beginner',
  `course_type` ENUM('free', 'paid') NOT NULL DEFAULT 'free',
  `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `old_price` DECIMAL(10, 2) DEFAULT NULL,
  `duration` VARCHAR(60) DEFAULT NULL,
  `badge_label` VARCHAR(40) DEFAULT NULL,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `short_description` TEXT NOT NULL,
  `full_description` TEXT DEFAULT NULL,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_courses_slug` (`slug`),
  KEY `idx_courses_type_level` (`course_type`, `level`, `is_available`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Course Categories (Many-to-Many: School / College / Adults)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `course_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` INT UNSIGNED NOT NULL,
  `category_slug` ENUM('school', 'college', 'adults') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_course_category` (`course_id`, `category_slug`),
  KEY `idx_category_slug` (`category_slug`),
  CONSTRAINT `fk_cc_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Trainers & Mentors
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `trainers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `designation` VARCHAR(160) NOT NULL,
  `qualification` VARCHAR(120) DEFAULT NULL,
  `experience` VARCHAR(120) DEFAULT NULL,
  `specialization` VARCHAR(200) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `photo_path` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_trainers_active_order` (`is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Batches (Ongoing & Completed)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `batches` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` INT UNSIGNED NOT NULL,
  `trainer_id` INT UNSIGNED DEFAULT NULL,
  `batch_name` VARCHAR(140) NOT NULL,
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `mode` ENUM('online_live', 'self_paced', 'hybrid') NOT NULL DEFAULT 'online_live',
  `status` ENUM('upcoming', 'ongoing', 'completed') NOT NULL DEFAULT 'upcoming',
  `seats_total` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_batches_status` (`status`),
  CONSTRAINT `fk_batches_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_batches_trainer` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Classes (Schedules & Learning Materials)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `classes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `batch_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `class_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `duration_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  `meeting_link` VARCHAR(255) DEFAULT NULL,
  `material_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_classes_batch_date` (`batch_id`, `class_date`),
  CONSTRAINT `fk_classes_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. Enrollments
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `enrollments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `course_id` INT UNSIGNED NOT NULL,
  `batch_id` INT UNSIGNED DEFAULT NULL,
  `selected_category` VARCHAR(32) DEFAULT NULL,
  `progress_percent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('active', 'completed', 'cancelled') NOT NULL DEFAULT 'active',
  `certificate_code` VARCHAR(64) DEFAULT NULL,
  `enrolled_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_course` (`user_id`, `course_id`),
  KEY `idx_enrollments_status` (`status`),
  CONSTRAINT `fk_enroll_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_enroll_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_enroll_batch` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. Student Feedback
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `feedback` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `student_name` VARCHAR(120) NOT NULL,
  `course_name` VARCHAR(160) DEFAULT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `message` TEXT NOT NULL,
  `email_sent` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('pending', 'approved', 'archived') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_feedback_status_created` (`status`, `created_at`),
  CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. Payments
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `course_id` INT UNSIGNED NOT NULL,
  `enrollment_id` INT UNSIGNED DEFAULT NULL,
  `transaction_ref` VARCHAR(80) NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
  `paid_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_payments_txn` (`transaction_ref`),
  KEY `idx_payments_user_status` (`user_id`, `payment_status`),
  CONSTRAINT `fk_pay_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pay_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pay_enroll` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 10. Contact Messages
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `mobile` VARCHAR(25) DEFAULT NULL,
  `subject` VARCHAR(160) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('new', 'in_progress', 'resolved') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_contact_status` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 11. Announcements
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `content` TEXT NOT NULL,
  `audience` VARCHAR(80) NOT NULL DEFAULT 'All Students',
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_announcements_pub` (`is_published`, `created_at`),
  CONSTRAINT `fk_ann_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 12. Login Rate Limiting
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(191) NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `attempted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_login_attempts_lookup` (`email`, `ip_address`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 13. Gallery Categories
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gallery_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gallery_cat_name` (`name`),
  UNIQUE KEY `uq_gallery_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 14. Gallery Photos (Admin-Uploaded Achievements & Events)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gallery_photos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `location` VARCHAR(160) DEFAULT NULL,
  `event_date` DATE DEFAULT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `visibility_status` ENUM('published', 'unpublished') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_vis_date` (`visibility_status`, `event_date`),
  CONSTRAINT `fk_gallery_category` FOREIGN KEY (`category_id`) REFERENCES `gallery_categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `gallery_categories` (`id`, `name`, `slug`) VALUES
(1, 'Achievements & Awards', 'achievements-awards'),
(2, 'Educational Events', 'educational-events'),
(3, 'Workshops & Seminars', 'workshops-seminars'),
(4, 'Guest Lectures', 'guest-lectures'),
(5, 'Institutional Visits', 'institutional-visits'),
(6, 'Social Activities', 'social-activities'),
(7, 'Personal Milestones', 'personal-milestones'),
(8, 'Other Events', 'other-events');

-- ============================================================
-- SEED DATA: Existing Courses & Category Assignments
-- ============================================================
INSERT INTO `courses` (`id`, `slug`, `title`, `topic`, `level`, `course_type`, `price`, `old_price`, `duration`, `badge_label`, `image_url`, `short_description`, `is_available`) VALUES
(1, 'web-development-basics', 'Web Development Basics', 'Technology', 'Beginner', 'free', 0.00, NULL, '8 Weeks', 'Popular', 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=600&q=80', 'Learn HTML, CSS, and JavaScript from scratch. Build real websites and launch your tech career.', 1),
(2, 'python-programming', 'Python Programming', 'Programming', 'Intermediate', 'paid', 999.00, 2499.00, '10 Weeks', 'Paid', 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=600&q=80', 'Master Python from basics to advanced. Build projects, automation scripts, and data tools.', 1),
(3, 'communication-skills', 'Communication Skills', 'Soft Skills', 'Beginner', 'free', 0.00, NULL, '4 Weeks', 'Free', 'https://images.unsplash.com/photo-1560439514-4e9645039924?w=600&q=80', 'Develop powerful speaking, listening, and writing abilities for professional success.', 1),
(4, 'english-speaking', 'English Speaking', 'Language', 'Beginner', 'free', 0.00, NULL, '6 Weeks', 'Free', 'https://images.unsplash.com/photo-1543269865-cbf427effbad?w=600&q=80', 'Build confidence in English through real conversations, grammar tips, and vocabulary exercises.', 1),
(5, 'graphic-design', 'Graphic Design', 'Design', 'Beginner', 'paid', 799.00, 1999.00, '8 Weeks', 'Paid', 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=600&q=80', 'Learn Canva, Photoshop, and design principles to create stunning visuals for brands.', 1),
(6, 'career-guidance', 'Career Guidance', 'Career', 'Beginner', 'free', 0.00, NULL, '2 Weeks', 'Free', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80', 'Discover your strengths, choose the right career path, and create a roadmap for success.', 1),
(7, 'interview-preparation', 'Interview Preparation', 'Career', 'Intermediate', 'paid', 499.00, 1499.00, '3 Weeks', 'Paid', 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600&q=80', 'Master interview techniques, HR rounds, group discussions, and body language for success.', 1),
(8, 'computer-fundamentals', 'Computer Fundamentals', 'Technology', 'Beginner', 'free', 0.00, NULL, '3 Weeks', 'Free', 'https://images.unsplash.com/photo-1587620962725-abab19836f17?w=600&q=80', 'From typing to MS Office — master the basics every modern professional needs to know.', 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

INSERT IGNORE INTO `course_categories` (`course_id`, `category_slug`) VALUES
(1, 'school'), (1, 'college'), (1, 'adults'),
(2, 'school'), (2, 'college'), (2, 'adults'),
(3, 'school'), (3, 'college'), (3, 'adults'),
(4, 'school'), (4, 'college'), (4, 'adults'),
(5, 'college'), (5, 'adults'),
(6, 'school'), (6, 'college'),
(7, 'college'), (7, 'adults'),
(8, 'school'), (8, 'adults');

-- ============================================================
-- SEED DATA: Verified Mentors & Trainers
-- ============================================================
INSERT INTO `trainers` (`id`, `full_name`, `designation`, `qualification`, `experience`, `specialization`, `bio`, `photo_path`, `is_active`, `display_order`) VALUES
(1, 'Oviya S', 'Founder & Visionary – Needers Nest', NULL, 'Trained 200+ Phonics & 140+ Spoken English Learners', 'Phonics, Spoken English, Confidence & Life Skills', 'Oviya S is an aspiring education entrepreneur, passionate educator and lifelong learner who founded Needers Nest.', 'images/founder.png', 1, 1),
(2, 'V. Karthikeyan', 'Founder & MD', NULL, NULL, 'Karthikeyan Analysis Study Circle & Learning Resources, Chennai - 34', 'Founder & MD at Karthikeyan Analysis Study Circle & Learning Resources, Chennai - 34.', 'images/karthikeyan.jpg', 1, 2),
(3, 'Ms. S. Priyankaa., M.Sc', 'Department of School Education', 'M.Sc', NULL, 'School Education · Government of Tamil Nadu', 'Educator serving in the Department of School Education, Government of Tamil Nadu.', 'images/priyankaa.jpg', 1, 3),
(4, 'K. Praveen Kumar, M.E.', 'Technical Assistant', 'M.E.', NULL, 'Highway Department', 'Technical Assistant in the Highway Department, guiding students with practical career perspective and engineering insight.', 'images/praveen.jpg', 1, 4),
(5, 'K. Ramkumar, B.E., M.B.A.', 'Builder by Profession', 'B.E., M.B.A.', NULL, 'Construction & Infrastructure', 'Builder by Profession with B.E. and M.B.A. qualifications.', 'images/ramkumar.jpg', 1, 5)
ON DUPLICATE KEY UPDATE `full_name` = VALUES(`full_name`);
