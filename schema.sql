-- =============================================
-- Lawyer Website Database Schema
-- Import this file in phpMyAdmin or via: mysql -u root -p < schema.sql
-- =============================================

CREATE DATABASE IF NOT EXISTS lawyer_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lawyer_website;

DROP TABLE IF EXISTS bookmarks;
DROP TABLE IF EXISTS lawyer_achievements;
DROP TABLE IF EXISTS crime_rates;
DROP TABLE IF EXISTS contact_requests;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS lawyer_details;
DROP TABLE IF EXISTS users;

-- Users Table (All roles: admin, lawyer, client)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'lawyer', 'client') NOT NULL DEFAULT 'client',
    profile_picture VARCHAR(255) DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Lawyer Details Table
CREATE TABLE IF NOT EXISTS lawyer_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    specialization VARCHAR(150) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    bar_council_number VARCHAR(100) DEFAULT NULL,
    experience_years INT DEFAULT 0,
    fee_per_hour DECIMAL(10,2) DEFAULT 0.00,
    is_approved TINYINT(1) DEFAULT 0,
    available TINYINT(1) DEFAULT 1,
    contact_number VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Articles / Blog Posts Table
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    thumbnail VARCHAR(255) DEFAULT NULL,
    is_published TINYINT(1) DEFAULT 1,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    link VARCHAR(255) DEFAULT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Contact / Consultation Requests Table
