-- Digital Hub — Demo data
-- Run AFTER database/schema.sql (or database/database.sql) on a fresh database.
-- Re-running clears catalog/order demo rows and re-inserts them (keeps Users & customers).

USE `Ecommerce`;

SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM `OrderItems`;
DELETE FROM `OrderShippingMethods`;
DELETE FROM `OrderPayment`;
DELETE FROM `Orders`;
DELETE FROM `CouponUsages`;
DELETE FROM `BundleImages`;
DELETE FROM `BundleItems`;
DELETE FROM `Bundles`;
DELETE FROM `Deals`;
DELETE FROM `Image`;
DELETE FROM `Coupons`;
DELETE FROM `Products`;
DELETE FROM `Subcategories`;
DELETE FROM `Categories`;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================================
-- Accounts & site settings
-- =============================================================================

INSERT INTO `users` (`username`, `pass`, `user_type`) VALUES
('admin', '$2y$10$uSkmm0hNuty3heeEKo7cnuh2f4bhTOgSPE7f7elLJyNmv3eghws2y', 'admin')
ON DUPLICATE KEY UPDATE `pass` = VALUES(`pass`), `user_type` = VALUES(`user_type`);

INSERT INTO `ShippingMethods` (`ShippingMethodID`, `Name`, `Cost`) VALUES
(1, 'Motorcycle', 3.00),
(2, 'Truck', 8.00),
(3, 'Express Courier', 12.00)
ON DUPLICATE KEY UPDATE `Name` = VALUES(`Name`), `Cost` = VALUES(`Cost`);

INSERT INTO `Contacts` (`ContactID`, `CallUs`, `Address`, `Instagram`, `Facebook`, `Email`, `Shipping`, `About`) VALUES
(1, '+961 1 234 567', 'Hamra, Beirut, Lebanon', '@digitalhub', 'DigitalHubStore', 'hello@digitalhub.demo', 5.00,
 'Digital Hub is your one-stop shop for the latest electronics in Beirut. We offer smartphones, laptops, audio gear, and accessories with secure checkout and local delivery across Lebanon.')
ON DUPLICATE KEY UPDATE
  `CallUs` = VALUES(`CallUs`), `Address` = VALUES(`Address`), `About` = VALUES(`About`);

INSERT INTO `customers` (`CustomerID`, `FirstName`, `LastName`, `Email`, `Password`, `Phone`, `Address`, `City`, `ZipCode`, `Country`) VALUES
(1, 'Demo', 'Customer', 'demo@customer.com', '$2y$10$4aYykqouVjDParxOtOpkROiIVQuuaFFlqM4PGk6UcOxSc2SvsuHv2', '+961 71 234 567', 'Verdun Street', 'Beirut', '1107', 'Lebanon')
ON DUPLICATE KEY UPDATE `Email` = VALUES(`Email`);

-- =============================================================================
-- Categories & subcategories
-- =============================================================================

INSERT INTO `Categories` (`CategoryID`, `Name`, `ImageName`) VALUES
(1, 'Smartphones', NULL),
(2, 'Laptops', NULL),
(3, 'Tablets', NULL),
(4, 'Audio', NULL),
(5, 'Wearables', NULL);

INSERT INTO `Subcategories` (`SubcategoryID`, `CategoryID`, `Name`) VALUES
(1, 1, 'Flagship'),
(2, 1, 'Budget'),
(3, 2, 'Ultrabooks'),
(4, 2, 'Gaming'),
(5, 3, 'Android Tablets'),
(6, 3, 'iPad Alternatives'),
(7, 4, 'Headphones'),
(8, 4, 'Speakers'),
(9, 5, 'Smartwatches'),
(10, 5, 'Fitness Trackers');

-- =============================================================================
-- Products (ImageName NULL → storefront uses placeholder images until you upload)
-- =============================================================================

