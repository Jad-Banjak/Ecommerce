<?php
require_once(__DIR__ . '/../../Admin/class/DAL.class.php');

class clientData extends DAL {
    private function ensureBundleImagesTable() {
        $sql = "CREATE TABLE IF NOT EXISTS BundleImages (
                BundleImageID INT AUTO_INCREMENT PRIMARY KEY,
                BundleID INT NOT NULL,
                ImageName VARCHAR(255) NOT NULL,
                CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_bundle_image (BundleID)
            )";
        $this->execute($sql);
    }

    private function firstAvailable($row, $keys, $default = '') {
        foreach ($keys as $key) {
            if (isset($row[$key]) && trim((string)$row[$key]) !== '') {
                return $row[$key];
            }
        }
        return $default;
    }

    public function getCategories() {
        $sql = "SELECT CategoryID, Name, ImageName FROM Categories ORDER BY Name";
        return $this->getdata($sql);
    }

    public function getProducts($category_id = null) {
        $where = "";
        if ($category_id !== null && $category_id !== '') {
            $category_id = (int)$category_id;
            $where = " WHERE p.CategoryID='$category_id'";
        }

        $sql = "SELECT p.ProductID, p.Name, p.Description, p.Price, p.StockQuantity,
                c.Name AS CategoryName,
                (SELECT i.Name_product FROM Image i WHERE i.ProductID=p.ProductID ORDER BY i.ImageID ASC LIMIT 1) AS ImageName
                FROM Products p
                LEFT JOIN Categories c ON p.CategoryID=c.CategoryID
                $where
                ORDER BY p.ProductID DESC";
        return $this->getdata($sql);
    }

    public function getSubcategories($category_id = null) {
        $where = "";
        if ($category_id !== null && $category_id !== '') {
            $category_id = (int)$category_id;
            $where = " WHERE s.CategoryID='$category_id'";
        }

        $sql = "SELECT s.SubcategoryID, s.CategoryID, s.Name, c.Name AS CategoryName
                FROM Subcategories s
                LEFT JOIN Categories c ON s.CategoryID=c.CategoryID
                $where
                ORDER BY c.Name, s.Name";
        return $this->getdata($sql);
    }

    public function getProductsFiltered($filters = array()) {
        $where = array();

        if (isset($filters['category_id']) && $filters['category_id'] !== '') {
            $category_id = (int)$filters['category_id'];
            $where[] = "p.CategoryID='$category_id'";
        }

        if (isset($filters['subcategory_id']) && $filters['subcategory_id'] !== '') {
            $subcategory_id = (int)$filters['subcategory_id'];
            $where[] = "p.SubcategoryID='$subcategory_id'";
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '' && is_numeric($filters['min_price'])) {
            $min_price = (float)$filters['min_price'];
            $where[] = "p.Price >= '$min_price'";
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '' && is_numeric($filters['max_price'])) {
            $max_price = (float)$filters['max_price'];
            $where[] = "p.Price <= '$max_price'";
        }

        if (isset($filters['stock']) && $filters['stock'] === 'in') {
            $where[] = "p.StockQuantity > 0";
        } elseif (isset($filters['stock']) && $filters['stock'] === 'out') {
            $where[] = "p.StockQuantity <= 0";
        }

        $where_sql = "";
        if (!empty($where)) {
            $where_sql = " WHERE " . implode(' AND ', $where);
        }

        $sql = "SELECT p.ProductID, p.Name, p.Description, p.Price, p.StockQuantity,
                p.CategoryID, p.SubcategoryID,
                c.Name AS CategoryName,
                s.Name AS SubcategoryName,
                (SELECT i.Name_product FROM Image i WHERE i.ProductID=p.ProductID ORDER BY i.ImageID ASC LIMIT 1) AS ImageName
                FROM Products p
                LEFT JOIN Categories c ON p.CategoryID=c.CategoryID
                LEFT JOIN Subcategories s ON p.SubcategoryID=s.SubcategoryID
                $where_sql
                ORDER BY p.ProductID DESC";
        return $this->getdata($sql);
    }

    public function getActiveDeals() {
        $sql = "SELECT d.DealID, d.DiscountPercentage, d.StartDate, d.EndDate,
                p.ProductID, p.Name AS ProductName, p.Price, p.StockQuantity, c.Name AS CategoryName,
                (p.Price - (p.Price * d.DiscountPercentage / 100)) AS DiscountedPrice,
                (SELECT i.Name_product FROM Image i WHERE i.ProductID=p.ProductID ORDER BY i.ImageID ASC LIMIT 1) AS ImageName
                FROM Deals d
                INNER JOIN Products p ON d.ProductID=p.ProductID
                LEFT JOIN Categories c ON p.CategoryID=c.CategoryID
                WHERE d.IsActive='1' AND CURDATE() BETWEEN d.StartDate AND d.EndDate
                ORDER BY d.DealID DESC";
        return $this->getdata($sql);
    }

    public function getActiveBundles() {
        $this->ensureBundleImagesTable();
        $sql = "SELECT b.BundleID, b.Name, b.BundlePrice, b.StartDate, b.EndDate, b.IsActive,
                (SELECT COUNT(*) FROM BundleItems bi WHERE bi.BundleID=b.BundleID) AS ProductCount,
                COALESCE(
                    (SELECT bi2.ImageName FROM BundleImages bi2 WHERE bi2.BundleID=b.BundleID LIMIT 1),
                    (SELECT i.Name_product
                     FROM BundleItems bi
                     LEFT JOIN Image i ON bi.ProductID=i.ProductID
                     WHERE bi.BundleID=b.BundleID AND i.Name_product IS NOT NULL
                     ORDER BY bi.BundleItemID ASC LIMIT 1)
                ) AS BundleImage
                FROM Bundles b
                WHERE b.IsActive='1' AND CURDATE() BETWEEN b.StartDate AND b.EndDate
                ORDER BY b.BundleID DESC";
        return $this->getdata($sql);
    }

    public function getBundleById($bundle_id) {
        $bundle_id = (int)$bundle_id;
        $sql = "SELECT BundleID, Name, BundlePrice, StartDate, EndDate, IsActive
                FROM Bundles
                WHERE BundleID='$bundle_id'
                LIMIT 1";
        $rows = $this->getdata($sql);
        return (!empty($rows) && isset($rows[0])) ? $rows[0] : null;
    }

    public function getBundleDetailsById($bundle_id) {
        $this->ensureBundleImagesTable();
        $bundle_id = (int)$bundle_id;
        $sql = "SELECT b.BundleID, b.Name, b.BundlePrice, b.StartDate, b.EndDate, b.IsActive,
                (SELECT COUNT(*) FROM BundleItems bi WHERE bi.BundleID=b.BundleID) AS ProductCount,
                COALESCE(
                    (SELECT bi2.ImageName FROM BundleImages bi2 WHERE bi2.BundleID=b.BundleID LIMIT 1),
                    (SELECT i.Name_product
                     FROM BundleItems bi
                     LEFT JOIN Image i ON bi.ProductID=i.ProductID
                     WHERE bi.BundleID=b.BundleID AND i.Name_product IS NOT NULL
                     ORDER BY bi.BundleItemID ASC LIMIT 1)
                ) AS BundleImage
                FROM Bundles b
                WHERE b.BundleID='$bundle_id'
                LIMIT 1";
        $rows = $this->getdata($sql);
        return (!empty($rows) && isset($rows[0])) ? $rows[0] : null;
    }

    public function getBundleItems($bundle_id) {
        $bundle_id = (int)$bundle_id;
        $sql = "SELECT bi.ProductID, bi.Quantity, p.Name AS ProductName
                FROM BundleItems bi
                LEFT JOIN Products p ON bi.ProductID=p.ProductID
                WHERE bi.BundleID='$bundle_id'
                ORDER BY bi.BundleItemID ASC";
        return $this->getdata($sql);
    }

    public function getLatestContact() {
        $sql = "SELECT * FROM Contacts ORDER BY ContactID DESC LIMIT 1";
        $result = $this->getdata($sql);
        return $result ? $result[0] : null;
    }

    public function selectProductById($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM Products WHERE ProductID='$id' LIMIT 1";
        $result = $this->getdata($sql);
        return $result ? $result[0] : null;
    }

    public function getProductDetailsById($id) {
        $id = (int)$id;
        $sql = "SELECT p.ProductID, p.Name, p.Description, p.Price, p.StockQuantity,
                p.CategoryID, p.SubcategoryID,
                c.Name AS CategoryName,
                s.Name AS SubcategoryName
                FROM Products p
                LEFT JOIN Categories c ON p.CategoryID=c.CategoryID
                LEFT JOIN Subcategories s ON p.SubcategoryID=s.SubcategoryID
                WHERE p.ProductID='$id'
                LIMIT 1";
        $rows = $this->getdata($sql);
        return (!empty($rows) && isset($rows[0])) ? $rows[0] : null;
    }

    public function getProductImagesById($id) {
        $id = (int)$id;
        $queries = array(
            "SELECT ImageID, Name_product AS ImageName FROM Image WHERE ProductID='$id' ORDER BY ImageID ASC",
            "SELECT ImageID, NameProduct AS ImageName FROM Image WHERE ProductID='$id' ORDER BY ImageID ASC",
            "SELECT ImageID, Name AS ImageName FROM Image WHERE ProductID='$id' ORDER BY ImageID ASC"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return array();
    }

    public function getEffectiveProductPrice($productId, $basePrice) {
        $productId = (int)$productId;
        $basePrice = round((float)$basePrice, 2);

        $queries = array(
            "SELECT DiscountPercentage
             FROM Deals
             WHERE ProductID='$productId' AND IsActive='1' AND CURDATE() BETWEEN StartDate AND EndDate
             ORDER BY DealID DESC
             LIMIT 1",
            "SELECT DiscountPercentage
             FROM deals
             WHERE ProductID='$productId' AND IsActive='1' AND CURDATE() BETWEEN StartDate AND EndDate
             ORDER BY DealID DESC
             LIMIT 1"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows) && isset($rows[0]['DiscountPercentage'])) {
                    $discount = (float)$rows[0]['DiscountPercentage'];
                    if ($discount > 0) {
                        $discounted = $basePrice - ($basePrice * $discount / 100);
                        return round(max(0, $discounted), 2);
                    }
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }

        return $basePrice;
    }

    public function getCustomerByEmail($email) {
        $email = addslashes(trim($email));
        $sql = "SELECT * FROM customers WHERE Email='$email' LIMIT 1";
        $result = $this->getdata($sql);
        return $result ? $result[0] : null;
    }

    public function registerCustomer($firstName, $lastName, $email, $passwordHash) {
        $firstName = addslashes(trim($firstName));
        $lastName = addslashes(trim($lastName));
        $email = addslashes(trim($email));
        $passwordHash = addslashes($passwordHash);

        $sql = "INSERT INTO customers (FirstName, LastName, Email, Password) 
                VALUES ('$firstName', '$lastName', '$email', '$passwordHash')";
        return $this->execute($sql);
    }

    public function updateCustomerPassword($customerId, $newPasswordHash) {
        $customerId = (int)$customerId;
        $newPasswordHash = addslashes($newPasswordHash);
        $sql = "UPDATE customers SET Password='$newPasswordHash' WHERE CustomerID='$customerId'";
        return $this->execute($sql);
    }

    public function selectidclient($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM customers WHERE CustomerID='$id' LIMIT 1";
        $rows = $this->getdata($sql);
        if (!$rows || !isset($rows[0])) {
            return array();
        }

        $row = $rows[0];
        return array(array(
            'user_id' => $row['CustomerID'] ?? $id,
            'user_first_name' => $row['FirstName'] ?? ($row['first_name'] ?? ''),
            'user_last_name' => $row['LastName'] ?? ($row['last_name'] ?? ''),
            'user_email' => $row['Email'] ?? ($row['email'] ?? ''),
            'user_telephone' => $row['Phone'] ?? ($row['phone'] ?? ''),
            'user_address' => $row['Address'] ?? ($row['address'] ?? ''),
            'user_city' => $row['City'] ?? ($row['city'] ?? 'Beirut'),
            'user_zip' => $row['ZipCode'] ?? ($row['zipcode'] ?? ($row['Zip'] ?? ''))
        ));
    }

    public function selectallconf() {
        try {
            $sql = "SELECT Shipping AS shipping FROM Contacts ORDER BY ContactID DESC LIMIT 1";
            $rows = $this->getdata($sql);
            if (!empty($rows)) {
                return $rows;
            }
        } catch (Exception $e) {
            // Keep checkout working even if contacts table is unavailable.
        }
        return array(array('shipping' => 0));
    }

    public function getShippingMethods() {
        $queries = array(
            "SELECT ShippingMethodID, Name, Cost FROM ShippingMethods ORDER BY ShippingMethodID ASC",
            "SELECT ShippingMethodID, Name, Cost FROM shippingmethods ORDER BY ShippingMethodID ASC"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        // Auto-seed default methods if table exists but is empty.
        $seedQueries = array(
            "INSERT INTO ShippingMethods (Name, Cost) VALUES ('Motorcycle', '3.00'), ('Truck', '8.00')",
            "INSERT INTO shippingmethods (Name, Cost) VALUES ('Motorcycle', '3.00'), ('Truck', '8.00')"
        );
        foreach ($seedQueries as $seed) {
            try {
                $this->execute($seed);
                break;
            } catch (Exception $e) {
                // Try next seed query.
            }
        }
        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return array();
    }

    public function getShippingMethodById($shippingMethodId) {
        $shippingMethodId = (int)$shippingMethodId;
        if ($shippingMethodId <= 0) {
            return null;
        }

        $queries = array(
            "SELECT ShippingMethodID, Name, Cost FROM ShippingMethods WHERE ShippingMethodID='$shippingMethodId' LIMIT 1",
            "SELECT ShippingMethodID, Name, Cost FROM shippingmethods WHERE ShippingMethodID='$shippingMethodId' LIMIT 1"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows) && isset($rows[0])) {
                    return $rows[0];
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return null;
    }

    public function insertorder($id, $country, $city, $zip, $address, $name, $email, $phone, $total, $dis, $shipping, $payment = 'Direct Check') {
        $id = (int)$id;
        $country = addslashes(trim((string)$country));
        $city = addslashes(trim((string)$city));
        $zip = addslashes(trim((string)$zip));
        $address = addslashes(trim((string)$address));
        $name = addslashes(trim((string)$name));
        $email = addslashes(trim((string)$email));
        $phone = addslashes(trim((string)$phone));
        $payment = addslashes(trim((string)$payment));
        $total = round((float)$total, 2);
        $dis = round((float)$dis, 2);
        $shipping = round((float)$shipping, 2);

        $queries = array(
            "INSERT INTO `Orders`(`CustomerID`, `Country`, `City`, `ZipCode`, `Address`, `OrderDate`, `Name`, `Email`, `Phone`, `TotalAmount`, `Status`, `DiscountAmount`, `ShippingAmount`, `PaymentMethod`) VALUES ('$id','$country','$city','$zip','$address',CURRENT_TIMESTAMP(),'$name','$email','$phone','$total','In progress','$dis','$shipping','$payment')",
            "INSERT INTO `Orders`(`CustomerID`, `Country`, `City`, `ZipCode`, `Address`, `OrderDate`, `Name`, `Email`, `Phone`, `TotalAmount`, `Status`, `Discount`, `Shipping`) VALUES ('$id','$country','$city','$zip','$address',CURRENT_TIMESTAMP(),'$name','$email','$phone','$total','In progress','$dis','$shipping')",
            "INSERT INTO `Orders`(`CustomerID`, `OrderDate`, `TotalAmount`, `Status`) VALUES ('$id',CURRENT_TIMESTAMP(),'$total','In progress')"
        );

        foreach ($queries as $query) {
            try {
                $result = $this->execute($query);
                if ($result && (int)$result > 0) {
                    $resolvedOrderId = $this->resolveLatestOrderId($id, $total);
                    return $resolvedOrderId > 0 ? $resolvedOrderId : (int)$result;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return false;
    }

    public function resolveLatestOrderId($customerId, $total = null) {
        $customerId = (int)$customerId;
        $total = $total !== null ? round((float)$total, 2) : null;

        $queries = array(
            "SELECT OrderID AS order_id
             FROM Orders
             WHERE CustomerID='$customerId'
             ORDER BY OrderDate DESC, OrderID DESC
             LIMIT 1",
            "SELECT OrderID AS order_id
             FROM Orders
             WHERE CustomerID='$customerId' AND ABS(TotalAmount - '$total') < 0.01
             ORDER BY OrderDate DESC, OrderID DESC
             LIMIT 1",
            "SELECT order_id
             FROM orders
             WHERE user_id='$customerId'
             ORDER BY dateorder DESC, order_id DESC
             LIMIT 1"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows) && isset($rows[0]['order_id'])) {
                    return (int)$rows[0]['order_id'];
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return 0;
    }

    public function assignOrderShippingMethod($orderId, $shippingMethodId, $shippingMethodName, $shippingCost) {
        $orderId = (int)$orderId;
        $shippingMethodId = (int)$shippingMethodId;
        $shippingMethodName = addslashes(trim((string)$shippingMethodName));
        $shippingCost = round((float)$shippingCost, 2);

        if ($orderId <= 0) {
            return false;
        }

        $queries = array(
            "UPDATE Orders SET ShippingMethodID='$shippingMethodId', ShippingCost='$shippingCost' WHERE OrderID='$orderId'",
            "UPDATE Orders SET ShippingMethod='$shippingMethodName', Shipping='$shippingCost' WHERE OrderID='$orderId'",
            "INSERT INTO OrderShippingMethods (OrderID, ShippingMethodID, MethodName, Cost) VALUES ('$orderId','$shippingMethodId','$shippingMethodName','$shippingCost')",
            "INSERT INTO OrderShipping (OrderID, ShippingMethodID, MethodName, Cost) VALUES ('$orderId','$shippingMethodId','$shippingMethodName','$shippingCost')"
        );

        foreach ($queries as $query) {
            try {
                $this->execute($query);
                return true;
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }

        // Last fallback: create a mapping table then save shipping method.
        try {
            $this->execute("CREATE TABLE IF NOT EXISTS OrderShippingMethods (
                OrderShippingID INT AUTO_INCREMENT PRIMARY KEY,
                OrderID INT NOT NULL,
                ShippingMethodID INT NULL,
                MethodName VARCHAR(100) NULL,
                Cost DECIMAL(10,2) NULL,
                CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            $this->execute("INSERT INTO OrderShippingMethods (OrderID, ShippingMethodID, MethodName, Cost) VALUES ('$orderId','$shippingMethodId','$shippingMethodName','$shippingCost')");
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function updatequantity($id, $quantity) {
        $id = (int)$id;
        $quantity = (int)$quantity;
        $sql = "UPDATE `Products` SET `StockQuantity`=GREATEST(`StockQuantity` - $quantity, 0) WHERE `ProductID`='$id'";
        return $this->execute($sql);
    }

    public function insertorderdetails($product_id, $price, $sub_total, $quantity, $name, $order_id) {
        $product_id = (int)$product_id;
        $order_id = (int)$order_id;
        $quantity = (int)$quantity;
        $price = round((float)$price, 2);
        $sub_total = round((float)$sub_total, 2);
        $name = addslashes(trim((string)$name));

        $queries = array(
            "INSERT INTO `OrderItems`(`OrderID`, `ProductID`, `Quantity`, `Price`) VALUES ('$order_id','$product_id','$quantity','$price')",
            "INSERT INTO `OrderItems`(`OrderID`, `ProductID`, `Quantity`, `UnitPrice`, `SubTotal`, `Name`) VALUES ('$order_id','$product_id','$quantity','$price','$sub_total','$name')",
            "INSERT INTO `OrderItems`(`OrderID`, `ProductID`, `Quantity`, `Price`, `SubTotal`, `Name`) VALUES ('$order_id','$product_id','$quantity','$price','$sub_total','$name')",
            "INSERT INTO `OrderItems`(`OrderID`, `ProductID`, `Quantity`, `Price`, `SubTotal`) VALUES ('$order_id','$product_id','$quantity','$price','$sub_total')",
            "INSERT INTO `OrderItems`(`ProductID`, `Price`, `SubTotal`, `Name`, `OrderID`, `Quantity`) VALUES ('$product_id','$price','$sub_total','$name','$order_id','$quantity')",
            "INSERT INTO `OrderItems`(`order_id`, `product_id`, `quantity`, `price`, `sub_total`, `name`) VALUES ('$order_id','$product_id','$quantity','$price','$sub_total','$name')",
            "INSERT INTO `orders_details`(`order_id`, `product_id`, `quantity`, `price`, `sub_total`, `name`) VALUES ('$order_id','$product_id','$quantity','$price','$sub_total','$name')",
            "INSERT INTO `orders_details`(`order_id`, `products_id`, `quantity`, `price`, `sub_total`, `name`) VALUES ('$order_id','$product_id','$quantity','$price','$sub_total','$name')"
        );

        foreach ($queries as $query) {
            try {
                $result = $this->execute($query);
                if ($result >= 0) {
                    return $result;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return false;
    }

    public function decrementCouponLimit($couponId) {
        $couponId = (int)$couponId;
        $queries = array(
            "UPDATE `Coupons` SET `UsageLimit` = GREATEST(`UsageLimit` - 1, 0) WHERE `CouponID`='$couponId'",
            "UPDATE `couponcode` SET `limits` = GREATEST(`limits` - 1, 0) WHERE `code_id`='$couponId'"
        );

        foreach ($queries as $query) {
            try {
                return $this->execute($query);
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return false;
    }

    public function insertCouponUsage($couponId, $clientId) {
        $couponId = (int)$couponId;
        $clientId = (int)$clientId;
        $queries = array(
            "INSERT INTO `CouponUsages`(`CouponID`, `CustomerID`, `UsedAt`) VALUES ('$couponId','$clientId',NOW())",
            "INSERT INTO `coupon_usages`(`coupon_id`, `client_id`, `used_at`) VALUES ('$couponId','$clientId',NOW())"
        );

        foreach ($queries as $query) {
            try {
                return $this->execute($query);
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return false;
    }

    public function validateCouponForCart($couponCode, $cart = array()) {
        $couponCode = addslashes(trim((string)$couponCode));
        if ($couponCode === '') {
            return array('valid' => false, 'message' => 'Please enter a coupon code.');
        }

        $coupon = null;
        $queries = array(
            "SELECT CouponID, CouponCode, DiscountPercentage, ExpiryDate, IsActive, ProductID, UsageLimit
             FROM Coupons
             WHERE CouponCode='$couponCode'
             LIMIT 1",
            "SELECT code_id AS CouponID, code AS CouponCode, discount AS DiscountPercentage,
                    expiry AS ExpiryDate, is_active AS IsActive, product_id AS ProductID, limits AS UsageLimit
             FROM couponcode
             WHERE code='$couponCode'
             LIMIT 1"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows) && isset($rows[0])) {
                    $coupon = $rows[0];
                    break;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }

        if (!$coupon) {
            return array('valid' => false, 'message' => 'Coupon code not found.');
        }

        $isActive = isset($coupon['IsActive']) ? (int)$coupon['IsActive'] : 1;
        if ($isActive !== 1) {
            return array('valid' => false, 'message' => 'This coupon is inactive.');
        }

        if (!empty($coupon['ExpiryDate'])) {
            $today = date('Y-m-d');
            $expiry = date('Y-m-d', strtotime((string)$coupon['ExpiryDate']));
            if ($expiry < $today) {
                return array('valid' => false, 'message' => 'This coupon has expired.');
            }
        }

        if (isset($coupon['UsageLimit']) && $coupon['UsageLimit'] !== null && (int)$coupon['UsageLimit'] <= 0) {
            return array('valid' => false, 'message' => 'Coupon usage limit reached.');
        }

        $discount = isset($coupon['DiscountPercentage']) ? (float)$coupon['DiscountPercentage'] : 0.0;
        if ($discount <= 0) {
            return array('valid' => false, 'message' => 'Invalid coupon discount.');
        }

        if (isset($coupon['ProductID']) && $coupon['ProductID'] !== null && $coupon['ProductID'] !== '') {
            $requiredProductId = (int)$coupon['ProductID'];
            $found = false;
            foreach ($cart as $item) {
                $cartProductId = isset($item['id']) ? (int)$item['id'] : 0;
                if ($cartProductId === $requiredProductId) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                return array('valid' => false, 'message' => 'This coupon is not valid for items in your cart.');
            }
        }

        return array(
            'valid' => true,
            'message' => 'Coupon applied successfully.',
            'coupon' => array(
                'CouponID' => (int)$coupon['CouponID'],
                'CouponCode' => (string)$coupon['CouponCode'],
                'DiscountPercentage' => $discount
            )
        );
    }

    public function getCustomerById($customerId) {
        $customerId = (int)$customerId;
        $sql = "SELECT * FROM customers WHERE CustomerID='$customerId' LIMIT 1";
        $rows = $this->getdata($sql);
        return (!empty($rows) && isset($rows[0])) ? $rows[0] : null;
    }

    public function updateCustomerProfile($customerId, $firstName, $lastName, $email, $phone = '', $address = '') {
        $customerId = (int)$customerId;
        $firstName = addslashes(trim((string)$firstName));
        $lastName = addslashes(trim((string)$lastName));
        $email = addslashes(trim((string)$email));
        $phone = addslashes(trim((string)$phone));
        $address = addslashes(trim((string)$address));
        $city = '';
        $zipCode = '';
        if (func_num_args() >= 7) {
            $city = addslashes(trim((string)func_get_arg(6)));
        }
        if (func_num_args() >= 8) {
            $zipCode = addslashes(trim((string)func_get_arg(7)));
        }

        $queries = array(
            "UPDATE customers SET FirstName='$firstName', LastName='$lastName', Email='$email', Phone='$phone', Address='$address', City='$city', ZipCode='$zipCode' WHERE CustomerID='$customerId'",
            "UPDATE customers SET FirstName='$firstName', LastName='$lastName', Email='$email', phone='$phone', address='$address', city='$city', zipcode='$zipCode' WHERE CustomerID='$customerId'",
            "UPDATE customers SET FirstName='$firstName', LastName='$lastName', Email='$email', Phone='$phone', Address='$address' WHERE CustomerID='$customerId'",
            "UPDATE customers SET FirstName='$firstName', LastName='$lastName', Email='$email', phone='$phone', address='$address' WHERE CustomerID='$customerId'",
            "UPDATE customers SET FirstName='$firstName', LastName='$lastName', Email='$email' WHERE CustomerID='$customerId'"
        );

        foreach ($queries as $query) {
            try {
                $result = $this->execute($query);
                if ($result >= 0) {
                    return true;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return false;
    }

    public function getCustomerOrders($customerId) {
        $customerId = (int)$customerId;
        $queries = array(
            "SELECT * FROM Orders WHERE CustomerID='$customerId' ORDER BY OrderDate DESC",
            "SELECT * FROM orders WHERE CustomerID='$customerId' ORDER BY OrderDate DESC",
            "SELECT * FROM Orders WHERE user_id='$customerId' ORDER BY dateorder DESC",
            "SELECT * FROM orders WHERE user_id='$customerId' ORDER BY dateorder DESC"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return array();
    }

    public function getCustomerOrderItems($orderId) {
        $orderId = (int)$orderId;
        $queries = array(
            "SELECT
                COALESCE(p.Name, 'Product') AS ProductName,
                COALESCE(oi.Quantity, 0) AS Quantity,
                COALESCE(oi.Price, 0) AS Price,
                (COALESCE(oi.Price, 0) * COALESCE(oi.Quantity, 0)) AS SubTotal
             FROM OrderItems oi
             LEFT JOIN Products p ON p.ProductID=oi.ProductID
             WHERE oi.OrderID='$orderId'",
            "SELECT
                COALESCE(p.Name, oi.Name, 'Product') AS ProductName,
                COALESCE(oi.Quantity, 0) AS Quantity,
                COALESCE(oi.UnitPrice, oi.Price, 0) AS Price,
                COALESCE(oi.SubTotal, (COALESCE(oi.UnitPrice, oi.Price, 0) * COALESCE(oi.Quantity, 0))) AS SubTotal
             FROM OrderItems oi
             LEFT JOIN Products p ON p.ProductID=oi.ProductID
             WHERE oi.OrderID='$orderId'",
            "SELECT
                COALESCE(p.Name, od.name, 'Product') AS ProductName,
                COALESCE(od.quantity, 0) AS Quantity,
                COALESCE(od.price, 0) AS Price,
                COALESCE(od.sub_total, (COALESCE(od.price, 0) * COALESCE(od.quantity, 0))) AS SubTotal
             FROM orders_details od
             LEFT JOIN Products p ON p.ProductID=od.product_id
             WHERE od.order_id='$orderId'",
            "SELECT
                COALESCE(p.Name, od.name, 'Product') AS ProductName,
                COALESCE(od.quantity, 0) AS Quantity,
                COALESCE(od.price, 0) AS Price,
                COALESCE(od.sub_total, (COALESCE(od.price, 0) * COALESCE(od.quantity, 0))) AS SubTotal
             FROM orders_details od
             LEFT JOIN Products p ON p.ProductID=od.products_id
             WHERE od.order_id='$orderId'"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {
                // Try next compatible schema.
            }
        }
        return array();
    }

    public function normalizeOrderRow($order) {
        return array(
            'id' => $this->firstAvailable($order, array('OrderID', 'order_id'), 'N/A'),
            'date' => $this->firstAvailable($order, array('OrderDate', 'dateorder', 'CreatedAt', 'created_at'), 'N/A'),
            'status' => $this->firstAvailable($order, array('Status', 'status'), 'N/A'),
            'total' => (float)$this->firstAvailable($order, array('TotalAmount', 'total', 'Total'), 0)
        );
    }
}
?>
