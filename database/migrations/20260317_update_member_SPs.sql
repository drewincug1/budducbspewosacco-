-- Migration: Update stored procedures for expanded member data
-- Date: 2026-03-17

DELIMITER $$

-- Redefine sp_get_member_by_id to include all new fields
DROP PROCEDURE IF EXISTS `sp_get_member_by_id`$$
CREATE PROCEDURE `sp_get_member_by_id`(IN p_id INT)
BEGIN
  SELECT * FROM members WHERE id = p_id LIMIT 1;
END$$

-- Redefine sp_save_member with all expanded fields
DROP PROCEDURE IF EXISTS `sp_save_member`$$
CREATE PROCEDURE `sp_save_member`(
  IN p_firstname VARCHAR(150), IN p_middle_name VARCHAR(150), IN p_lastname VARCHAR(150),
  IN p_email VARCHAR(150), IN p_phone VARCHAR(30),
  IN p_national_id VARCHAR(50), IN p_identification_type VARCHAR(100),
  IN p_identification_no VARCHAR(100), IN p_identification_expiry DATE,
  IN p_issued_by VARCHAR(150), IN p_gender VARCHAR(10),
  IN p_dob DATE, IN p_literacy_level VARCHAR(100), IN p_marital_status VARCHAR(50),
  IN p_household_members INT, IN p_number_of_children INT, IN p_number_of_dependents INT,
  IN p_disability_type VARCHAR(100), IN p_is_disabled TINYINT(1),
  IN p_address TEXT, IN p_address_type VARCHAR(100), IN p_city_area VARCHAR(150),
  IN p_sub_county VARCHAR(150), IN p_parish VARCHAR(150), IN p_village VARCHAR(150),
  IN p_location VARCHAR(255), IN p_mailing_address_1 TEXT, IN p_mailing_address_2 TEXT,
  IN p_occupation VARCHAR(150), IN p_employment_type VARCHAR(50),
  IN p_designation VARCHAR(150), IN p_institution_name VARCHAR(255),
  IN p_institution_details TEXT, IN p_working_since DATE, IN p_work_permit_no VARCHAR(100),
  IN p_gross_income DECIMAL(15,2), IN p_family_income DECIMAL(15,2),
  IN p_other_income DECIMAL(15,2), IN p_total_income DECIMAL(15,2),
  IN p_net_savings DECIMAL(15,2), IN p_rent_expenses DECIMAL(15,2),
  IN p_other_expenses DECIMAL(15,2), IN p_total_expenses DECIMAL(15,2),
  IN p_password VARCHAR(255), IN p_member_no VARCHAR(30), IN p_opened_by INT
)
BEGIN
  INSERT INTO members(
    member_no, firstname, middle_name, lastname, email, phone,
    national_id, identification_type, identification_no, identification_expiry,
    issued_by, gender, dob, literacy_level, marital_status,
    household_members, number_of_children, number_of_dependents,
    disability_type, is_disabled, address, address_type, city_area,
    sub_county, parish, village, location, mailing_address_1, mailing_address_2,
    occupation, employment_type, designation, institution_name,
    institution_details, working_since, work_permit_no,
    gross_income, family_income, other_income, total_income,
    net_savings, rent_expenses, other_expenses, total_expenses,
    password, opened_on, opened_by
  )
  VALUES(
    p_member_no, p_firstname, p_middle_name, p_lastname, p_email, p_phone,
    p_national_id, p_identification_type, p_identification_no, p_identification_expiry,
    p_issued_by, p_gender, p_dob, p_literacy_level, p_marital_status,
    p_household_members, p_number_of_children, p_number_of_dependents,
    p_disability_type, p_is_disabled, p_address, p_address_type, p_city_area,
    p_sub_county, p_parish, p_village, p_location, p_mailing_address_1, p_mailing_address_2,
    p_occupation, p_employment_type, p_designation, p_institution_name,
    p_institution_details, p_working_since, p_work_permit_no,
    p_gross_income, p_family_income, p_other_income, p_total_income,
    p_net_savings, p_rent_expenses, p_other_expenses, p_total_expenses,
    p_password, CURDATE(), p_opened_by
  );
  SELECT LAST_INSERT_ID() AS new_id;
END$$

