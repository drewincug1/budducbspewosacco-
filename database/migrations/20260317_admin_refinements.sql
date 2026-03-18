-- Migration: Add closure time to system_settings and create products table
-- Date: 2026-03-17

-- 1. Add closure time columns to system_settings
ALTER TABLE `system_settings` 
ADD COLUMN `opening_time` TIME DEFAULT '08:00:00',
ADD COLUMN `closing_time` TIME DEFAULT '17:00:00';

-- 2. Create products table
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('Savings', 'Loans', 'Shares', 'Other') NOT NULL DEFAULT 'Savings',
  `icon` varchar(100) DEFAULT 'fas fa-box',
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Update stored procedures
DELIMITER $$

DROP PROCEDURE IF EXISTS `sp_update_system_settings`$$
CREATE PROCEDURE `sp_update_system_settings`(
  IN p_name VARCHAR(255), IN p_short_name VARCHAR(100),
  IN p_title VARCHAR(255), IN p_email VARCHAR(150),
  IN p_phone VARCHAR(50), IN p_address TEXT,
  IN p_tagline VARCHAR(255), IN p_facebook VARCHAR(255),
  IN p_twitter VARCHAR(255), IN p_instagram VARCHAR(255),
  IN p_whatsapp VARCHAR(50), IN p_registration_fee DECIMAL(15,2),
  IN p_share_value DECIMAL(15,2), IN p_interest_rate DECIMAL(5,2),
  IN p_max_loan_multiplier INT, IN p_opening_time TIME, IN p_closing_time TIME
)
BEGIN
  UPDATE system_settings SET
    name = p_name, short_name = p_short_name, title = p_title,
    email = p_email, phone = p_phone, address = p_address,
    tagline = p_tagline, facebook = p_facebook, twitter = p_twitter,
    instagram = p_instagram, whatsapp = p_whatsapp,
    registration_fee = p_registration_fee, share_value = p_share_value,
    interest_rate = p_interest_rate, max_loan_multiplier = p_max_loan_multiplier,
    opening_time = p_opening_time, closing_time = p_closing_time,
    date_updated = NOW()
  WHERE id = 1;
END$$

DROP PROCEDURE IF EXISTS `sp_get_products`$$
CREATE PROCEDURE `sp_get_products`()
BEGIN
  SELECT * FROM products ORDER BY category, name;
END$$

DROP PROCEDURE IF EXISTS `sp_save_product`$$
CREATE PROCEDURE `sp_save_product`(
  IN p_id INT, IN p_name VARCHAR(255), IN p_description TEXT,
  IN p_category VARCHAR(20), IN p_icon VARCHAR(100),
  IN p_link VARCHAR(255), IN p_status TINYINT
)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO products(name, description, category, icon, link, status)
    VALUES(p_name, p_description, p_category, p_icon, p_link, p_status);
    SELECT LAST_INSERT_ID() AS new_id;
  ELSE
    UPDATE products SET
      name = p_name, description = p_description, category = p_category,
      icon = p_icon, link = p_link, status = p_status,
      date_updated = NOW()
    WHERE id = p_id;
    SELECT p_id AS new_id;
  END IF;
END$$

DROP PROCEDURE IF EXISTS `sp_delete_product`$$
CREATE PROCEDURE `sp_delete_product`(IN p_id INT)
BEGIN
  DELETE FROM products WHERE id = p_id;
END$$

DELIMITER ;

-- 4. Seed initial products based on existing services
INSERT INTO `products` (`name`, `description`, `category`, `icon`, `link`) VALUES
('Group Savings', 'Pool resources with friends or community members.', 'Savings', 'fas fa-users', '?p=savings'),
('Fixed Deposits', 'Lock in your funds for a fixed period with high interest.', 'Savings', 'fas fa-lock', '?p=savings'),
('Individual Savings', 'Personal savings account with flexible deposits.', 'Savings', 'fas fa-user', '?p=savings'),
('Business Loans', 'Capital to start, expand, or stock your business.', 'Loans', 'fas fa-briefcase', '?p=loans'),
('Agricultural Loans', 'Inputs, equipment, and working capital for farmers.', 'Loans', 'fas fa-seedling', '?p=loans'),
('Boda Boda Loans', 'Motorcycle purchase or repair loans.', 'Loans', 'fas fa-motorcycle', '?p=loans');