INSERT INTO `Products` (`ProductID`, `Name`, `Description`, `CategoryID`, `SubcategoryID`, `Price`, `Color`, `StockQuantity`) VALUES
(1, 'NovaPhone X Pro', '6.7" OLED display, 256GB storage, triple-camera system, 5G ready. Includes 65W fast charger.', 1, 1, 999.00, 'Midnight Black', 25),
(2, 'NovaPhone Lite 5G', 'Affordable 5G smartphone with 128GB storage and all-day battery life.', 1, 2, 449.00, 'Ocean Blue', 40),
(3, 'PixelStream 14', 'Pure Android experience, excellent camera, 8GB RAM, 128GB storage.', 1, 1, 799.00, 'Snow White', 18),
(4, 'AeroBook Pro 16', 'Intel Core i7, 16GB RAM, 1TB SSD, 16" QHD display — ideal for developers.', 2, 3, 1499.00, 'Space Gray', 12),
(5, 'AeroBook Air 13', 'Lightweight ultrabook, 13" display, 512GB SSD, 10-hour battery.', 2, 3, 1099.00, 'Silver', 20),
(6, 'ThunderStrike G15', 'RTX graphics, 32GB RAM, 1TB SSD, 165Hz display for gaming and streaming.', 2, 4, 1899.00, 'Black/Red', 8),
(7, 'TabPad Pro 12', '12.4" tablet with stylus support, 256GB storage, multitasking split screen.', 3, 5, 649.00, 'Graphite', 15),
(8, 'TabMini 8', 'Compact 8" tablet for reading, video calls, and travel.', 3, 6, 279.00, 'Rose Gold', 30),
(9, 'SoundWave ANC Pro', 'Over-ear noise cancelling headphones, 40h battery, multipoint Bluetooth.', 4, 7, 349.00, 'Matte Black', 22),
(10, 'SoundWave Buds 3', 'True wireless earbuds with ANC and wireless charging case.', 4, 7, 129.00, 'Pearl White', 50),
(11, 'BoomBox Go', 'Portable waterproof Bluetooth speaker with 24h playtime.', 4, 8, 89.00, 'Forest Green', 35),
(12, 'PulseWatch Ultra', 'GPS, heart rate, sleep tracking, 7-day battery, iOS & Android.', 5, 9, 399.00, 'Titanium', 16),
(13, 'PulseBand Fit', 'Fitness tracker with SpO2, step counter, and swim-proof design.', 5, 10, 79.00, 'Coral', 45),
(14, 'SmartCam Home 2K', 'Indoor security camera with night vision and mobile alerts.', 5, 10, 59.00, 'White', 28),
(15, 'ChargePad Duo', '15W dual wireless charging pad for phone and earbuds.', 5, 10, 49.00, 'Black', 60),
(16, 'RouteMax WiFi 6', 'Mesh WiFi 6 router, covers up to 2500 sq ft, easy app setup.', 2, 3, 199.00, 'White', 14),
(17, 'KeyFlow Mechanical', 'RGB mechanical keyboard, hot-swappable switches, USB-C.', 2, 4, 119.00, 'Black', 25),
(18, 'GlideMouse Pro', 'Ergonomic wireless mouse, adjustable DPI, silent clicks.', 2, 4, 69.00, 'Gray', 32);

-- Optional product images (filenames only; upload matching files in Admin or use placeholders)
INSERT INTO `Image` (`ImageID`, `Name_product`, `ProductID`) VALUES
(1, 'demo-novaphone-x.jpg', 1),
(2, 'demo-novaphone-lite.jpg', 2),
(3, 'demo-aerobook-pro.jpg', 4),
(4, 'demo-soundwave-anc.jpg', 9),
(5, 'demo-pulsewatch.jpg', 12),
(6, 'demo-thunderstrike.jpg', 6);

-- =============================================================================
-- Deals (active through 2030)
-- =============================================================================

INSERT INTO `Deals` (`DealID`, `ProductID`, `DiscountPercentage`, `StartDate`, `EndDate`, `IsActive`) VALUES
(1, 1, 15.00, '2024-01-01', '2030-12-31', 1),
(2, 6, 20.00, '2024-01-01', '2030-12-31', 1),
(3, 9, 25.00, '2024-01-01', '2030-12-31', 1),
(4, 10, 10.00, '2024-01-01', '2030-12-31', 1),
(5, 12, 12.00, '2024-01-01', '2030-12-31', 1);

-- =============================================================================
-- Bundles
-- =============================================================================

INSERT INTO `Bundles` (`BundleID`, `Name`, `BundlePrice`, `StartDate`, `EndDate`, `IsActive`) VALUES
(1, 'Work From Home Pack', 1249.00, '2024-01-01', '2030-12-31', 1),
(2, 'Mobile Creator Bundle', 899.00, '2024-01-01', '2030-12-31', 1),
(3, 'Fitness Starter Kit', 449.00, '2024-01-01', '2030-12-31', 1);

