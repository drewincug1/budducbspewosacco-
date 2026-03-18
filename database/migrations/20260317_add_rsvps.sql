-- RSVP Table and Stored Procedure
CREATE TABLE IF NOT EXISTS `event_rsvps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `status` enum('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `event_id` (`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DELIMITER $$
DROP PROCEDURE IF EXISTS `sp_save_event_rsvp`$$
CREATE PROCEDURE `sp_save_event_rsvp`(
  IN p_event_id INT,
  IN p_name VARCHAR(200),
  IN p_phone VARCHAR(30),
  IN p_member_id INT
)
BEGIN
  INSERT INTO event_rsvps(event_id, name, phone, member_id)
  VALUES(p_event_id, p_name, p_phone, p_member_id);
  SELECT LAST_INSERT_ID() AS rsvp_id;
END$$
DELIMITER ;
