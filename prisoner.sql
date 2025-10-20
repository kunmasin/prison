CREATE TABLE IF NOT EXISTS wardens (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    staff_unique_id VARCHAR(50) NOT NULL UNIQUE, -- e.g., STF001
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(40) NOT NULL,
    role VARCHAR(100) NOT NULL, -- e.g., Security Officer, Medical Nurse
    position VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    address VARCHAR(255) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    passwords VARCHAR(15) NOT NULL,
    status ENUM('Active', 'On Leave', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS counsellors (
    counsellor_id INT AUTO_INCREMENT PRIMARY KEY,
    counsellor_unique_id VARCHAR(50) NOT NULL UNIQUE, -- e.g., STF001
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(40) NOT NULL,
    role VARCHAR(100) NOT NULL, -- e.g., Security Officer, Medical Nurse
    position VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    address VARCHAR(255) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    passwords VARCHAR(15) NOT NULL,
    status ENUM('Active', 'On Leave', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS prisoners (
    prisoner_id INT AUTO_INCREMENT PRIMARY KEY,
    prisoner_unique_id VARCHAR(50) NOT NULL UNIQUE, -- e.g., STF001
    fullName VARCHAR(100) NOT NULL,
    username VARCHAR(40) NOT NULL,
    age VARCHAR(20),
    crime VARCHAR (60),
    sentence_years VARCHAR(20),
    role VARCHAR(100) NOT NULL, -- e.g., Security Officer, Medical Nurse
    email VARCHAR(100) UNIQUE,
    address VARCHAR(255) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    phoneNumber VARCHAR(20) NOT NULL,
    passwords VARCHAR(15) NOT NULL,
    status ENUM('Active', 'On Leave', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `head_of_prison` (
    admin_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, -- Added UNSIGNED for consistency and best practice
    admin_unique_id VARCHAR(20) NOT NULL UNIQUE,      -- Added UNIQUE constraint
    fullName VARCHAR(60) NOT NULL,
    email VARCHAR(70) NOT NULL UNIQUE,                -- Added UNIQUE constraint for email
    username VARCHAR(20) NOT NULL UNIQUE,             -- Added UNIQUE constraint for username
    password_hash VARCHAR(255) NOT NULL,              -- **CRITICAL CHANGE: Increased length and renamed**
    phoneNumber VARCHAR(15) NOT NULL,
    role VARCHAR(15) NOT NULL,
    date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE warden_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    warden_username VARCHAR(100),
    subject VARCHAR(255),
    report_content TEXT,
    submitted_at DATETIME
);
ALTER TABLE warden_reports
ADD COLUMN admin_reply TEXT DEFAULT NULL,
ADD COLUMN reply_date DATETIME DEFAULT NULL;


CREATE TABLE counsellor_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    counsellor_username VARCHAR(100),
    subject VARCHAR(255),
    report_content TEXT,
    submitted_at DATETIME
);
ALTER TABLE counsellor_reports
ADD COLUMN admin_reply TEXT DEFAULT NULL,
ADD COLUMN reply_date DATETIME DEFAULT NULL;


CREATE TABLE counselling_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    counsellor_fullName VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    session_notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (counsellor_fullName) REFERENCES counsellors(fullName) ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE IF NOT EXISTS counsellor_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    counsellor_id INT NOT NULL,
    prisoner_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_assignment_counsellor FOREIGN KEY (counsellor_id)
        REFERENCES counsellors(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_assignment_prisoner FOREIGN KEY (prisoner_id)
        REFERENCES prisoners(id)
        ON DELETE CASCADE
);

ALTER TABLE counsellor_assignments
ADD COLUMN counsellor_name VARCHAR(100),
ADD COLUMN prisoner_name VARCHAR(100);

ALTER TABLE counsellor_assignments
ADD CONSTRAINT fk_counsellor_name FOREIGN KEY (counsellor_name)
    REFERENCES counsellors(fullName) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE counsellor_assignments
ADD CONSTRAINT fk_prisoner_name FOREIGN KEY (prisoner_name)
    REFERENCES prisoners(fullName) ON DELETE CASCADE ON UPDATE CASCADE;


CREATE TABLE `attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `prisoner_fullName` VARCHAR(100) NOT NULL,
    `counsellor_fullName` VARCHAR(100) NOT NULL,
    `date` DATE NOT NULL,
    `status` ENUM('Present', 'Absent') NOT NULL,
    `remarks` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`prisoner_fullName`) REFERENCES prisoners(`fullName`) ON DELETE CASCADE,
    FOREIGN KEY (`counsellor_fullName`) REFERENCES counsellors(`fullName`) ON DELETE CASCADE
);

ALTER TABLE wardens ADD session_token VARCHAR(64);
ALTER TABLE counsellors ADD session_token VARCHAR(64);
ALTER TABLE prisoners ADD session_token VARCHAR(64);
ALTER TABLE head_of_prison ADD session_token VARCHAR(64);


CREATE TABLE counsellor_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    counsellor_fullName VARCHAR(255) NOT NULL,
    prisoner_fullName VARCHAR(255) DEFAULT NULL, -- If general session, keep NULL
    schedule_date DATE NOT NULL,
    schedule_time TIME NOT NULL,
    session_type ENUM('one-on-one', 'group', 'general') DEFAULT 'one-on-one',
    location VARCHAR(100),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (counsellor_fullName) REFERENCES counsellors(fullName),
    FOREIGN KEY (prisoner_fullName) REFERENCES prisoners(fullName)
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prisoner_fullName VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (prisoner_fullName) REFERENCES prisoners(fullName)
);
ALTER TABLE counsellor_schedule MODIFY prisoner_fullName VARCHAR(255) NULL;



INSERT INTO `wardens`(`id`, `warden_unique_id`, `fullName`, `username`, `role`, `position`, `email`, `address`, `gender`, `phoneNumber`, `passwords`, `status`) VALUES (1,'Warden 001','Abdulkareeem Ndagi','The Master','Head Warden','Officer 1','abdulkareemndagi@gmail.com','No 40, Ali-efo Compound, Patigi, Kwara State, Nigeria ','Male','08037689221','themaster001','Active');
INSERT INTO `counsellors`(`id`, `warden_unique_id`, `fullName`, `username`, `role`, `position`, `email`, `address`, `gender`, `phoneNumber`, `passwords`, `status`) VALUES (1,'Warden 001','Abdulkareeem Ndagi','The Master','Head Warden','Officer 1','abdulkareemndagi@gmail.com','No 40, Ali-efo Compound, Patigi, Kwara State, Nigeria ','Male','08037689221','themaster001','Active');
INSERT INTO `prisoners`(`id`, `warden_unique_id`, `fullName`, `username`, `role`, `position`, `email`, `address`, `gender`, `phoneNumber`, `passwords`, `status`) VALUES (1,'Warden 001','Abdulkareeem Ndagi','The Master','Head Warden','Officer 1','abdulkareemndagi@gmail.com','No 40, Ali-efo Compound, Patigi, Kwara State, Nigeria ','Male','08037689221','themaster001','Active');