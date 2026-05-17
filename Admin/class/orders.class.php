<?php
require_once('DAL.class.php');

class orders extends DAL{
    private function pickFirstValue($row, $keys, $default = 'N/A'){
        foreach ($keys as $key) {
            if (isset($row[$key]) && trim((string)$row[$key]) !== '') {
                return $row[$key];
            }
        }
        return $default;
    }

    public function getallorders(){
        $queries = array(
            "SELECT o.*,
                    COALESCE(NULLIF(TRIM(o.Name), ''), CONCAT(c.FirstName, ' ', c.LastName), c.Email, CONCAT('Customer #', o.CustomerID)) AS client_name
             FROM Orders o
             LEFT JOIN Customers c ON c.CustomerID=o.CustomerID
             ORDER BY o.OrderDate DESC",
            "SELECT o.*,
                    COALESCE(CONCAT(c.FirstName, ' ', c.LastName), c.Email, CONCAT('Customer #', o.CustomerID)) AS client_name
             FROM Orders o
             LEFT JOIN Customers c ON c.CustomerID=o.CustomerID
             ORDER BY o.OrderDate DESC",
            "SELECT o.*, CONCAT('Customer #', o.CustomerID) AS client_name
             FROM Orders o
             ORDER BY o.OrderDate DESC"
        );

        foreach ($queries as $query) {
            try {
                return $this->getdata($query);
            } catch (Exception $e) {
                // Try next compatible schema query.
            }
        }
        return array();
    }

    public function getorderbyid($order_id){
        $query="SELECT * FROM Orders WHERE OrderID='$order_id' LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function getorderdetails($order_id){
        $order_id = (int)$order_id;
        $orderRow = array();
        try {
            $orderData = $this->getdata("SELECT * FROM Orders WHERE OrderID='$order_id' LIMIT 1");
            if (!empty($orderData) && isset($orderData[0])) {
                $orderRow = $orderData[0];
            }
        } catch (Exception $e) {
            // Keep fallback response below.
        }

        if (empty($orderRow)) {
            return array(
                'customer_name' => 'N/A',
                'email' => 'N/A',
                'phone' => 'N/A',
                'address' => 'N/A',
                'city' => 'N/A',
                'zipcode' => 'N/A'
            );
        }

        $customerId = (int)$this->pickFirstValue($orderRow, array('CustomerID', 'customer_id', 'user_id', 'client_id'), 0);
        $customerRow = array();
        if ($customerId > 0) {
            try {
                $customerData = $this->getdata("SELECT * FROM Customers WHERE CustomerID='$customerId' LIMIT 1");
                if (!empty($customerData) && isset($customerData[0])) {
                    $customerRow = $customerData[0];
                }
            } catch (Exception $e) {
                // Customer table might differ or not exist.
            }
        }

        $customerName = $this->pickFirstValue($orderRow, array('Name', 'name'), '');
        if ($customerName === '') {
            $first = $this->pickFirstValue($customerRow, array('FirstName', 'first_name', 'fname'), '');
            $last = $this->pickFirstValue($customerRow, array('LastName', 'last_name', 'lname'), '');
            $fullName = trim($first . ' ' . $last);
            $customerName = $fullName !== '' ? $fullName : $this->pickFirstValue($customerRow, array('Name', 'name', 'Email', 'email'), '');
        }
        if ($customerName === '') {
            $customerName = 'Customer #' . $customerId;
        }

        $shippingDetails = $this->getordershipping($order_id, $orderRow);

        return array(
            'customer_name' => $customerName,
            'email' => $this->pickFirstValue($orderRow, array('Email', 'email'), $this->pickFirstValue($customerRow, array('Email', 'email'))),
            'phone' => $this->pickFirstValue($orderRow, array('Phone', 'phone', 'PhoneNumber', 'phone_number', 'Mobile', 'mobile'), $this->pickFirstValue($customerRow, array('Phone', 'phone', 'PhoneNumber', 'phone_number', 'Mobile', 'mobile'))),
            'address' => $this->pickFirstValue($orderRow, array('Address', 'address', 'AddressLine1', 'address_line_1'), $this->pickFirstValue($customerRow, array('Address', 'address'))),
            'city' => $this->pickFirstValue($orderRow, array('City', 'city'), $this->pickFirstValue($customerRow, array('City', 'city'))),
            'zipcode' => $this->pickFirstValue($orderRow, array('ZipCode', 'zipcode', 'zip_code', 'Zip', 'zip'), $this->pickFirstValue($customerRow, array('ZipCode', 'zipcode', 'zip_code', 'Zip', 'zip'))),
            'shipping_method' => $shippingDetails['method'],
            'shipping_cost' => $shippingDetails['cost']
        );
    }

