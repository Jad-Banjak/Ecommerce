-- Digital Hub E-Commerce — MySQL schema
-- Import via phpMyAdmin or: mysql -u root -p < database/database.sql

CREATE DATABASE IF NOT EXISTS `Ecommerce` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `Ecommerce`;

-- Admin users
CREATE TABLE IF NOT EXISTS `Users` (
  `username` VARCHAR(50) NOT NULL,
  `pass` VARCHAR(255) NOT NULL,
  `user_type` VARCHAR(20) NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Store customers
CREATE TABLE IF NOT EXISTS `customers` (
  `CustomerID` INT NOT NULL AUTO_INCREMENT,
  `FirstName` VARCHAR(100) NOT NULL,
  `LastName` VARCHAR(100) NOT NULL,
  `Email` VARCHAR(150) NOT NULL,
  `Password` VARCHAR(255) NOT NULL,
  `Phone` VARCHAR(30) DEFAULT NULL,
  `Address` VARCHAR(255) DEFAULT NULL,
  `City` VARCHAR(100) DEFAULT NULL,
  `ZipCode` VARCHAR(20) DEFAULT NULL,
  `Country` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`CustomerID`),
  UNIQUE KEY `uniq_customer_email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Categories` (
  `CategoryID` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(100) NOT NULL,
  `ImageName` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`CategoryID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Subcategories` (
  `SubcategoryID` INT NOT NULL AUTO_INCREMENT,
  `CategoryID` INT NOT NULL,
  `Name` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`SubcategoryID`),
  KEY `idx_subcategories_category` (`CategoryID`),
  CONSTRAINT `fk_subcategories_category` FOREIGN KEY (`CategoryID`) REFERENCES `Categories` (`CategoryID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Products` (
  `ProductID` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(200) NOT NULL,
  `Description` TEXT,
  `CategoryID` INT NOT NULL,
  `SubcategoryID` INT DEFAULT NULL,
  `Price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `Color` VARCHAR(50) DEFAULT NULL,
  `StockQuantity` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`ProductID`),
  KEY `idx_products_category` (`CategoryID`),
  KEY `idx_products_subcategory` (`SubcategoryID`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`CategoryID`) REFERENCES `Categories` (`CategoryID`),
  CONSTRAINT `fk_products_subcategory` FOREIGN KEY (`SubcategoryID`) REFERENCES `Subcategories` (`SubcategoryID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Image` (
  `ImageID` INT NOT NULL AUTO_INCREMENT,
  `Name_product` VARCHAR(255) NOT NULL,
  `ProductID` INT NOT NULL,
  PRIMARY KEY (`ImageID`),
  KEY `idx_image_product` (`ProductID`),
  CONSTRAINT `fk_image_product` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Deals` (
  `DealID` INT NOT NULL AUTO_INCREMENT,
  `ProductID` INT NOT NULL,
  `DiscountPercentage` DECIMAL(5,2) NOT NULL,
  `StartDate` DATE NOT NULL,
  `EndDate` DATE NOT NULL,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`DealID`),
  KEY `idx_deals_product` (`ProductID`),
  CONSTRAINT `fk_deals_product` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Bundles` (
  `BundleID` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(200) NOT NULL,
  `BundlePrice` DECIMAL(10,2) NOT NULL,
  `StartDate` DATE NOT NULL,
  `EndDate` DATE NOT NULL,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`BundleID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `BundleItems` (
  `BundleItemID` INT NOT NULL AUTO_INCREMENT,
  `BundleID` INT NOT NULL,
  `ProductID` INT NOT NULL,
  `Quantity` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`BundleItemID`),
  KEY `idx_bundleitems_bundle` (`BundleID`),
  KEY `idx_bundleitems_product` (`ProductID`),
  CONSTRAINT `fk_bundleitems_bundle` FOREIGN KEY (`BundleID`) REFERENCES `Bundles` (`BundleID`) ON DELETE CASCADE,
  CONSTRAINT `fk_bundleitems_product` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `BundleImages` (
  `BundleImageID` INT NOT NULL AUTO_INCREMENT,
  `BundleID` INT NOT NULL,
  `ImageName` VARCHAR(255) NOT NULL,
  `CreatedAt` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`BundleImageID`),
  UNIQUE KEY `uniq_bundle_image` (`BundleID`),
  CONSTRAINT `fk_bundleimages_bundle` FOREIGN KEY (`BundleID`) REFERENCES `Bundles` (`BundleID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Coupons` (
  `CouponID` INT NOT NULL AUTO_INCREMENT,
  `CouponCode` VARCHAR(50) NOT NULL,
  `DiscountPercentage` DECIMAL(5,2) NOT NULL,
  `ExpiryDate` DATE NOT NULL,
  `IsActive` TINYINT(1) NOT NULL DEFAULT 1,
  `ProductID` INT DEFAULT NULL,
  `UsageLimit` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`CouponID`),
  UNIQUE KEY `uniq_coupon_code` (`CouponCode`),
  KEY `idx_coupons_product` (`ProductID`),
  CONSTRAINT `fk_coupons_product` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `CouponUsages` (
  `UsageID` INT NOT NULL AUTO_INCREMENT,
  `CouponID` INT NOT NULL,
  `CustomerID` INT NOT NULL,
  `UsedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`UsageID`),
  KEY `idx_coupon_usages_coupon` (`CouponID`),
  KEY `idx_coupon_usages_customer` (`CustomerID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Contacts` (
  `ContactID` INT NOT NULL AUTO_INCREMENT,
  `Logo` VARCHAR(255) DEFAULT NULL,
  `CallUs` VARCHAR(50) DEFAULT NULL,
  `Address` VARCHAR(255) DEFAULT NULL,
  `Instagram` VARCHAR(150) DEFAULT NULL,
  `Facebook` VARCHAR(150) DEFAULT NULL,
  `Email` VARCHAR(150) DEFAULT NULL,
  `Shipping` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `AboutImage` VARCHAR(255) DEFAULT NULL,
  `About` TEXT,
  PRIMARY KEY (`ContactID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `ShippingMethods` (
  `ShippingMethodID` INT NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(100) NOT NULL,
  `Cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`ShippingMethodID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `Orders` (
  `OrderID` INT NOT NULL AUTO_INCREMENT,
  `CustomerID` INT NOT NULL,
  `Country` VARCHAR(100) DEFAULT NULL,
  `City` VARCHAR(100) DEFAULT NULL,
  `ZipCode` VARCHAR(20) DEFAULT NULL,
  `Address` VARCHAR(255) DEFAULT NULL,
  `OrderDate` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Name` VARCHAR(200) DEFAULT NULL,
  `Email` VARCHAR(150) DEFAULT NULL,
  `Phone` VARCHAR(30) DEFAULT NULL,
  `TotalAmount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `Status` VARCHAR(50) NOT NULL DEFAULT 'In progress',
  `DiscountAmount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `ShippingAmount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `PaymentMethod` VARCHAR(50) DEFAULT 'Direct Check',
  `ShippingMethodID` INT DEFAULT NULL,
  `ShippingCost` DECIMAL(10,2) DEFAULT NULL,
  PRIMARY KEY (`OrderID`),
  KEY `idx_orders_customer` (`CustomerID`),
  CONSTRAINT `fk_orders_customer` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `OrderItems` (
  `OrderItemID` INT NOT NULL AUTO_INCREMENT,
  `OrderID` INT NOT NULL,
  `ProductID` INT NOT NULL,
  `Quantity` INT NOT NULL,
  `Price` DECIMAL(10,2) NOT NULL,
  `SubTotal` DECIMAL(10,2) DEFAULT NULL,
  `Name` VARCHAR(200) DEFAULT NULL,
  PRIMARY KEY (`OrderItemID`),
  KEY `idx_orderitems_order` (`OrderID`),
  KEY `idx_orderitems_product` (`ProductID`),
  CONSTRAINT `fk_orderitems_order` FOREIGN KEY (`OrderID`) REFERENCES `Orders` (`OrderID`) ON DELETE CASCADE,
  CONSTRAINT `fk_orderitems_product` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `OrderShippingMethods` (
  `OrderShippingID` INT NOT NULL AUTO_INCREMENT,
  `OrderID` INT NOT NULL,
  `ShippingMethodID` INT DEFAULT NULL,
  `MethodName` VARCHAR(100) DEFAULT NULL,
  `Cost` DECIMAL(10,2) DEFAULT NULL,
  `CreatedAt` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`OrderShippingID`),
  KEY `idx_order_shipping_order` (`OrderID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `OrderPayment` (
  `PaymentID` INT NOT NULL AUTO_INCREMENT,
  `OrderID` INT NOT NULL,
  `PaymentMethod` VARCHAR(50) DEFAULT NULL,
  `Amount` DECIMAL(10,2) DEFAULT NULL,
  PRIMARY KEY (`PaymentID`),
  KEY `idx_orderpayment_order` (`OrderID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
