-- Migration: Add expanded member fields and relations table
-- Date: 2026-03-17

-- Update members table with detailed fields
ALTER TABLE `members` 
ADD COLUMN `middle_name` VARCHAR(150) AFTER `firstname`,
ADD COLUMN `identification_type` VARCHAR(100) DEFAULT 'National ID' AFTER `national_id`,
ADD COLUMN `identification_no` VARCHAR(100) AFTER `identification_type`,
ADD COLUMN `identification_expiry` DATE AFTER `identification_no`,
ADD COLUMN `issued_by` VARCHAR(150) AFTER `identification_expiry`,
ADD COLUMN `literacy_level` VARCHAR(100) AFTER `issued_by`,
ADD COLUMN `marital_status` VARCHAR(50) AFTER `literacy_level`,
ADD COLUMN `household_members` INT DEFAULT 0 AFTER `marital_status`,
ADD COLUMN `number_of_children` INT DEFAULT 0 AFTER `household_members`,
ADD COLUMN `number_of_dependents` INT DEFAULT 0 AFTER `number_of_children`,
ADD COLUMN `disability_type` VARCHAR(100) DEFAULT 'Normal' AFTER `number_of_dependents`,
ADD COLUMN `is_disabled` TINYINT(1) DEFAULT 0 AFTER `disability_type`,
ADD COLUMN `opened_on` DATE AFTER `is_disabled`,
ADD COLUMN `opened_by` INT AFTER `opened_on`,
ADD COLUMN `address_type` VARCHAR(100) AFTER `address`,
ADD COLUMN `city_area` VARCHAR(150) AFTER `address_type`,
ADD COLUMN `sub_county` VARCHAR(150) AFTER `city_area`,
ADD COLUMN `parish` VARCHAR(150) AFTER `sub_county`,
ADD COLUMN `village` VARCHAR(150) AFTER `parish`,
ADD COLUMN `location` VARCHAR(255) AFTER `village`,
ADD COLUMN `mailing_address_1` TEXT AFTER `location`,
ADD COLUMN `mailing_address_2` TEXT AFTER `mailing_address_1`,
ADD COLUMN `employment_type` ENUM('Salaried', 'Self Employed') AFTER `occupation`,
ADD COLUMN `designation` VARCHAR(150) AFTER `employment_type`,
ADD COLUMN `institution_name` VARCHAR(255) AFTER `designation`,
ADD COLUMN `institution_details` TEXT AFTER `institution_name`,
ADD COLUMN `working_since` DATE AFTER `institution_details`,
ADD COLUMN `work_permit_no` VARCHAR(100) AFTER `working_since`,
ADD COLUMN `gross_income` DECIMAL(15,2) DEFAULT 0.00 AFTER `work_permit_no`,
ADD COLUMN `family_income` DECIMAL(15,2) DEFAULT 0.00 AFTER `gross_income`,
ADD COLUMN `other_income` DECIMAL(15,2) DEFAULT 0.00 AFTER `family_income`,
ADD COLUMN `total_income` DECIMAL(15,2) DEFAULT 0.00 AFTER `other_income`,
ADD COLUMN `net_savings` DECIMAL(15,2) DEFAULT 0.00 AFTER `total_income`,
ADD COLUMN `rent_expenses` DECIMAL(15,2) DEFAULT 0.00 AFTER `net_savings`,
ADD COLUMN `other_expenses` DECIMAL(15,2) DEFAULT 0.00 AFTER `rent_expenses`,
ADD COLUMN `total_expenses` DECIMAL(15,2) DEFAULT 0.00 AFTER `other_expenses`;

-- Update existing identification_no if national_id was used
UPDATE `members` SET `identification_no` = `national_id` WHERE `identification_no` IS NULL;

-- Create member_relations table
CREATE TABLE IF NOT EXISTS `member_relations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `member_id` int(11) NOT NULL,
  `relation_type` ENUM('Next of Kin', 'Official', 'Relation') NOT NULL,
  `is_primary_nok` TINYINT(1) DEFAULT 0,
  `title` VARCHAR(20) DEFAULT NULL,
  `name` VARCHAR(255) NOT NULL,
  `address` TEXT DEFAULT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `mobile` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `gender` VARCHAR(20) DEFAULT NULL,
  `dob` DATE DEFAULT NULL,
  `relation` VARCHAR(100) DEFAULT NULL,
  `remarks` TEXT DEFAULT NULL,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Migrate existing next of kin data from members table
INSERT INTO `member_relations` (`member_id`, `relation_type`, `is_primary_nok`, `name`, `phone`, `relation`)
SELECT `id`, 'Next of Kin', 1, `next_of_kin_name`, `next_of_kin_phone`, `next_of_kin_relation`
FROM `members`
WHERE `next_of_kin_name` IS NOT NULL AND `next_of_kin_name` != '';