CREATE TABLE IF NOT EXISTS contact_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT DEFAULT NULL,
    lawyer_id INT NOT NULL,
    client_name VARCHAR(100) NOT NULL,
    client_email VARCHAR(150) NOT NULL,
    client_phone VARCHAR(20) DEFAULT NULL,
    message TEXT NOT NULL,
    case_type VARCHAR(100) DEFAULT NULL,
    status ENUM('pending','viewed','replied','closed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lawyer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Crime Rate Data Table (Pakistan Cities)
CREATE TABLE IF NOT EXISTS crime_rates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    city VARCHAR(100) NOT NULL,
    crime_type VARCHAR(100) NOT NULL,
    year YEAR NOT NULL,
    cases_reported INT DEFAULT 0,
    cases_solved INT DEFAULT 0,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Bookmarks Table (Articles and Lawyers)
CREATE TABLE IF NOT EXISTS bookmarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('article', 'lawyer') NOT NULL,
    item_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Lawyer Achievements Table
CREATE TABLE IF NOT EXISTS lawyer_achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lawyer_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    year YEAR NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lawyer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Default Data
-- =============================================

-- Default Admin Account (password: Admin@123)
INSERT INTO users (name, email, password_hash, role, city)
VALUES ('Super Admin', 'admin@lawyerpk.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Islamabad');

-- NOTE: The above password hash is for 'Admin@123'. Change this immediately after setup!
-- To generate a new hash: php -r "echo password_hash('YourPassword', PASSWORD_DEFAULT);"

-- Sample Crime Rate Data (Pakistan)
INSERT INTO crime_rates (city, crime_type, year, cases_reported, cases_solved, description) VALUES
('Karachi', 'Theft & Robbery', 2024, 4521, 1203, 'Street crimes including mobile snatching and vehicle theft'),
('Karachi', 'Fraud & Cybercrime', 2024, 892, 310, 'Online scams, banking fraud, and identity theft cases'),
('Karachi', 'Violence & Assault', 2024, 2134, 876, 'Physical assault, domestic violence, and brawls'),
('Karachi', 'Drug Trafficking', 2024, 678, 445, 'Narcotics possession and distribution'),
('Karachi', 'Property Crime', 2024, 3210, 980, 'Burglary, trespassing, and property damage'),

('Lahore', 'Theft & Robbery', 2024, 3890, 1456, 'Motorcycle and vehicle theft prevalent in outskirts'),
('Lahore', 'Fraud & Cybercrime', 2024, 1120, 430, 'Real estate fraud and online banking scams'),
('Lahore', 'Violence & Assault', 2024, 1876, 760, 'Domestic disputes and neighborhood conflicts'),
('Lahore', 'Drug Trafficking', 2024, 543, 389, 'Drug abuse cases rising in youth population'),
('Lahore', 'Property Crime', 2024, 2760, 1100, 'Land grabbing and illegal occupation'),

('Islamabad', 'Theft & Robbery', 2024, 890, 534, 'Relatively lower crime rate due to heavy security'),
('Islamabad', 'Fraud & Cybercrime', 2024, 450, 220, 'Government employee fraud and contract scams'),
('Islamabad', 'Violence & Assault', 2024, 345, 289, 'Domestic violence cases'),
('Islamabad', 'Drug Trafficking', 2024, 210, 178, 'Controlled substance abuse'),
('Islamabad', 'Property Crime', 2024, 430, 280, 'Vehicle theft in commercial areas'),

('Peshawar', 'Theft & Robbery', 2024, 2100, 780, 'Border region challenges contribute to crime'),
('Peshawar', 'Violence & Assault', 2024, 1560, 450, 'Tribal disputes and armed conflicts'),
('Peshawar', 'Drug Trafficking', 2024, 890, 560, 'Proximity to border increases drug trafficking'),

('Quetta', 'Theft & Robbery', 2024, 1450, 520, 'Economic challenges drive property crimes'),
('Quetta', 'Violence & Assault', 2024, 980, 340, 'Sectarian and political violence'),
('Quetta', 'Drug Trafficking', 2024, 670, 420, 'Transit point for regional drug smuggling'),

('Rawalpindi', 'Theft & Robbery', 2024, 2340, 890, 'Urban crime patterns similar to Islamabad'),
('Rawalpindi', 'Fraud & Cybercrime', 2024, 560, 230, 'Financial scams targeting military families'),
('Rawalpindi', 'Violence & Assault', 2024, 1120, 540, 'Domestic and neighborhood disputes');

-- Sample Lawyer Users
INSERT INTO users (name, email, password_hash, role, city, phone) VALUES
('Advocate Kamran Ali', 'kamran@lawyerpk.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lawyer', 'Karachi', '03001234567'),
('Advocate Sara Khan', 'sara@lawyerpk.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lawyer', 'Lahore', '03111234567'),
('Advocate Zubair Hassan', 'zubair@lawyerpk.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'lawyer', 'Islamabad', '03211234567');

-- Sample Lawyer Details (all approved)
INSERT INTO lawyer_details (user_id, specialization, bio, city, experience_years, fee_per_hour, is_approved, contact_number) VALUES
(2, 'Criminal Law', 'Experienced criminal defense attorney with 15+ years of experience in Karachi courts. Specializes in fraud, robbery, and white-collar crime defense.', 'Karachi', 15, 5000.00, 1, '03001234567'),
(3, 'Family Law', 'Expert in family disputes, divorce, child custody, and inheritance cases. Practicing in Lahore High Court for over 10 years.', 'Lahore', 10, 4000.00, 1, '03111234567'),
(4, 'Corporate & Business Law', 'Corporate lawyer specializing in business contracts, intellectual property, and regulatory compliance. Based in Islamabad.', 'Islamabad', 12, 6000.00, 1, '03211234567');

-- Sample Articles
INSERT INTO articles (author_id, title, content, category, is_published) VALUES
(2, 'Understanding Your Rights When Arrested in Pakistan', 
'When you are arrested in Pakistan, you have specific rights guaranteed under the Constitution of Pakistan 1973. Article 10 provides several protections including:\n\n**Right to know the grounds of arrest**: You must be informed of the reason for your arrest without unnecessary delay.\n\n**Right to legal counsel**: You have the right to consult and be defended by a lawyer of your choice. If you cannot afford one, the state may provide legal aid.\n\n**Right against self-incrimination**: You cannot be compelled to be a witness against yourself.\n\n**Habeas Corpus**: If unlawfully detained, you or someone on your behalf can file for Habeas Corpus.\n\nAlways remain calm, do not resist arrest, and immediately contact a lawyer.', 
'Criminal Law', 1),

(3, 'How Divorce Works in Pakistan: A Complete Guide',
'Divorce in Pakistan is governed by the Muslim Family Laws Ordinance 1961. There are several ways a marriage can be dissolved:\n\n**Talaq (Husband-initiated)**: The husband pronounces talaq and must send a written notice to the Union Council. A 90-day reconciliation period follows.\n\n**Khula (Wife-initiated)**: The wife approaches the court and returns the mehr (dowry). The court then issues a decree.\n\n**Judicial Divorce**: Either spouse can petition the court for dissolution based on grounds like cruelty, desertion, or failure of conjugal duties.\n\nChild custody, alimony (nafaqah), and asset division are determined by the court based on Islamic principles and Pakistani law.',
'Family Law', 1),

(4, 'Starting a Business in Pakistan: Legal Requirements',
'Registering a business in Pakistan involves several legal steps depending on the business structure:\n\n**Sole Proprietorship**: Register with the Federal Board of Revenue (FBR) for NTN. Simple and low-cost.\n\n**Partnership**: Draft a partnership deed, get it registered with the Registrar of Firms.\n\n**Private Limited Company**: Register with SECP (Securities and Exchange Commission of Pakistan). Minimum 2 directors required.\n\n**Key Requirements**:\n- CNIC of all directors/partners\n- Registered office address\n- Memorandum and Articles of Association\n- Minimum paid-up capital\n\nMake sure to also register for Sales Tax if applicable.',
'Corporate Law', 1);
