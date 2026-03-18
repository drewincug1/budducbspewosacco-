-- ============================================
-- Buddu CBS PEWOSA Sacco Limited
-- Database: bcps | Full Schema + Stored Procedures
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+03:00";
DELIMITER $$

-- ============================================
-- TABLES
-- ============================================

CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL DEFAULT 'Buddu CBS PEWOSA Sacco Limited',
  `short_name` varchar(100) NOT NULL DEFAULT 'BCPS',
  `title` varchar(255) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT 'Your Trusted Financial Partner',
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `registration_fee` decimal(15,2) NOT NULL DEFAULT 50000.00,
  `share_value` decimal(15,2) NOT NULL DEFAULT 10000.00,
  `interest_rate` decimal(5,2) NOT NULL DEFAULT 12.00,
  `max_loan_multiplier` int(5) NOT NULL DEFAULT 3,
  `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(150) NOT NULL,
  `lastname` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('superadmin','admin','officer') NOT NULL DEFAULT 'admin',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `login_attempts` int(3) NOT NULL DEFAULT 0,
  `last_attempt` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_no` varchar(30) NOT NULL,
  `firstname` varchar(150) NOT NULL,
  `lastname` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) NOT NULL,
  `national_id` varchar(50) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `occupation` varchar(150) DEFAULT NULL,
  `next_of_kin_name` varchar(200) DEFAULT NULL,
  `next_of_kin_phone` varchar(30) DEFAULT NULL,
  `next_of_kin_relation` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `shares` int(11) NOT NULL DEFAULT 1,
  `savings_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `loan_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `login_attempts` int(3) NOT NULL DEFAULT 0,
  `last_attempt` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `date_joined` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_no` (`member_no`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `savings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `transaction_ref` varchar(50) NOT NULL,
  `type` enum('deposit','withdrawal') NOT NULL DEFAULT 'deposit',
  `amount` decimal(15,2) NOT NULL,
  `balance_after` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `loan_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `application_no` varchar(30) NOT NULL,
  `member_id` int(11) NOT NULL,
  `amount_requested` decimal(15,2) NOT NULL,
  `purpose` text NOT NULL,
  `repayment_period` int(3) NOT NULL,
  `interest_rate` decimal(5,2) NOT NULL DEFAULT 12.00,
  `monthly_payment` decimal(15,2) DEFAULT NULL,
  `guarantor_id` int(11) DEFAULT NULL,
  `collateral` text DEFAULT NULL,
  `status` enum('pending','approved','rejected','active','paid') NOT NULL DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_date` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `disbursed_amount` decimal(15,2) DEFAULT NULL,
  `disbursed_date` datetime DEFAULT NULL,
  `date_applied` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_no` (`application_no`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `loan_repayments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `loan_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `amount_paid` decimal(15,2) NOT NULL,
  `principal_paid` decimal(15,2) DEFAULT NULL,
  `interest_paid` decimal(15,2) DEFAULT NULL,
  `balance_after` decimal(15,2) NOT NULL,
  `payment_ref` varchar(50) DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `date_paid` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `loan_id` (`loan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `share_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `shares_before` int(11) NOT NULL DEFAULT 0,
  `shares_changed` int(11) NOT NULL,
  `shares_after` int(11) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `type` enum('purchase','transfer') NOT NULL DEFAULT 'purchase',
  `recorded_by` int(11) DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `img_path` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `blogs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `banner_path` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'News',
  `meta_description` text DEFAULT NULL,
  `keywords` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `views` int(11) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `topics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `notices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `type` enum('info','warning','success','danger') NOT NULL DEFAULT 'info',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_expires` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `appointment_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(200) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `preferred_date` date DEFAULT NULL,
  `preferred_time` time DEFAULT NULL,
  `status` enum('pending','scheduled','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `chatbot_faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'General',
  `keywords` varchar(500) DEFAULT NULL,
  `hits` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  FULLTEXT KEY `ft_faq` (`question`,`answer`,`keywords`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `chatbot_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` varchar(100) NOT NULL,
  `visitor_name` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `response` text DEFAULT NULL,
  `faq_id` int(11) DEFAULT NULL,
  `is_resolved` tinyint(1) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `chatbot_suggestions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `frequency` int(11) NOT NULL DEFAULT 1,
  `sample_sessions` text DEFAULT NULL,
  `status` enum('pending','promoted','dismissed') NOT NULL DEFAULT 'pending',
  `promoted_faq_id` int(11) DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_reviewed` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_type` enum('admin','member') NOT NULL DEFAULT 'member',
  `user_id` int(11) NOT NULL,
  `token` varchar(100) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_type` enum('admin','member') DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4$$

-- ============================================
-- SEED DATA
-- ============================================

INSERT IGNORE INTO `system_settings` (`id`,`name`,`short_name`,`title`,`email`,`phone`,`address`,`tagline`,`facebook`,`twitter`,`instagram`,`whatsapp`,`registration_fee`,`share_value`,`interest_rate`,`max_loan_multiplier`) VALUES
(1,'Buddu CBS PEWOSA Sacco Limited','BCPS','Empowering Communities Through Savings','info@budducbspewosacco.com','+(256) 708 882 921','Plot 11c Birch Avenue Masaka City, P.O.Box Masaka, Uganda','Your Trusted Financial Partner','https://facebook.com/Bupesaco','https://twitter.com/Bupesaco','https://instagram.com/Bupesaco','+(256) 708 882 921',50000.00,10000.00,12.00,3)$$

-- Admin: username=admin password=Admin@1234
INSERT IGNORE INTO `users` (`firstname`,`lastname`,`username`,`email`,`password`,`role`,`status`) VALUES
('Super','Admin','admin','admin@bcpssacco.org','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','superadmin',1)$$

INSERT IGNORE INTO `topics` (`name`,`description`,`status`) VALUES
('Savings Tips','Helpful tips on how to save better',1),
('Loan Guidance','Understanding loans and responsible borrowing',1),
('Member Stories','Success stories from our members',1),
('Sacco News','Official news and announcements',1)$$

INSERT IGNORE INTO `events` (`title`,`description`,`event_date`,`event_time`,`location`,`is_featured`,`status`) VALUES
('Annual General Meeting 2025','Join us for the annual review of performance.',DATE_ADD(NOW(), INTERVAL 90 DAY),'09:00:00','Buddu Community Hall, Uganda',1,1),
('Financial Literacy Workshop','Free workshop covering personal finance and savings strategies.',DATE_ADD(NOW(), INTERVAL 120 DAY),'10:00:00','BCPS Training Room',0,1),
('Sacco Week Celebration','Celebrating our growth and community impact.',DATE_ADD(NOW(), INTERVAL 150 DAY),'08:00:00','Buddu Town, Uganda',1,1)$$

INSERT IGNORE INTO `chatbot_faqs` (`question`,`answer`,`category`,`keywords`) VALUES
('How do I join the Sacco?','To join Buddu CBS PEWOSA Sacco, you need to: 1) Fill out a membership application form, 2) Pay a registration fee of UGX 50,000, 3) Purchase at least 1 share at UGX 10,000, 4) Provide a copy of your national ID. Visit our offices or call +256 700 000000!','Membership','join,membership,register,application'),
('What are the loan requirements?','To qualify for a loan: 1) Be an active member for at least 3 months, 2) Have regular savings, 3) Provide a guarantor (fellow member), 4) No outstanding defaulted loans. You can borrow up to 3x your savings balance.','Loans','loan,borrow,apply,requirements,qualify'),
('What is the interest rate?','Loans attract 12% per annum on reducing balance — you only pay interest on the remaining amount, saving you money as you repay.','Loans','interest rate,percent,rate'),
('How do I check my balance?','Check your balance by: 1) Logging into the member portal on our website, 2) Visiting our offices, 3) Calling +256 700 000000, or 4) WhatsApp message to our support number.','Account','balance,check,account,savings'),
('How much does a share cost?','Each share costs UGX 10,000. The more shares you hold, the higher your loan limit and the more dividends you earn annually.','Shares','share,cost,ownership,dividend'),
('Do you pay dividends?','Yes! Members receive annual dividends based on share holdings and savings. Dividends are paid after the Annual General Meeting each year.','Dividends','dividend,profit,annual,return'),
('How do I withdraw savings?','Withdrawals require: 1) A written request, 2) At least 14 days notice, 3) Minimum balance of UGX 20,000 maintained. Shares cannot be withdrawn but can be transferred.','Savings','withdraw,withdrawal,take money'),
('How long does loan approval take?','Loan applications are typically processed within 3-5 business days after submitting all required documents. You will be notified via SMS once a decision is made.','Loans','approval,how long,processing,time'),
('What happens if I miss a repayment?','A penalty of 2% per month is charged on the outstanding amount. Contact us immediately if you foresee difficulty so we can find a solution together.','Loans','miss,default,penalty,late payment'),
('How do I contact the Sacco?','Reach us at: 📧 info@bcpssacco.org | 📞 +256 700 000000 | 📍 Buddu, Uganda | Open Monday-Friday 8AM-5PM.','Contact','contact,phone,email,office,location'),
('Can I get a loan without collateral?','For smaller loans (up to UGX 500,000), only a guarantor is required. Larger amounts may require collateral such as land titles or logbooks.','Loans','collateral,no collateral,security,guarantor'),
('How often can I save?','You can make savings contributions at any time! We recommend at least monthly contributions. There is no maximum savings limit.','Savings','save,deposit,how often,frequency')$$

-- ============================================
-- STORED PROCEDURES
-- ============================================

-- Drop existing procedures to allow re-run
DROP PROCEDURE IF EXISTS `sp_get_system_settings`$$
DROP PROCEDURE IF EXISTS `sp_update_system_settings`$$
DROP PROCEDURE IF EXISTS `sp_admin_login`$$
DROP PROCEDURE IF EXISTS `sp_get_admin_by_id`$$
DROP PROCEDURE IF EXISTS `sp_update_admin_last_login`$$
DROP PROCEDURE IF EXISTS `sp_increment_admin_attempts`$$
DROP PROCEDURE IF EXISTS `sp_reset_admin_attempts`$$
DROP PROCEDURE IF EXISTS `sp_get_all_admins`$$
DROP PROCEDURE IF EXISTS `sp_save_admin`$$
DROP PROCEDURE IF EXISTS `sp_delete_admin`$$
DROP PROCEDURE IF EXISTS `sp_member_login`$$
DROP PROCEDURE IF EXISTS `sp_get_member_by_id`$$
DROP PROCEDURE IF EXISTS `sp_get_member_by_phone`$$
DROP PROCEDURE IF EXISTS `sp_get_all_members`$$
DROP PROCEDURE IF EXISTS `sp_save_member`$$
DROP PROCEDURE IF EXISTS `sp_update_member`$$
DROP PROCEDURE IF EXISTS `sp_delete_member`$$
DROP PROCEDURE IF EXISTS `sp_update_member_last_login`$$
DROP PROCEDURE IF EXISTS `sp_get_member_savings`$$
DROP PROCEDURE IF EXISTS `sp_record_savings_deposit`$$
DROP PROCEDURE IF EXISTS `sp_record_savings_withdrawal`$$
DROP PROCEDURE IF EXISTS `sp_get_all_loans`$$
DROP PROCEDURE IF EXISTS `sp_get_member_loans`$$
DROP PROCEDURE IF EXISTS `sp_get_loan_by_id`$$
DROP PROCEDURE IF EXISTS `sp_apply_loan`$$
DROP PROCEDURE IF EXISTS `sp_approve_loan`$$
DROP PROCEDURE IF EXISTS `sp_reject_loan`$$
DROP PROCEDURE IF EXISTS `sp_record_loan_repayment`$$
DROP PROCEDURE IF EXISTS `sp_get_events`$$
DROP PROCEDURE IF EXISTS `sp_get_event_by_id`$$
DROP PROCEDURE IF EXISTS `sp_save_event`$$
DROP PROCEDURE IF EXISTS `sp_delete_event`$$
DROP PROCEDURE IF EXISTS `sp_get_blogs`$$
DROP PROCEDURE IF EXISTS `sp_get_blog_by_slug`$$
DROP PROCEDURE IF EXISTS `sp_save_blog`$$
DROP PROCEDURE IF EXISTS `sp_delete_blog`$$
DROP PROCEDURE IF EXISTS `sp_increment_blog_views`$$
DROP PROCEDURE IF EXISTS `sp_get_topics`$$
DROP PROCEDURE IF EXISTS `sp_save_topic`$$
DROP PROCEDURE IF EXISTS `sp_delete_topic`$$
DROP PROCEDURE IF EXISTS `sp_get_notices`$$
DROP PROCEDURE IF EXISTS `sp_save_notice`$$
DROP PROCEDURE IF EXISTS `sp_delete_notice`$$
DROP PROCEDURE IF EXISTS `sp_save_appointment`$$
DROP PROCEDURE IF EXISTS `sp_get_appointments`$$
DROP PROCEDURE IF EXISTS `sp_update_appointment_status`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_search_faq`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_log_message`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_save_suggestion`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_get_faqs`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_save_faq`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_delete_faq`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_increment_hits`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_get_suggestions`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_promote_suggestion`$$
DROP PROCEDURE IF EXISTS `sp_chatbot_dismiss_suggestion`$$
DROP PROCEDURE IF EXISTS `sp_get_dashboard_stats`$$
DROP PROCEDURE IF EXISTS `sp_audit_log`$$
DROP PROCEDURE IF EXISTS `sp_search_public`$$

-- ========================
-- SYSTEM SETTINGS
-- ========================

CREATE PROCEDURE `sp_get_system_settings`()
BEGIN
  SELECT * FROM system_settings WHERE id = 1 LIMIT 1;
END$$

CREATE PROCEDURE `sp_update_system_settings`(
  IN p_name VARCHAR(255), IN p_short_name VARCHAR(100),
  IN p_title VARCHAR(255), IN p_email VARCHAR(150),
  IN p_phone VARCHAR(50), IN p_address TEXT,
  IN p_tagline VARCHAR(255), IN p_facebook VARCHAR(255),
  IN p_twitter VARCHAR(255), IN p_instagram VARCHAR(255),
  IN p_whatsapp VARCHAR(50), IN p_registration_fee DECIMAL(15,2),
  IN p_share_value DECIMAL(15,2), IN p_interest_rate DECIMAL(5,2),
  IN p_max_loan_multiplier INT
)
BEGIN
  UPDATE system_settings SET
    name = p_name, short_name = p_short_name, title = p_title,
    email = p_email, phone = p_phone, address = p_address,
    tagline = p_tagline, facebook = p_facebook, twitter = p_twitter,
    instagram = p_instagram, whatsapp = p_whatsapp,
    registration_fee = p_registration_fee, share_value = p_share_value,
    interest_rate = p_interest_rate, max_loan_multiplier = p_max_loan_multiplier,
    date_updated = NOW()
  WHERE id = 1;
END$$

-- ========================
-- ADMIN USERS
-- ========================

CREATE PROCEDURE `sp_admin_login`(IN p_username VARCHAR(100))
BEGIN
  SELECT id, firstname, lastname, username, email, password, phone,
         avatar, role, status, login_attempts, last_attempt
  FROM users
  WHERE (username = p_username OR email = p_username)
    AND status = 1
  LIMIT 1;
END$$

CREATE PROCEDURE `sp_get_admin_by_id`(IN p_id INT)
BEGIN
  SELECT id, firstname, lastname, username, email, phone,
         avatar, role, status, last_login, date_added
  FROM users WHERE id = p_id LIMIT 1;
END$$

CREATE PROCEDURE `sp_update_admin_last_login`(IN p_id INT)
BEGIN
  UPDATE users SET last_login = NOW(), login_attempts = 0, last_attempt = NULL WHERE id = p_id;
END$$

CREATE PROCEDURE `sp_increment_admin_attempts`(IN p_id INT)
BEGIN
  UPDATE users SET login_attempts = login_attempts + 1, last_attempt = NOW() WHERE id = p_id;
END$$

CREATE PROCEDURE `sp_reset_admin_attempts`(IN p_id INT)
BEGIN
  UPDATE users SET login_attempts = 0, last_attempt = NULL WHERE id = p_id;
END$$

CREATE PROCEDURE `sp_get_all_admins`()
BEGIN
  SELECT id, firstname, lastname, username, email, phone, role, status, last_login, date_added FROM users ORDER BY firstname;
END$$

CREATE PROCEDURE `sp_save_admin`(
  IN p_id INT, IN p_firstname VARCHAR(150), IN p_lastname VARCHAR(150),
  IN p_username VARCHAR(100), IN p_email VARCHAR(150),
  IN p_password VARCHAR(255), IN p_phone VARCHAR(30),
  IN p_role VARCHAR(20), IN p_status TINYINT
)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO users(firstname, lastname, username, email, password, phone, role, status)
    VALUES(p_firstname, p_lastname, p_username, p_email, p_password, p_phone, p_role, p_status);
    SELECT LAST_INSERT_ID() AS new_id;
  ELSE
    UPDATE users SET
      firstname = p_firstname, lastname = p_lastname,
      username = p_username, email = p_email,
      phone = p_phone, role = p_role, status = p_status,
      date_updated = NOW()
    WHERE id = p_id;
    IF p_password != '' THEN
      UPDATE users SET password = p_password WHERE id = p_id;
    END IF;
    SELECT p_id AS new_id;
  END IF;
END$$

CREATE PROCEDURE `sp_delete_admin`(IN p_id INT)
BEGIN
  DELETE FROM users WHERE id = p_id AND role != 'superadmin';
END$$

-- ========================
-- MEMBERS
-- ========================

CREATE PROCEDURE `sp_member_login`(IN p_phone VARCHAR(30))
BEGIN
  SELECT id, firstname, lastname, member_no, email, phone, password,
         avatar, status, savings_balance, loan_balance, shares,
         login_attempts, last_attempt
  FROM members WHERE phone = p_phone AND status = 'active' LIMIT 1;
END$$

CREATE PROCEDURE `sp_get_member_by_id`(IN p_id INT)
BEGIN
  SELECT id, firstname, lastname, member_no, email, phone, national_id,
         gender, dob, address, occupation, next_of_kin_name, next_of_kin_phone,
         next_of_kin_relation, avatar, shares, savings_balance, loan_balance,
         status, last_login, date_joined
  FROM members WHERE id = p_id LIMIT 1;
END$$

CREATE PROCEDURE `sp_get_member_by_phone`(IN p_phone VARCHAR(30))
BEGIN
  SELECT id, firstname, lastname, member_no, email, phone, status FROM members WHERE phone = p_phone LIMIT 1;
END$$

CREATE PROCEDURE `sp_get_all_members`(IN p_status VARCHAR(20), IN p_search VARCHAR(100))
BEGIN
  SELECT id, firstname, lastname, member_no, phone, email, gender,
         shares, savings_balance, loan_balance, status, date_joined
  FROM members
  WHERE (p_status = '' OR status = p_status)
    AND (p_search = '' OR firstname LIKE CONCAT('%',p_search,'%')
                       OR lastname LIKE CONCAT('%',p_search,'%')
                       OR member_no LIKE CONCAT('%',p_search,'%')
                       OR phone LIKE CONCAT('%',p_search,'%'))
  ORDER BY date_joined DESC;
END$$

CREATE PROCEDURE `sp_save_member`(
  IN p_firstname VARCHAR(150), IN p_lastname VARCHAR(150),
  IN p_email VARCHAR(150), IN p_phone VARCHAR(30),
  IN p_national_id VARCHAR(50), IN p_gender VARCHAR(10),
  IN p_dob DATE, IN p_address TEXT, IN p_occupation VARCHAR(150),
  IN p_next_of_kin_name VARCHAR(200), IN p_next_of_kin_phone VARCHAR(30),
  IN p_next_of_kin_relation VARCHAR(100), IN p_password VARCHAR(255),
  IN p_member_no VARCHAR(30)
)
BEGIN
  INSERT INTO members(member_no, firstname, lastname, email, phone,
    national_id, gender, dob, address, occupation, next_of_kin_name,
    next_of_kin_phone, next_of_kin_relation, password)
  VALUES(p_member_no, p_firstname, p_lastname, p_email, p_phone,
    p_national_id, p_gender, p_dob, p_address, p_occupation,
    p_next_of_kin_name, p_next_of_kin_phone, p_next_of_kin_relation, p_password);
  SELECT LAST_INSERT_ID() AS new_id;
END$$

CREATE PROCEDURE `sp_update_member`(
  IN p_id INT, IN p_firstname VARCHAR(150), IN p_lastname VARCHAR(150),
  IN p_email VARCHAR(150), IN p_phone VARCHAR(30), IN p_national_id VARCHAR(50),
  IN p_gender VARCHAR(10), IN p_dob DATE, IN p_address TEXT,
  IN p_occupation VARCHAR(150), IN p_next_of_kin_name VARCHAR(200),
  IN p_next_of_kin_phone VARCHAR(30), IN p_next_of_kin_relation VARCHAR(100),
  IN p_status VARCHAR(20)
)
BEGIN
  UPDATE members SET
    firstname = p_firstname, lastname = p_lastname, email = p_email,
    phone = p_phone, national_id = p_national_id, gender = p_gender,
    dob = p_dob, address = p_address, occupation = p_occupation,
    next_of_kin_name = p_next_of_kin_name, next_of_kin_phone = p_next_of_kin_phone,
    next_of_kin_relation = p_next_of_kin_relation, status = p_status,
    date_updated = NOW()
  WHERE id = p_id;
END$$

CREATE PROCEDURE `sp_delete_member`(IN p_id INT)
BEGIN
  DELETE FROM members WHERE id = p_id;
END$$

CREATE PROCEDURE `sp_update_member_last_login`(IN p_id INT)
BEGIN
  UPDATE members SET last_login = NOW(), login_attempts = 0, last_attempt = NULL WHERE id = p_id;
END$$

-- ========================
-- SAVINGS
-- ========================

CREATE PROCEDURE `sp_get_member_savings`(IN p_member_id INT)
BEGIN
  SELECT s.*, m.firstname, m.lastname, m.member_no,
         u.firstname AS recorded_by_name
  FROM savings s
  JOIN members m ON s.member_id = m.id
  LEFT JOIN users u ON s.recorded_by = u.id
  WHERE s.member_id = p_member_id
  ORDER BY s.date_added DESC;
END$$

CREATE PROCEDURE `sp_record_savings_deposit`(
  IN p_member_id INT, IN p_amount DECIMAL(15,2),
  IN p_description TEXT, IN p_recorded_by INT
)
BEGIN
  DECLARE current_balance DECIMAL(15,2);
  DECLARE new_balance DECIMAL(15,2);
  DECLARE t_ref VARCHAR(50);
  SET t_ref = CONCAT('DEP-', DATE_FORMAT(NOW(),'%Y%m%d'), '-', FLOOR(RAND()*900000+100000));
  SELECT savings_balance INTO current_balance FROM members WHERE id = p_member_id;
  SET new_balance = current_balance + p_amount;
  UPDATE members SET savings_balance = new_balance, date_updated = NOW() WHERE id = p_member_id;
  INSERT INTO savings(member_id, transaction_ref, type, amount, balance_after, description, recorded_by)
  VALUES(p_member_id, t_ref, 'deposit', p_amount, new_balance, p_description, p_recorded_by);
  SELECT LAST_INSERT_ID() AS transaction_id, t_ref AS reference, new_balance;
END$$

CREATE PROCEDURE `sp_record_savings_withdrawal`(
  IN p_member_id INT, IN p_amount DECIMAL(15,2),
  IN p_description TEXT, IN p_recorded_by INT
)
BEGIN
  DECLARE current_balance DECIMAL(15,2);
  DECLARE new_balance DECIMAL(15,2);
  DECLARE t_ref VARCHAR(50);
  SET t_ref = CONCAT('WDR-', DATE_FORMAT(NOW(),'%Y%m%d'), '-', FLOOR(RAND()*900000+100000));
  SELECT savings_balance INTO current_balance FROM members WHERE id = p_member_id;
  IF (current_balance - p_amount) < 20000 THEN
    SELECT 0 AS transaction_id, 'Insufficient balance. Minimum balance of UGX 20,000 must be maintained.' AS reference, current_balance;
  ELSE
    SET new_balance = current_balance - p_amount;
    UPDATE members SET savings_balance = new_balance, date_updated = NOW() WHERE id = p_member_id;
    INSERT INTO savings(member_id, transaction_ref, type, amount, balance_after, description, recorded_by)
    VALUES(p_member_id, t_ref, 'withdrawal', p_amount, new_balance, p_description, p_recorded_by);
    SELECT LAST_INSERT_ID() AS transaction_id, t_ref AS reference, new_balance;
  END IF;
END$$

-- ========================
-- LOANS
-- ========================

CREATE PROCEDURE `sp_get_all_loans`(IN p_status VARCHAR(20))
BEGIN
  SELECT la.*, m.firstname, m.lastname, m.member_no, m.phone,
         u.firstname AS approved_by_name,
         g.firstname AS guarantor_firstname, g.lastname AS guarantor_lastname
  FROM loan_applications la
  JOIN members m ON la.member_id = m.id
  LEFT JOIN users u ON la.approved_by = u.id
  LEFT JOIN members g ON la.guarantor_id = g.id
  WHERE (p_status = '' OR la.status = p_status)
  ORDER BY la.date_applied DESC;
END$$

CREATE PROCEDURE `sp_get_member_loans`(IN p_member_id INT)
BEGIN
  SELECT la.*, g.firstname AS guarantor_firstname, g.lastname AS guarantor_lastname
  FROM loan_applications la
  LEFT JOIN members g ON la.guarantor_id = g.id
  WHERE la.member_id = p_member_id
  ORDER BY la.date_applied DESC;
END$$

CREATE PROCEDURE `sp_get_loan_by_id`(IN p_id INT)
BEGIN
  SELECT la.*, m.firstname, m.lastname, m.member_no, m.savings_balance,
         g.firstname AS guarantor_firstname, g.lastname AS guarantor_lastname
  FROM loan_applications la
  JOIN members m ON la.member_id = m.id
  LEFT JOIN members g ON la.guarantor_id = g.id
  WHERE la.id = p_id LIMIT 1;
END$$

CREATE PROCEDURE `sp_apply_loan`(
  IN p_member_id INT, IN p_amount DECIMAL(15,2), IN p_purpose TEXT,
  IN p_repayment_period INT, IN p_guarantor_id INT, IN p_collateral TEXT
)
BEGIN
  DECLARE interest_rate DECIMAL(5,2);
  DECLARE monthly DECIMAL(15,2);
  DECLARE app_no VARCHAR(30);
  SELECT interest_rate INTO interest_rate FROM system_settings WHERE id = 1;
  SET monthly = ROUND((p_amount * (interest_rate/100/12)) / (1 - POW(1 + (interest_rate/100/12), -p_repayment_period)), 2);
  SET app_no = CONCAT('LN-', DATE_FORMAT(NOW(),'%Y%m%d'), '-', FLOOR(RAND()*9000+1000));
  INSERT INTO loan_applications(application_no, member_id, amount_requested, purpose,
    repayment_period, interest_rate, monthly_payment, guarantor_id, collateral)
  VALUES(app_no, p_member_id, p_amount, p_purpose, p_repayment_period,
    interest_rate, monthly, p_guarantor_id, p_collateral);
  SELECT LAST_INSERT_ID() AS loan_id, app_no AS application_no, monthly AS monthly_payment;
END$$

CREATE PROCEDURE `sp_approve_loan`(IN p_loan_id INT, IN p_approved_by INT)
BEGIN
  UPDATE loan_applications SET
    status = 'approved', approved_by = p_approved_by,
    approved_date = NOW(), disbursed_amount = amount_requested,
    disbursed_date = NOW(), date_updated = NOW()
  WHERE id = p_loan_id AND status = 'pending';
  UPDATE members m
  JOIN loan_applications la ON la.member_id = m.id
  SET m.loan_balance = m.loan_balance + la.amount_requested
  WHERE la.id = p_loan_id;
END$$

CREATE PROCEDURE `sp_reject_loan`(IN p_loan_id INT, IN p_approved_by INT, IN p_reason TEXT)
BEGIN
  UPDATE loan_applications SET
    status = 'rejected', approved_by = p_approved_by,
    rejection_reason = p_reason, date_updated = NOW()
  WHERE id = p_loan_id;
END$$

CREATE PROCEDURE `sp_record_loan_repayment`(
  IN p_loan_id INT, IN p_member_id INT, IN p_amount DECIMAL(15,2),
  IN p_recorded_by INT
)
BEGIN
  DECLARE outstanding DECIMAL(15,2);
  DECLARE rate DECIMAL(5,2);
  DECLARE interest DECIMAL(15,2);
  DECLARE principal DECIMAL(15,2);
  DECLARE new_balance DECIMAL(15,2);
  DECLARE pay_ref VARCHAR(50);
  SET pay_ref = CONCAT('RPY-', DATE_FORMAT(NOW(),'%Y%m%d'), '-', FLOOR(RAND()*900000+100000));
  SELECT la.amount_requested, la.interest_rate INTO outstanding, rate
  FROM loan_applications la WHERE la.id = p_loan_id;
  SELECT loan_balance INTO outstanding FROM members WHERE id = p_member_id;
  SET interest = ROUND(outstanding * (rate/100/12), 2);
  SET principal = p_amount - interest;
  SET new_balance = outstanding - principal;
  IF new_balance < 0 THEN SET new_balance = 0; END IF;
  UPDATE members SET loan_balance = new_balance, date_updated = NOW() WHERE id = p_member_id;
  INSERT INTO loan_repayments(loan_id, member_id, amount_paid, principal_paid, interest_paid,
    balance_after, payment_ref, recorded_by)
  VALUES(p_loan_id, p_member_id, p_amount, principal, interest, new_balance, pay_ref, p_recorded_by);
  IF new_balance = 0 THEN
    UPDATE loan_applications SET status = 'paid', date_updated = NOW() WHERE id = p_loan_id;
  END IF;
  SELECT LAST_INSERT_ID() AS repayment_id, pay_ref AS reference, new_balance AS remaining_balance;
END$$

-- ========================
-- EVENTS
-- ========================

CREATE PROCEDURE `sp_get_events`(IN p_limit INT, IN p_featured_only TINYINT)
BEGIN
  IF p_limit = 0 THEN
    SELECT * FROM events
    WHERE status = 1 AND (p_featured_only = 0 OR is_featured = 1)
    ORDER BY event_date ASC;
  ELSE
    SELECT * FROM events
    WHERE status = 1 AND (p_featured_only = 0 OR is_featured = 1)
    ORDER BY event_date ASC LIMIT p_limit;
  END IF;
END$$

CREATE PROCEDURE `sp_get_event_by_id`(IN p_id INT)
BEGIN
  SELECT * FROM events WHERE id = p_id LIMIT 1;
END$$

CREATE PROCEDURE `sp_save_event`(
  IN p_id INT, IN p_title VARCHAR(255), IN p_description TEXT,
  IN p_event_date DATE, IN p_event_time TIME, IN p_location VARCHAR(255),
  IN p_img_path VARCHAR(255), IN p_is_featured TINYINT, IN p_status TINYINT
)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO events(title, description, event_date, event_time, location, img_path, is_featured, status)
    VALUES(p_title, p_description, p_event_date, p_event_time, p_location, p_img_path, p_is_featured, p_status);
    SELECT LAST_INSERT_ID() AS new_id;
  ELSE
    UPDATE events SET
      title = p_title, description = p_description, event_date = p_event_date,
      event_time = p_event_time, location = p_location,
      is_featured = p_is_featured, status = p_status
    WHERE id = p_id;
    IF p_img_path != '' THEN UPDATE events SET img_path = p_img_path WHERE id = p_id; END IF;
    SELECT p_id AS new_id;
  END IF;
END$$

CREATE PROCEDURE `sp_delete_event`(IN p_id INT)
BEGIN
  SELECT img_path FROM events WHERE id = p_id;
  DELETE FROM events WHERE id = p_id;
END$$

-- ========================
-- BLOGS
-- ========================

CREATE PROCEDURE `sp_get_blogs`(IN p_limit INT, IN p_featured_only TINYINT, IN p_category VARCHAR(100))
BEGIN
  IF p_limit = 0 THEN
    SELECT b.*, u.firstname AS author_firstname, u.lastname AS author_lastname
    FROM blogs b LEFT JOIN users u ON b.author_id = u.id
    WHERE b.status = 1
      AND (p_featured_only = 0 OR b.is_featured = 1)
      AND (p_category = '' OR b.category = p_category)
    ORDER BY b.date_created DESC;
  ELSE
    SELECT b.*, u.firstname AS author_firstname, u.lastname AS author_lastname
    FROM blogs b LEFT JOIN users u ON b.author_id = u.id
    WHERE b.status = 1
      AND (p_featured_only = 0 OR b.is_featured = 1)
      AND (p_category = '' OR b.category = p_category)
    ORDER BY b.date_created DESC LIMIT p_limit;
  END IF;
END$$

CREATE PROCEDURE `sp_get_blog_by_slug`(IN p_slug VARCHAR(255))
BEGIN
  SELECT b.*, u.firstname AS author_firstname, u.lastname AS author_lastname
  FROM blogs b LEFT JOIN users u ON b.author_id = u.id
  WHERE b.slug = p_slug AND b.status = 1 LIMIT 1;
END$$

CREATE PROCEDURE `sp_save_blog`(
  IN p_id INT, IN p_title VARCHAR(255), IN p_slug VARCHAR(255),
  IN p_content LONGTEXT, IN p_excerpt TEXT, IN p_banner_path VARCHAR(255),
  IN p_category VARCHAR(100), IN p_meta_description TEXT,
  IN p_keywords VARCHAR(255), IN p_author_id INT,
  IN p_is_featured TINYINT, IN p_status TINYINT
)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO blogs(title, slug, content, excerpt, banner_path, category, meta_description,
      keywords, author_id, is_featured, status)
    VALUES(p_title, p_slug, p_content, p_excerpt, p_banner_path, p_category,
      p_meta_description, p_keywords, p_author_id, p_is_featured, p_status);
    SELECT LAST_INSERT_ID() AS new_id;
  ELSE
    UPDATE blogs SET
      title = p_title, slug = p_slug, content = p_content, excerpt = p_excerpt,
      category = p_category, meta_description = p_meta_description,
      keywords = p_keywords, is_featured = p_is_featured, status = p_status,
      date_updated = NOW()
    WHERE id = p_id;
    IF p_banner_path != '' THEN UPDATE blogs SET banner_path = p_banner_path WHERE id = p_id; END IF;
    SELECT p_id AS new_id;
  END IF;
END$$

CREATE PROCEDURE `sp_delete_blog`(IN p_id INT)
BEGIN
  SELECT banner_path FROM blogs WHERE id = p_id;
  DELETE FROM blogs WHERE id = p_id;
END$$

CREATE PROCEDURE `sp_increment_blog_views`(IN p_id INT)
BEGIN
  UPDATE blogs SET views = views + 1 WHERE id = p_id;
END$$

-- ========================
-- TOPICS
-- ========================

CREATE PROCEDURE `sp_get_topics`(IN p_active_only TINYINT)
BEGIN
  SELECT * FROM topics WHERE (p_active_only = 0 OR status = 1) ORDER BY name;
END$$

CREATE PROCEDURE `sp_save_topic`(IN p_id INT, IN p_name VARCHAR(150), IN p_description TEXT, IN p_status TINYINT)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO topics(name, description, status) VALUES(p_name, p_description, p_status);
    SELECT LAST_INSERT_ID() AS new_id;
  ELSE
    UPDATE topics SET name = p_name, description = p_description, status = p_status WHERE id = p_id;
    SELECT p_id AS new_id;
  END IF;
END$$

CREATE PROCEDURE `sp_delete_topic`(IN p_id INT)
BEGIN
  DELETE FROM topics WHERE id = p_id;
END$$

-- ========================
-- NOTICES
-- ========================

CREATE PROCEDURE `sp_get_notices`()
BEGIN
  SELECT * FROM notices WHERE is_active = 1 AND (date_expires IS NULL OR date_expires > NOW()) ORDER BY date_added DESC;
END$$

CREATE PROCEDURE `sp_save_notice`(
  IN p_id INT, IN p_title VARCHAR(255), IN p_content TEXT,
  IN p_type VARCHAR(20), IN p_is_active TINYINT, IN p_date_expires DATETIME
)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO notices(title, content, type, is_active, date_expires)
    VALUES(p_title, p_content, p_type, p_is_active, p_date_expires);
    SELECT LAST_INSERT_ID() AS new_id;
  ELSE
    UPDATE notices SET title = p_title, content = p_content, type = p_type,
      is_active = p_is_active, date_expires = p_date_expires WHERE id = p_id;
    SELECT p_id AS new_id;
  END IF;
END$$

CREATE PROCEDURE `sp_delete_notice`(IN p_id INT)
BEGIN
  DELETE FROM notices WHERE id = p_id;
END$$

-- ========================
-- APPOINTMENTS / CONTACT
-- ========================

CREATE PROCEDURE `sp_save_appointment`(
  IN p_fullname VARCHAR(200), IN p_email VARCHAR(150), IN p_phone VARCHAR(30),
  IN p_subject VARCHAR(255), IN p_message TEXT,
  IN p_preferred_date DATE, IN p_preferred_time TIME
)
BEGIN
  INSERT INTO appointment_request(fullname, email, phone, subject, message, preferred_date, preferred_time)
  VALUES(p_fullname, p_email, p_phone, p_subject, p_message, p_preferred_date, p_preferred_time);
  SELECT LAST_INSERT_ID() AS new_id;
END$$

CREATE PROCEDURE `sp_get_appointments`(IN p_status VARCHAR(20))
BEGIN
  SELECT * FROM appointment_request
  WHERE (p_status = '' OR status = p_status)
  ORDER BY date_added DESC;
END$$

CREATE PROCEDURE `sp_update_appointment_status`(IN p_id INT, IN p_status VARCHAR(20), IN p_notes TEXT)
BEGIN
  UPDATE appointment_request SET status = p_status, notes = p_notes WHERE id = p_id;
END$$

-- ========================
-- CHATBOT / FAQ
-- ========================

CREATE PROCEDURE `sp_chatbot_search_faq`(IN p_query VARCHAR(500))
BEGIN
  SELECT id, question, answer, category, hits,
    MATCH(question, answer, keywords) AGAINST(p_query IN NATURAL LANGUAGE MODE) AS relevance
  FROM chatbot_faqs
  WHERE status = 1
    AND MATCH(question, answer, keywords) AGAINST(p_query IN NATURAL LANGUAGE MODE)
  ORDER BY relevance DESC
  LIMIT 3;
END$$

CREATE PROCEDURE `sp_chatbot_log_message`(
  IN p_session_id VARCHAR(100), IN p_visitor_name VARCHAR(150),
  IN p_message TEXT, IN p_response TEXT,
  IN p_faq_id INT, IN p_is_resolved TINYINT, IN p_ip VARCHAR(45)
)
BEGIN
  INSERT INTO chatbot_messages(session_id, visitor_name, message, response, faq_id, is_resolved, ip_address)
  VALUES(p_session_id, p_visitor_name, p_message, p_response, p_faq_id, p_is_resolved, p_ip);
  SELECT LAST_INSERT_ID() AS message_id;
END$$

CREATE PROCEDURE `sp_chatbot_save_suggestion`(IN p_question TEXT, IN p_session_id VARCHAR(100))
BEGIN
  DECLARE existing_id INT DEFAULT 0;
  SELECT id INTO existing_id FROM chatbot_suggestions
  WHERE question = p_question AND status = 'pending' LIMIT 1;
  IF existing_id > 0 THEN
    UPDATE chatbot_suggestions SET
      frequency = frequency + 1,
      sample_sessions = CONCAT(IFNULL(sample_sessions,'[]'), ',', p_session_id)
    WHERE id = existing_id;
  ELSE
    INSERT INTO chatbot_suggestions(question, frequency, sample_sessions)
    VALUES(p_question, 1, p_session_id);
  END IF;
END$$

CREATE PROCEDURE `sp_chatbot_get_faqs`(IN p_status TINYINT)
BEGIN
  SELECT * FROM chatbot_faqs
  WHERE (p_status = -1 OR status = p_status)
  ORDER BY category, hits DESC;
END$$

CREATE PROCEDURE `sp_chatbot_save_faq`(
  IN p_id INT, IN p_question TEXT, IN p_answer TEXT,
  IN p_category VARCHAR(100), IN p_keywords VARCHAR(500),
  IN p_status TINYINT, IN p_created_by INT
)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO chatbot_faqs(question, answer, category, keywords, status, created_by)
    VALUES(p_question, p_answer, p_category, p_keywords, p_status, p_created_by);
    SELECT LAST_INSERT_ID() AS new_id;
  ELSE
    UPDATE chatbot_faqs SET
      question = p_question, answer = p_answer, category = p_category,
      keywords = p_keywords, status = p_status, date_updated = NOW()
    WHERE id = p_id;
    SELECT p_id AS new_id;
  END IF;
END$$

CREATE PROCEDURE `sp_chatbot_delete_faq`(IN p_id INT)
BEGIN
  DELETE FROM chatbot_faqs WHERE id = p_id;
END$$

CREATE PROCEDURE `sp_chatbot_increment_hits`(IN p_faq_id INT)
BEGIN
  UPDATE chatbot_faqs SET hits = hits + 1 WHERE id = p_faq_id;
END$$

CREATE PROCEDURE `sp_chatbot_get_suggestions`(IN p_status VARCHAR(20))
BEGIN
  SELECT * FROM chatbot_suggestions
  WHERE (p_status = '' OR status = p_status)
  ORDER BY frequency DESC, date_added DESC;
END$$

CREATE PROCEDURE `sp_chatbot_promote_suggestion`(
  IN p_suggestion_id INT, IN p_answer TEXT,
  IN p_category VARCHAR(100), IN p_keywords VARCHAR(500),
  IN p_reviewed_by INT
)
BEGIN
  DECLARE v_question TEXT;
  SELECT question INTO v_question FROM chatbot_suggestions WHERE id = p_suggestion_id;
  INSERT INTO chatbot_faqs(question, answer, category, keywords, created_by)
  VALUES(v_question, p_answer, p_category, p_keywords, p_reviewed_by);
  UPDATE chatbot_suggestions SET
    status = 'promoted', promoted_faq_id = LAST_INSERT_ID(),
    reviewed_by = p_reviewed_by, date_reviewed = NOW()
  WHERE id = p_suggestion_id;
  SELECT LAST_INSERT_ID() AS faq_id;
END$$

CREATE PROCEDURE `sp_chatbot_dismiss_suggestion`(IN p_id INT, IN p_reviewed_by INT)
BEGIN
  UPDATE chatbot_suggestions SET status = 'dismissed',
    reviewed_by = p_reviewed_by, date_reviewed = NOW()
  WHERE id = p_id;
END$$

-- ========================
-- DASHBOARD STATS
-- ========================

CREATE PROCEDURE `sp_get_dashboard_stats`()
BEGIN
  SELECT
    (SELECT COUNT(*) FROM members WHERE status = 'active') AS total_members,
    (SELECT COUNT(*) FROM members WHERE DATE(date_joined) = CURDATE()) AS new_members_today,
    (SELECT IFNULL(SUM(savings_balance),0) FROM members WHERE status = 'active') AS total_savings,
    (SELECT IFNULL(SUM(loan_balance),0) FROM members WHERE loan_balance > 0) AS total_loans_outstanding,
    (SELECT COUNT(*) FROM loan_applications WHERE status = 'pending') AS pending_loan_applications,
    (SELECT COUNT(*) FROM members WHERE loan_balance > 0) AS members_with_loans,
    (SELECT COUNT(*) FROM events WHERE event_date >= CURDATE() AND status = 1) AS upcoming_events,
    (SELECT COUNT(*) FROM appointment_request WHERE status = 'pending') AS pending_appointments,
    (SELECT COUNT(*) FROM chatbot_suggestions WHERE status = 'pending') AS chatbot_suggestions,
    (SELECT COUNT(*) FROM chatbot_messages WHERE DATE(date_added) = CURDATE()) AS chatbot_today;
END$$

-- ========================
-- AUDIT LOG
-- ========================

CREATE PROCEDURE `sp_audit_log`(
  IN p_user_type VARCHAR(10), IN p_user_id INT,
  IN p_action VARCHAR(255), IN p_description TEXT, IN p_ip VARCHAR(45)
)
BEGIN
  INSERT INTO audit_log(user_type, user_id, action, description, ip_address)
  VALUES(p_user_type, p_user_id, p_action, p_description, p_ip);
END$$

-- ========================
-- PUBLIC SEARCH
-- ========================

CREATE PROCEDURE `sp_search_public`(IN p_term VARCHAR(200))
BEGIN
  SELECT 'event' AS type, id, title, description AS excerpt, NULL AS slug,
    event_date AS date_field, img_path AS image
  FROM events WHERE status = 1
    AND (title LIKE CONCAT('%',p_term,'%') OR description LIKE CONCAT('%',p_term,'%'))
  UNION ALL
  SELECT 'blog' AS type, id, title, excerpt, slug,
    date_created AS date_field, banner_path AS image
  FROM blogs WHERE status = 1
    AND (title LIKE CONCAT('%',p_term,'%') OR content LIKE CONCAT('%',p_term,'%') OR excerpt LIKE CONCAT('%',p_term,'%'))
  ORDER BY date_field DESC
  LIMIT 20;
END$$

DELIMITER ;
