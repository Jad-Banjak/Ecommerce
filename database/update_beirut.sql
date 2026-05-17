-- Replace Sour/Tyre (or similar) with Beirut in contact & demo data
USE `Ecommerce`;

UPDATE `contacts`
SET `Address` = 'Beirut, Lebanon'
WHERE `Address` LIKE '%Sour%'
   OR `Address` LIKE '%Tyre%'
   OR `Address` LIKE '%sour%'
   OR `Address` LIKE '%tyre%';

UPDATE `contacts`
SET `About` = REPLACE(REPLACE(`About`, 'Sour', 'Beirut'), 'Tyre', 'Beirut')
WHERE `About` LIKE '%Sour%' OR `About` LIKE '%Tyre%';
