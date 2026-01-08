-- Sync WhatsApp numbers with phone numbers from vendor profiles
-- This ensures WhatsApp field uses the same number as the contact field

-- Update WhatsApp field to match contact field for all vendors
UPDATE `vendor` 
SET `whatsapp` = `kontak` 
WHERE `kontak` IS NOT NULL 
AND `kontak` != '' 
AND (`whatsapp` IS NULL OR `whatsapp` = '');

-- Clean up phone number format for WhatsApp (remove spaces, dashes, etc.)
UPDATE `vendor` 
SET `whatsapp` = REPLACE(REPLACE(REPLACE(`whatsapp`, ' ', ''), '-', ''), '(', '') 
WHERE `whatsapp` IS NOT NULL;

UPDATE `vendor` 
SET `whatsapp` = REPLACE(REPLACE(`whatsapp`, ')', ''), '+', '') 
WHERE `whatsapp` IS NOT NULL;

-- Ensure Indonesian numbers start with 62 instead of 0
UPDATE `vendor` 
SET `whatsapp` = CONCAT('62', SUBSTRING(`whatsapp`, 2)) 
WHERE `whatsapp` LIKE '0%' 
AND LENGTH(`whatsapp`) >= 10;

-- Show updated vendor WhatsApp numbers
SELECT vendor_id, nama_usaha, kontak, whatsapp 
FROM `vendor` 
WHERE `whatsapp` IS NOT NULL 
ORDER BY vendor_id;