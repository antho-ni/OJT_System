-- OJT Management System
-- Roles: students, cdc_staff (CDC admin)
-- MVP build order: login/roles, CDC site directory, student browsing,
-- placement profile, daily log, hours dashboard

DROP DATABASE IF EXISTS ojt_system;
CREATE DATABASE ojt_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ojt_system;

-- ============================================================================
-- CORE: users & roles
-- ============================================================================
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student','cdc_staff') NOT NULL DEFAULT 'student',
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(50) NULL,           -- for students
    course VARCHAR(100) NULL,              -- student course
    phone VARCHAR(30) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_role (role),
    INDEX idx_users_email (email)
);

-- ============================================================================
-- REFERENCE: courses
-- ============================================================================
CREATE TABLE courses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    INDEX idx_courses_code (code)
);

-- ============================================================================
-- CDC SITE DIRECTORY (MVP)
-- ============================================================================
CREATE TABLE sites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(200) NOT NULL,
    contact_person VARCHAR(150) NULL,
    contact_email VARCHAR(255) NULL,
    contact_phone VARCHAR(30) NULL,
    address TEXT NULL,
    schedule TEXT NULL,                    -- e.g. "Mon-Fri 8am-5pm"
    allowance TINYINT(1) NOT NULL DEFAULT 0,
    allowance_amount DECIMAL(10,2) NULL,
    moa_status ENUM('none','draft','signed','expired') NOT NULL DEFAULT 'none',
    moa_validity_date DATE NULL,
    notes_from_past_batches TEXT NULL,
    is_archived TINYINT(1) NOT NULL DEFAULT 0,
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_sites_archived (is_archived),
    INDEX idx_sites_moa (moa_status, moa_validity_date)
);

-- site <-> accepted courses (many-to-many)
CREATE TABLE site_courses (
    site_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (site_id, course_id),
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- ============================================================================
-- SLOTS & BATCHES (MVP-ish; fully used in build 2)
-- ============================================================================
CREATE TABLE batches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    term VARCHAR(50) NOT NULL,             -- e.g. "2026-2 Sem 1"
    start_date DATE NULL,
    end_date DATE NULL,
    status ENUM('open','closed') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_batches_term (term),
    INDEX idx_batches_status (status)
);

CREATE TABLE site_slots (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    site_id INT UNSIGNED NOT NULL,
    batch_id INT UNSIGNED NOT NULL,
    total_slots INT UNSIGNED NOT NULL DEFAULT 0,
    filled_slots INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('open','full','closed') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
    UNIQUE KEY uq_site_batch (site_id, batch_id),
    INDEX idx_site_slots_status (status)
);

-- ============================================================================
-- APPLICATIONS & PLACEMENT (build 2)
-- ============================================================================
CREATE TABLE applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    site_id INT UNSIGNED NOT NULL,
    batch_id INT UNSIGNED NOT NULL,
    status ENUM('applied','approved','rejected','placed','ongoing','completed') NOT NULL DEFAULT 'applied',
    applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL DEFAULT NULL,
    reviewed_by INT UNSIGNED NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_applications_student (student_id),
    INDEX idx_applications_status (status),
    UNIQUE KEY uq_student_batch (student_id, batch_id)
);

CREATE TABLE placements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL UNIQUE,
    site_id INT UNSIGNED NOT NULL,
    batch_id INT UNSIGNED NOT NULL,
    schedule TEXT NULL,
    required_hours INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('ongoing','completed') NOT NULL DEFAULT 'ongoing',
    placed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
    INDEX idx_placements_status (status)
);

-- ============================================================================
-- REQUIREMENTS TRACKING (build 2)
-- ============================================================================
CREATE TABLE requirements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    batch_id INT UNSIGNED NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    is_required TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
    INDEX idx_requirements_batch (batch_id)
);

CREATE TABLE student_requirements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    requirement_id INT UNSIGNED NOT NULL,
    status ENUM('missing','submitted','approved','rejected') NOT NULL DEFAULT 'missing',
    submitted_file VARCHAR(255) NULL,
    submitted_at TIMESTAMP NULL DEFAULT NULL,
    approved_at TIMESTAMP NULL DEFAULT NULL,
    reviewed_by INT UNSIGNED NULL,
    notes TEXT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (requirement_id) REFERENCES requirements(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uq_student_requirement (student_id, requirement_id),
    INDEX idx_student_requirements_status (status)
);

