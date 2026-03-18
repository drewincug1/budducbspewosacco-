-- Migration: Refine member relations table
-- Date: 2026-03-17

ALTER TABLE `member_relations`
MODIFY COLUMN `relation_type` VARCHAR(100) NOT NULL,
ADD COLUMN `id_number` VARCHAR(100) DEFAULT NULL AFTER `remarks`;

-- Update stored procedure to handle id_number
DELIMITER $$

DROP PROCEDURE IF EXISTS `sp_save_member_relation`$$
CREATE PROCEDURE `sp_save_member_relation`(
  IN p_member_id INT, IN p_relation_type VARCHAR(100), IN p_is_primary TINYINT(1),
  IN p_title VARCHAR(20), IN p_name VARCHAR(255), IN p_address TEXT,
  IN p_phone VARCHAR(30), IN p_mobile VARCHAR(30), IN p_email VARCHAR(150),
  IN p_gender VARCHAR(20), IN p_dob DATE, IN p_relation VARCHAR(100), 
  IN p_remarks TEXT, IN p_id_number VARCHAR(100)
)
BEGIN
  INSERT INTO member_relations(
    member_id, relation_type, is_primary_nok, title, name, address, 
    phone, mobile, email, gender, dob, relation, remarks, id_number
  )
  VALUES(
    p_member_id, p_relation_type, p_is_primary, p_title, p_name, p_address,
    p_phone, p_mobile, p_email, p_gender, p_dob, p_relation, p_remarks, p_id_number
  );
END$$

DELIMITER ;