-- Redefine sp_update_member with expanded fields
DROP PROCEDURE IF EXISTS `sp_update_member`$$
CREATE PROCEDURE `sp_update_member`(
  IN p_id INT, IN p_firstname VARCHAR(150), IN p_middle_name VARCHAR(150), IN p_lastname VARCHAR(150),
  IN p_email VARCHAR(150), IN p_phone VARCHAR(30),
  IN p_national_id VARCHAR(50), IN p_identification_type VARCHAR(100),
  IN p_identification_no VARCHAR(100), IN p_identification_expiry DATE,
  IN p_issued_by VARCHAR(150), IN p_gender VARCHAR(10),
  IN p_dob DATE, IN p_literacy_level VARCHAR(100), IN p_marital_status VARCHAR(50),
  IN p_household_members INT, IN p_number_of_children INT, IN p_number_of_dependents INT,
  IN p_disability_type VARCHAR(100), IN p_is_disabled TINYINT(1),
  IN p_address TEXT, IN p_address_type VARCHAR(100), IN p_city_area VARCHAR(150),
  IN p_sub_county VARCHAR(150), IN p_parish VARCHAR(150), IN p_village VARCHAR(150),
  IN p_location VARCHAR(255), IN p_mailing_address_1 TEXT, IN p_mailing_address_2 TEXT,
  IN p_occupation VARCHAR(150), IN p_employment_type VARCHAR(50),
  IN p_designation VARCHAR(150), IN p_institution_name VARCHAR(255),
  IN p_institution_details TEXT, IN p_working_since DATE, IN p_work_permit_no VARCHAR(100),
  IN p_gross_income DECIMAL(15,2), IN p_family_income DECIMAL(15,2),
  IN p_other_income DECIMAL(15,2), IN p_total_income DECIMAL(15,2),
  IN p_net_savings DECIMAL(15,2), IN p_rent_expenses DECIMAL(15,2),
  IN p_other_expenses DECIMAL(15,2), IN p_total_expenses DECIMAL(15,2),
  IN p_status VARCHAR(20)
)
BEGIN
  UPDATE members SET
    firstname = p_firstname, middle_name = p_middle_name, lastname = p_lastname,
    email = p_email, phone = p_phone,
    national_id = p_national_id, identification_type = p_identification_type,
    identification_no = p_identification_no, identification_expiry = p_identification_expiry,
    issued_by = p_issued_by, gender = p_gender, dob = p_dob,
    literacy_level = p_literacy_level, marital_status = p_marital_status,
    household_members = p_household_members, number_of_children = p_number_of_children,
    number_of_dependents = p_number_of_dependents, disability_type = p_disability_type,
    is_disabled = p_is_disabled, address = p_address, address_type = p_address_type,
    city_area = p_city_area, sub_county = p_sub_county, parish = p_parish,
    village = p_village, location = p_location,
    mailing_address_1 = p_mailing_address_1, mailing_address_2 = p_mailing_address_2,
    occupation = p_occupation, employment_type = p_employment_type,
    designation = p_designation, institution_name = p_institution_name,
    institution_details = p_institution_details, working_since = p_working_since,
    work_permit_no = p_work_permit_no, gross_income = p_gross_income,
    family_income = p_family_income, other_income = p_other_income,
    total_income = p_total_income, net_savings = p_net_savings,
    rent_expenses = p_rent_expenses, other_expenses = p_other_expenses,
    total_expenses = p_total_expenses, status = p_status,
    date_updated = NOW()
  WHERE id = p_id;
END$$

-- Procedures for Member Relations (NOK, Officials)
CREATE PROCEDURE `sp_get_member_relations`(IN p_member_id INT)
BEGIN
  SELECT * FROM member_relations WHERE member_id = p_member_id ORDER BY is_primary_nok DESC, date_added ASC;
END$$

CREATE PROCEDURE `sp_save_member_relation`(
  IN p_member_id INT, IN p_relation_type VARCHAR(50), IN p_is_primary TINYINT(1),
  IN p_title VARCHAR(20), IN p_name VARCHAR(255), IN p_address TEXT,
  IN p_phone VARCHAR(30), IN p_mobile VARCHAR(30), IN p_email VARCHAR(150),
  IN p_gender VARCHAR(20), IN p_dob DATE, IN p_relation VARCHAR(100), IN p_remarks TEXT
)
BEGIN
  INSERT INTO member_relations(
    member_id, relation_type, is_primary_nok, title, name, address, 
    phone, mobile, email, gender, dob, relation, remarks
  )
  VALUES(
    p_member_id, p_relation_type, p_is_primary, p_title, p_name, p_address,
    p_phone, p_mobile, p_email, p_gender, p_dob, p_relation, p_remarks
  );
END$$

CREATE PROCEDURE `sp_delete_member_relations`(IN p_member_id INT, IN p_type VARCHAR(50))
BEGIN
  DELETE FROM member_relations WHERE member_id = p_member_id AND (p_type = '' OR relation_type = p_type);
END$$

DELIMITER ;