    private function getordershipping($order_id, $orderRow = array()){
        $order_id = (int)$order_id;
        $method = 'N/A';
        $cost = 0;

        if (!empty($orderRow)) {
            $method = $this->pickFirstValue($orderRow, array('ShippingMethod', 'shipping_method'), $method);
            $cost = (float)$this->pickFirstValue($orderRow, array('ShippingCost', 'shipping_cost', 'Shipping', 'shipping'), $cost);
        }

        $queries = array(
            "SELECT osm.MethodName AS method, osm.Cost AS cost
             FROM OrderShippingMethods osm
             WHERE osm.OrderID='$order_id'
             ORDER BY osm.OrderShippingID DESC
             LIMIT 1",
            "SELECT os.MethodName AS method, os.Cost AS cost
             FROM OrderShipping os
             WHERE os.OrderID='$order_id'
             LIMIT 1",
            "SELECT sm.Name AS method, sm.Cost AS cost
             FROM Orders o
             LEFT JOIN ShippingMethods sm ON sm.ShippingMethodID=o.ShippingMethodID
             WHERE o.OrderID='$order_id'
             LIMIT 1"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows) && isset($rows[0])) {
                    $row = $rows[0];
                    if (isset($row['method']) && trim((string)$row['method']) !== '') {
                        $method = $row['method'];
                    }
                    if (isset($row['cost']) && $row['cost'] !== null && $row['cost'] !== '') {
                        $cost = (float)$row['cost'];
                    }
                    break;
                }
            } catch (Exception $e) {
                // Try next compatible schema query.
            }
        }

        return array('method' => $method, 'cost' => $cost);
    }

    public function getorderitems($order_id){
        $order_id = (int)$order_id;
        $queries = array(
            "SELECT
                oi.OrderItemID,
                oi.OrderID,
                oi.ProductID,
                COALESCE(p.Name, 'N/A') AS ProductName,
                COALESCE(oi.Price, 0) AS Price,
                COALESCE(oi.Quantity, 0) AS Quantity,
                (COALESCE(oi.Price, 0) * COALESCE(oi.Quantity, 0)) AS SubTotal
             FROM OrderItems oi
             LEFT JOIN Products p ON oi.ProductID=p.ProductID
             WHERE oi.OrderID='$order_id'",
            "SELECT
                oi.*,
                COALESCE(p.Name, oi.Name, 'N/A') AS ProductName,
                COALESCE(oi.UnitPrice, oi.Price, 0) AS Price,
                COALESCE(oi.Quantity, 0) AS Quantity,
                COALESCE(oi.SubTotal, (COALESCE(oi.UnitPrice, oi.Price, 0) * COALESCE(oi.Quantity, 0))) AS SubTotal
             FROM OrderItems oi
             LEFT JOIN Products p ON oi.ProductID=p.ProductID
             WHERE oi.OrderID='$order_id'",
            "SELECT
                oi.*,
                COALESCE(p.Name, oi.Name, 'N/A') AS ProductName,
                COALESCE(oi.Price, 0) AS Price,
                COALESCE(oi.Quantity, 0) AS Quantity,
                COALESCE(oi.SubTotal, (COALESCE(oi.Price, 0) * COALESCE(oi.Quantity, 0))) AS SubTotal
             FROM OrderItems oi
             LEFT JOIN Products p ON oi.ProductID=p.ProductID
             WHERE oi.OrderID='$order_id'",
            "SELECT
                oi.*,
                COALESCE(p.Name, oi.name, 'N/A') AS ProductName,
                COALESCE(oi.price, 0) AS Price,
                COALESCE(oi.quantity, 0) AS Quantity,
                COALESCE(oi.sub_total, (COALESCE(oi.price, 0) * COALESCE(oi.quantity, 0))) AS SubTotal
             FROM OrderItems oi
             LEFT JOIN Products p ON p.ProductID=oi.product_id
             WHERE oi.order_id='$order_id'",
            "SELECT
                oi.*,
                COALESCE(p.Name, oi.name, 'N/A') AS ProductName,
                COALESCE(oi.price, 0) AS Price,
                COALESCE(oi.quantity, 0) AS Quantity,
                COALESCE(oi.sub_total, (COALESCE(oi.price, 0) * COALESCE(oi.quantity, 0))) AS SubTotal
             FROM OrderItems oi
             LEFT JOIN Products p ON p.ProductID=oi.products_id
             WHERE oi.order_id='$order_id'",
            "SELECT
                od.*,
                COALESCE(p.Name, od.name, 'N/A') AS ProductName,
                COALESCE(od.price, 0) AS Price,
                COALESCE(od.quantity, 0) AS Quantity,
                COALESCE(od.sub_total, (COALESCE(od.price, 0) * COALESCE(od.quantity, 0))) AS SubTotal
             FROM orders_details od
             LEFT JOIN Products p ON p.ProductID=od.product_id
             WHERE od.order_id='$order_id'",
            "SELECT
                od.*,
                COALESCE(p.Name, od.name, 'N/A') AS ProductName,
                COALESCE(od.price, 0) AS Price,
                COALESCE(od.quantity, 0) AS Quantity,
                COALESCE(od.sub_total, (COALESCE(od.price, 0) * COALESCE(od.quantity, 0))) AS SubTotal
             FROM orders_details od
             LEFT JOIN Products p ON p.ProductID=od.products_id
             WHERE od.order_id='$order_id'",
            "SELECT
                oi.*,
                COALESCE(p.Name, oi.Name, oi.name, 'N/A') AS ProductName,
                COALESCE(oi.UnitPrice, oi.Price, oi.price, 0) AS Price,
                COALESCE(oi.Quantity, oi.quantity, 0) AS Quantity,
                COALESCE(oi.SubTotal, oi.sub_total, (COALESCE(oi.UnitPrice, oi.Price, oi.price, 0) * COALESCE(oi.Quantity, oi.quantity, 0))) AS SubTotal
             FROM orderitems oi
             LEFT JOIN Products p ON p.ProductID=COALESCE(oi.ProductID, oi.product_id, oi.products_id)
             WHERE COALESCE(oi.OrderID, oi.order_id)='$order_id'",
            "SELECT
                oi.*,
                COALESCE(p.Name, oi.Name, oi.name, 'N/A') AS ProductName,
                COALESCE(oi.Price, oi.price, 0) AS Price,
                COALESCE(oi.Quantity, oi.quantity, 0) AS Quantity,
                COALESCE(oi.SubTotal, oi.sub_total, (COALESCE(oi.Price, oi.price, 0) * COALESCE(oi.Quantity, oi.quantity, 0))) AS SubTotal
             FROM orderitems oi
             LEFT JOIN products p ON p.ProductID=COALESCE(oi.ProductID, oi.product_id, oi.products_id)
             WHERE COALESCE(oi.OrderID, oi.order_id)='$order_id'",
            "SELECT
                od.*,
                COALESCE(p.Name, od.Name, od.name, 'N/A') AS ProductName,
                COALESCE(od.Price, od.price, 0) AS Price,
                COALESCE(od.Quantity, od.quantity, 0) AS Quantity,
                COALESCE(od.SubTotal, od.sub_total, (COALESCE(od.Price, od.price, 0) * COALESCE(od.Quantity, od.quantity, 0))) AS SubTotal
             FROM orders_details od
             LEFT JOIN Products p ON p.ProductID=COALESCE(od.ProductID, od.product_id, od.products_id)
             WHERE COALESCE(od.OrderID, od.order_id)='$order_id'",
            "SELECT
                od.*,
                COALESCE(p.Name, od.Name, od.name, 'N/A') AS ProductName,
                COALESCE(od.Price, od.price, 0) AS Price,
                COALESCE(od.Quantity, od.quantity, 0) AS Quantity,
                COALESCE(od.SubTotal, od.sub_total, (COALESCE(od.Price, od.price, 0) * COALESCE(od.Quantity, od.quantity, 0))) AS SubTotal
             FROM order_details od
             LEFT JOIN Products p ON p.ProductID=COALESCE(od.ProductID, od.product_id, od.products_id)
             WHERE COALESCE(od.OrderID, od.order_id)='$order_id'"
        );

        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {
                // Try next compatible schema query.
            }
        }
        return array();
    }

    public function getorderpayment($order_id){
        $query="SELECT op.*, pm.MethodName AS PaymentMethod
                FROM OrderPayment op
                LEFT JOIN PaymentMethods pm ON op.PaymentMethodID=pm.PaymentMethodID
                WHERE op.OrderID='$order_id'";
        return $this->getdata($query);
    }

    public function getshippingmethods(){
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
                // Try next compatible query.
            }
        }

        // Seed defaults once if empty.
        $seed = array(
            "INSERT INTO ShippingMethods (Name, Cost) VALUES ('Motorcycle', '3.00'), ('Truck', '8.00')",
            "INSERT INTO shippingmethods (Name, Cost) VALUES ('Motorcycle', '3.00'), ('Truck', '8.00')"
        );
        foreach ($seed as $sql) {
            try {
                $this->execute($sql);
                break;
            } catch (Exception $e) {
                // Try next.
            }
        }
        foreach ($queries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows)) {
                    return $rows;
                }
            } catch (Exception $e) {}
        }
        return array();
    }

    public function updateordershippingmethod($order_id, $shipping_method_id){
        $order_id = (int)$order_id;
        $shipping_method_id = (int)$shipping_method_id;
        if ($order_id <= 0 || $shipping_method_id <= 0) {
            return false;
        }

        $method = null;
        $methodQueries = array(
            "SELECT ShippingMethodID, Name, Cost FROM ShippingMethods WHERE ShippingMethodID='$shipping_method_id' LIMIT 1",
            "SELECT ShippingMethodID, Name, Cost FROM shippingmethods WHERE ShippingMethodID='$shipping_method_id' LIMIT 1"
        );
        foreach ($methodQueries as $query) {
            try {
                $rows = $this->getdata($query);
                if (!empty($rows) && isset($rows[0])) {
                    $method = $rows[0];
                    break;
                }
            } catch (Exception $e) {}
        }
        if (!$method) {
            return false;
        }

        $name = addslashes((string)$method['Name']);
        $cost = $this->getdefaultshippingcost();
        $queries = array(
            "UPDATE Orders SET ShippingMethodID='$shipping_method_id', ShippingCost='$cost' WHERE OrderID='$order_id'",
            "UPDATE Orders SET ShippingMethod='$name', Shipping='$cost' WHERE OrderID='$order_id'",
            "INSERT INTO OrderShippingMethods (OrderID, ShippingMethodID, MethodName, Cost) VALUES ('$order_id','$shipping_method_id','$name','$cost')"
        );
        foreach ($queries as $query) {
            try {
                $this->execute($query);
                return true;
            } catch (Exception $e) {
                // try next
            }
        }

        try {
            $this->execute("CREATE TABLE IF NOT EXISTS OrderShippingMethods (
                OrderShippingID INT AUTO_INCREMENT PRIMARY KEY,
                OrderID INT NOT NULL,
                ShippingMethodID INT NULL,
                MethodName VARCHAR(100) NULL,
                Cost DECIMAL(10,2) NULL,
                CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            $this->execute("INSERT INTO OrderShippingMethods (OrderID, ShippingMethodID, MethodName, Cost) VALUES ('$order_id','$shipping_method_id','$name','$cost')");
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    private function getdefaultshippingcost(){
        try {
            $rows = $this->getdata("SELECT Shipping FROM Contacts ORDER BY ContactID DESC LIMIT 1");
            if (!empty($rows) && isset($rows[0]['Shipping'])) {
                return (float)$rows[0]['Shipping'];
            }
        } catch (Exception $e) {
            // keep default
        }
        return 0.0;
    }

    public function updateorderstatus($order_id, $status){
        // Try both Status and status column names
        $query="UPDATE Orders SET Status='$status' WHERE OrderID='$order_id'";
        $result = $this->execute($query);
        // If that fails, try lowercase
        if($result === false || $result < 0) {
            $query="UPDATE Orders SET status='$status' WHERE OrderID='$order_id'";
            return $this->execute($query);
        }
        return $result;
    }

    public function deleteorder($order_id){
        try {
            // Delete order payment first (if table exists)
            try {
                $delete_payment = "DELETE FROM OrderPayment WHERE OrderID='$order_id'";
                $this->execute($delete_payment);
            } catch(Exception $e) {
                // Table might not exist, continue
            }
            
            // Delete order items
            $delete_items = "DELETE FROM OrderItems WHERE OrderID='$order_id'";
            $this->execute($delete_items);
            
            // Delete order
            $query="DELETE FROM Orders WHERE OrderID='$order_id'";
            return $this->execute($query);
        } catch(Exception $e) {
            throw $e;
        }
    }

    public function getdashboardstats(){
        $stats = array(
            'total_orders' => 0,
            'total_products' => 0,
            'revenue_today' => 0,
            'revenue_week' => 0,
            'revenue_month' => 0,
            'revenue_all' => 0
        );

        $orders_count = $this->getdata("SELECT COUNT(*) AS total_orders FROM Orders");
        if (!empty($orders_count) && isset($orders_count[0]['total_orders'])) {
            $stats['total_orders'] = (int)$orders_count[0]['total_orders'];
        }

        $products_count = $this->getdata("SELECT COUNT(*) AS total_products FROM Products");
        if (!empty($products_count) && isset($products_count[0]['total_products'])) {
            $stats['total_products'] = (int)$products_count[0]['total_products'];
        }

        $today_revenue = $this->getdata("SELECT COALESCE(SUM(TotalAmount), 0) AS revenue_today FROM Orders WHERE DATE(OrderDate)=CURDATE()");
        if (!empty($today_revenue) && isset($today_revenue[0]['revenue_today'])) {
            $stats['revenue_today'] = (float)$today_revenue[0]['revenue_today'];
        }

        $week_revenue = $this->getdata("SELECT COALESCE(SUM(TotalAmount), 0) AS revenue_week FROM Orders WHERE YEARWEEK(OrderDate, 1)=YEARWEEK(CURDATE(), 1)");
        if (!empty($week_revenue) && isset($week_revenue[0]['revenue_week'])) {
            $stats['revenue_week'] = (float)$week_revenue[0]['revenue_week'];
        }

        $month_revenue = $this->getdata("SELECT COALESCE(SUM(TotalAmount), 0) AS revenue_month FROM Orders WHERE YEAR(OrderDate)=YEAR(CURDATE()) AND MONTH(OrderDate)=MONTH(CURDATE())");
        if (!empty($month_revenue) && isset($month_revenue[0]['revenue_month'])) {
            $stats['revenue_month'] = (float)$month_revenue[0]['revenue_month'];
        }

        $all_revenue = $this->getdata("SELECT COALESCE(SUM(TotalAmount), 0) AS revenue_all FROM Orders");
        if (!empty($all_revenue) && isset($all_revenue[0]['revenue_all'])) {
            $stats['revenue_all'] = (float)$all_revenue[0]['revenue_all'];
        }

        return $stats;
    }

    public function getsaleschartdata($days = 7){
        $days = (int)$days;
        if ($days <= 0) {
            $days = 7;
        }

        $query = "SELECT DATE(OrderDate) AS sale_date, COALESCE(SUM(TotalAmount), 0) AS total_sales
                  FROM Orders
                  WHERE DATE(OrderDate) >= DATE_SUB(CURDATE(), INTERVAL ".($days - 1)." DAY)
                  GROUP BY DATE(OrderDate)
                  ORDER BY DATE(OrderDate) ASC";
        $rows = $this->getdata($query);

        $sales_map = array();
        foreach ($rows as $row) {
            $sales_map[$row['sale_date']] = (float)$row['total_sales'];
        }

        $labels = array();
        $values = array();
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('M d', strtotime($date));
            $values[] = isset($sales_map[$date]) ? $sales_map[$date] : 0;
        }

        return array(
            'labels' => $labels,
            'values' => $values
        );
    }

    public function getrecentorders($limit = 5){
        $limit = (int)$limit;
        if ($limit <= 0) {
            $limit = 5;
        }

        $queries = array(
            "SELECT o.*,
                    COALESCE(o.OrderDate, o.dateorder) AS OrderDate,
                    COALESCE(o.TotalAmount, o.total) AS TotalAmount,
                    COALESCE(o.Status, o.status) AS Status,
                    COALESCE(
                        NULLIF(TRIM(CASE
                            WHEN o.Name REGEXP '^(Customer|Client)[[:space:]]*#?[[:space:]]*[0-9]+$' THEN ''
                            ELSE o.Name
                        END), ''),
                        NULLIF(TRIM(CONCAT(COALESCE(c.FirstName, ''), ' ', COALESCE(c.LastName, ''))), ''),
                        NULLIF(TRIM(c.Email), ''),
                        CONCAT('Order #', o.OrderID)
                    ) AS client_name
             FROM Orders o
             LEFT JOIN Customers c ON c.CustomerID=o.CustomerID
             ORDER BY COALESCE(o.OrderDate, o.dateorder) DESC
             LIMIT $limit",
            "SELECT o.*,
                    COALESCE(o.OrderDate, o.dateorder) AS OrderDate,
                    COALESCE(o.TotalAmount, o.total) AS TotalAmount,
                    COALESCE(o.Status, o.status) AS Status,
                    COALESCE(
                        NULLIF(TRIM(CASE
                            WHEN o.Name REGEXP '^(Customer|Client)[[:space:]]*#?[[:space:]]*[0-9]+$' THEN ''
                            ELSE o.Name
                        END), ''),
                        NULLIF(TRIM(CONCAT(COALESCE(c.FirstName, ''), ' ', COALESCE(c.LastName, ''))), ''),
                        NULLIF(TRIM(c.Email), ''),
                        CONCAT('Order #', o.OrderID)
                    ) AS client_name
             FROM Orders o
             LEFT JOIN Customers c ON c.CustomerID=o.user_id
             ORDER BY COALESCE(o.OrderDate, o.dateorder) DESC
             LIMIT $limit",
            "SELECT o.*,
                    COALESCE(o.OrderDate, o.dateorder) AS OrderDate,
                    COALESCE(o.TotalAmount, o.total) AS TotalAmount,
                    COALESCE(o.Status, o.status) AS Status,
                    COALESCE(
                        NULLIF(TRIM(CASE
                            WHEN o.Name REGEXP '^(Customer|Client)[[:space:]]*#?[[:space:]]*[0-9]+$' THEN ''
                            ELSE o.Name
                        END), ''),
                        NULLIF(TRIM(o.Email), ''),
                        CONCAT('Order #', o.OrderID)
                    ) AS client_name
             FROM Orders o
             ORDER BY COALESCE(o.OrderDate, o.dateorder) DESC
             LIMIT $limit"
        );

        foreach ($queries as $query) {
            try {
                return $this->getdata($query);
            } catch (Exception $e) {
                // Try next compatible schema query.
            }
        }
        return array();
    }
}
?>