INSERT INTO `BundleItems` (`BundleItemID`, `BundleID`, `ProductID`, `Quantity`) VALUES
(1, 1, 5, 1),
(2, 1, 17, 1),
(3, 1, 18, 1),
(4, 1, 16, 1),
(5, 2, 3, 1),
(6, 2, 10, 1),
(7, 2, 15, 1),
(8, 3, 12, 1),
(9, 3, 13, 1),
(10, 3, 11, 1);

INSERT INTO `BundleImages` (`BundleImageID`, `BundleID`, `ImageName`) VALUES
(1, 1, 'demo-bundle-wfh.jpg'),
(2, 2, 'demo-bundle-creator.jpg'),
(3, 3, 'demo-bundle-fitness.jpg');

-- =============================================================================
-- Coupons (try WELCOME10, AUDIO25, LAPTOP50 at checkout)
-- =============================================================================

INSERT INTO `Coupons` (`CouponID`, `CouponCode`, `DiscountPercentage`, `ExpiryDate`, `IsActive`, `ProductID`, `UsageLimit`) VALUES
(1, 'WELCOME10', 10.00, '2030-12-31', 1, NULL, 500),
(2, 'AUDIO25', 25.00, '2030-12-31', 1, 9, 100),
(3, 'LAPTOP50', 50.00, '2030-12-31', 1, 4, 25),
(4, 'BUDS15', 15.00, '2030-12-31', 1, 10, 200);

-- =============================================================================
-- Sample orders (demo customer history)
-- =============================================================================

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `Country`, `City`, `ZipCode`, `Address`, `OrderDate`, `Name`, `Email`, `Phone`, `TotalAmount`, `Status`, `DiscountAmount`, `ShippingAmount`, `PaymentMethod`, `ShippingMethodID`, `ShippingCost`) VALUES
(1, 1, 'Lebanon', 'Beirut', '1107', 'Verdun Street', DATE_SUB(NOW(), INTERVAL 5 DAY), 'Demo Customer', 'demo@customer.com', '+961 71 234 567', 401.00, 'Delivered', 0.00, 5.00, 'Direct Check', 1, 3.00),
(2, 1, 'Lebanon', 'Beirut', '1107', 'Verdun Street', DATE_SUB(NOW(), INTERVAL 2 DAY), 'Demo Customer', 'demo@customer.com', '+961 71 234 567', 143.00, 'In progress', 0.00, 5.00, 'Direct Check', 1, 3.00);

INSERT INTO `OrderItems` (`OrderItemID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `SubTotal`, `Name`) VALUES
(1, 1, 10, 2, 129.00, 258.00, 'SoundWave Buds 3'),
(2, 1, 15, 1, 49.00, 49.00, 'ChargePad Duo'),
(3, 1, 11, 1, 89.00, 89.00, 'BoomBox Go'),
(4, 2, 13, 1, 79.00, 79.00, 'PulseBand Fit'),
(5, 2, 14, 1, 59.00, 59.00, 'SmartCam Home 2K');

INSERT INTO `OrderShippingMethods` (`OrderShippingID`, `OrderID`, `ShippingMethodID`, `MethodName`, `Cost`) VALUES
(1, 1, 1, 'Motorcycle', 3.00),
(2, 2, 1, 'Motorcycle', 3.00);

-- Reset AUTO_INCREMENT to continue after demo IDs
ALTER TABLE `Categories` AUTO_INCREMENT = 20;
ALTER TABLE `Subcategories` AUTO_INCREMENT = 20;
ALTER TABLE `Products` AUTO_INCREMENT = 30;
ALTER TABLE `Image` AUTO_INCREMENT = 20;
ALTER TABLE `Deals` AUTO_INCREMENT = 10;
ALTER TABLE `Bundles` AUTO_INCREMENT = 10;
ALTER TABLE `BundleItems` AUTO_INCREMENT = 20;
ALTER TABLE `BundleImages` AUTO_INCREMENT = 10;
ALTER TABLE `Coupons` AUTO_INCREMENT = 10;
ALTER TABLE `Orders` AUTO_INCREMENT = 10;
ALTER TABLE `OrderItems` AUTO_INCREMENT = 20;
ALTER TABLE `OrderShippingMethods` AUTO_INCREMENT = 10;