-- ============================================================================
-- DAILY LOG + HOURS VERIFICATION (MVP log; DTR verification build 2)
-- ============================================================================
CREATE TABLE daily_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    log_date DATE NOT NULL,
    time_in TIME NULL,
    time_out TIME NULL,
    hours DECIMAL(4,2) NOT NULL DEFAULT 0.00,
    category_tags VARCHAR(255) NULL,       -- comma-separated task categories
    notes TEXT NULL,
    photo_url VARCHAR(255) NULL,
    is_offline TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_student_log_date (student_id, log_date),
    INDEX idx_daily_logs_student_date (student_id, log_date)
);

CREATE TABLE dtr_uploads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    week_start DATE NOT NULL,
    week_end DATE NOT NULL,
    photo_url VARCHAR(255) NOT NULL,
    status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
    verified_by INT UNSIGNED NULL,
    verified_at TIMESTAMP NULL DEFAULT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uq_student_week (student_id, week_start),
    INDEX idx_dtr_status (status)
);

-- ============================================================================
-- EVALUATIONS (build 2 - CDC records paper-form evaluation)
-- ============================================================================
CREATE TABLE evaluations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    batch_id INT UNSIGNED NOT NULL,
    supervisor_name VARCHAR(150) NULL,
    evaluation_form_file VARCHAR(255) NULL,
    ratings JSON NULL,                     -- structured ratings from paper form
    recorded_by INT UNSIGNED NULL,
    recorded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY uq_student_eval (student_id, batch_id)
);

-- ============================================================================
-- CONCERNS (build 4)
-- ============================================================================
CREATE TABLE concerns (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('received','being_handled','resolved') NOT NULL DEFAULT 'received',
    response TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_concerns_status (status)
);

-- ============================================================================
-- ANNOUNCEMENTS (build 3)
-- ============================================================================
CREATE TABLE announcements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    target_audience ENUM('all','course') NOT NULL DEFAULT 'all',
    course_id INT UNSIGNED NULL,
    created_by INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,
    INDEX idx_announcements_audience (target_audience, course_id)
);

-- ============================================================================
-- SITE RATINGS (build 4 - post-OJT)
-- ============================================================================
CREATE TABLE site_ratings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    site_id INT UNSIGNED NOT NULL,
    student_id INT UNSIGNED NOT NULL,
    tasks_rating TINYINT UNSIGNED NOT NULL,      -- 1-5
    guidance_rating TINYINT UNSIGNED NOT NULL,   -- 1-5
    allowance_rating TINYINT UNSIGNED NOT NULL,  -- 1-5
    comment TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_site_rating (site_id, student_id)
);

-- ============================================================================
-- SEED DATA (minimal for smoke test)
-- ============================================================================
INSERT INTO users (email, password_hash, role, first_name, last_name, student_id, course) VALUES
('cdc@ojt.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'cdc_staff', 'CDC', 'Staff', NULL, NULL),
('student@ojt.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Juan', 'Dela Cruz', '2023-0001', 'BSIT');

INSERT INTO courses (code, name) VALUES
('BSIT', 'Bachelor of Science in Information Technology'),
('BSCS', 'Bachelor of Science in Computer Science'),
('BSIS', 'Bachelor of Science in Information Systems');

INSERT INTO sites (company_name, contact_person, contact_email, contact_phone, address, schedule, allowance, allowance_amount, moa_status, moa_validity_date, notes_from_past_batches, created_by) VALUES
('Acme Solutions Inc.', 'Maria Santos', 'maria@acme.com', '0917-123-4567', '123 Tech Park, Quezon City', 'Mon-Fri 8:00AM-5:00PM', 1, 5000.00, 'signed', '2027-12-31', 'Good mentorship, fast-paced.', 1),
('DevWorks Co.', 'Jose Reyes', 'jose@devworks.com', '0917-987-6543', '456 Business District, Makati', 'Tue-Sat 9:00AM-6:00PM', 0, NULL, 'draft', NULL, 'Remote-first setup.', 1);

INSERT INTO site_courses (site_id, course_id) VALUES
(1, 1), (1, 2), (2, 1), (2, 3);

INSERT INTO batches (term, start_date, end_date, status) VALUES
('2026-2 Sem 1', '2026-08-01', '2026-12-15', 'open');

INSERT INTO site_slots (site_id, batch_id, total_slots, filled_slots, status) VALUES
(1, 1, 10, 3, 'open'),
(2, 1, 5, 5, 'full');
