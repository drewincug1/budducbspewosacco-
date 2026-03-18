-- Migration: Add payment proof fields to members table
-- Date: 2026-03-17

ALTER TABLE `members` 
ADD COLUMN `payment_proof` VARCHAR(255) DEFAULT NULL AFTER `opened_by`,
ADD COLUMN `payment_ref` VARCHAR(100) DEFAULT NULL AFTER `payment_proof`;
