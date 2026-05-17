<?php
require_once('DAL.class.php');

class products extends DAL{

    public function getallcategories(){
        $sql="SELECT * FROM Categories ORDER BY Name";
        return $this->getdata($sql);
    }

    public function getsubcategoriesbycategory($category_id){
        $sql="SELECT * FROM Subcategories WHERE CategoryID='$category_id' ORDER BY Name";
        return $this->getdata($sql);
    }

    public function getallproducts(){
        $sql="SELECT p.ProductID, p.Name, p.Description, p.CategoryID, p.SubcategoryID, p.Price, p.Color, p.StockQuantity,
              c.Name AS CategoryName,
              s.Name AS SubcategoryName,
              (SELECT GROUP_CONCAT(img.Name_product ORDER BY img.ImageID SEPARATOR '|||')
               FROM Image img
               WHERE img.ProductID = p.ProductID) AS ImageNames
              FROM Products p
              INNER JOIN Categories c ON p.CategoryID=c.CategoryID
              LEFT JOIN Subcategories s ON p.SubcategoryID=s.SubcategoryID
              ORDER BY p.ProductID DESC";
        return $this->getdata($sql);
    }

    public function getproducts($id){
        $sql="SELECT p.*, c.Name AS CategoryName, s.Name AS SubcategoryName
              FROM Products p
              LEFT JOIN Categories c ON p.CategoryID=c.CategoryID
              LEFT JOIN Subcategories s ON p.SubcategoryID=s.SubcategoryID
              WHERE p.ProductID='$id'
              LIMIT 1";
        $result = $this->getdata($sql);
        return $result ? $result[0] : null;
    }

    public function getproduct($name){
        $name = addslashes($name);
        $sql="SELECT * FROM Products WHERE LOWER(TRIM(Name)) = LOWER(TRIM('$name'))";
        return $this->getdata($sql);
    }

    public function getproductss($name, $id){
        $sql="SELECT * FROM Products WHERE Name='$name' AND ProductID!='$id'";
        return $this->getdata($sql);
    }

    public function insertproducts($name, $description, $category_id, $subcategory_id, $price, $color, $stock_quantity){
        $sql="INSERT INTO `Products`(`Name`, `Description`, `CategoryID`, `SubcategoryID`, `Price`, `Color`, `StockQuantity`) 
              VALUES ('$name','$description','$category_id','$subcategory_id','$price','$color','$stock_quantity')";
        return $this->execute($sql);
    }

    public function updateproducts($id, $name, $description, $category_id, $subcategory_id, $price, $color, $stock_quantity){
        $sql="UPDATE Products SET Name='$name', Description='$description', CategoryID='$category_id', SubcategoryID='$subcategory_id',
              Price='$price', Color='$color', StockQuantity='$stock_quantity' 
              WHERE ProductID='$id'";
        return $this->execute($sql);
    }

    public function deleteproducts($id){
        try {
            $id = (int)$id;

            // Block deletion if product is used in bundles.
            $bundleChecks = array(
                "SELECT COUNT(*) AS cnt FROM BundleItems WHERE ProductID='$id'",
                "SELECT COUNT(*) AS cnt FROM bundleitems WHERE ProductID='$id'"
            );
            foreach ($bundleChecks as $query) {
                try {
                    $rows = $this->getdata($query);
                    if (!empty($rows) && isset($rows[0]['cnt']) && (int)$rows[0]['cnt'] > 0) {
                        throw new Exception('This product is used in a bundle and cannot be deleted.');
                    }
                } catch (Exception $e) {
                    // Re-throw only our intended blocking message.
                    if (strpos($e->getMessage(), 'used in a bundle') !== false) {
                        throw $e;
                    }
                    // Otherwise table/query variant failed, continue checking.
                }
            }

            // Block deletion if product has any deal.
            $dealChecks = array(
                "SELECT COUNT(*) AS cnt FROM Deals WHERE ProductID='$id'",
                "SELECT COUNT(*) AS cnt FROM deals WHERE ProductID='$id'"
            );
            foreach ($dealChecks as $query) {
                try {
                    $rows = $this->getdata($query);
                    if (!empty($rows) && isset($rows[0]['cnt']) && (int)$rows[0]['cnt'] > 0) {
                        throw new Exception('This product has an offer/deal and cannot be deleted.');
                    }
                } catch (Exception $e) {
                    if (strpos($e->getMessage(), 'offer/deal') !== false) {
                        throw $e;
                    }
                }
            }

            // Cleanup dependent records that should not block deletion.
            $cleanup_queries = array(
                // Remove product from order-item tables (FK dependency).
                "DELETE FROM OrderItems WHERE ProductID='$id'",
                "DELETE FROM orderitems WHERE ProductID='$id'",
                "DELETE FROM orders_details WHERE product_id='$id'",
                "DELETE FROM orders_details WHERE products_id='$id'",

                // Keep coupons but detach product linkage.
                "UPDATE Coupons SET ProductID=NULL WHERE ProductID='$id'",
                "UPDATE coupons SET ProductID=NULL WHERE ProductID='$id'",

                // Remove product images.
                "DELETE FROM Image WHERE ProductID='$id'",
                "DELETE FROM image WHERE ProductID='$id'"
            );

            foreach ($cleanup_queries as $query) {
                try {
                    $this->execute($query);
                } catch (Exception $e) {
                    // Ignore missing-table/column variants and continue cleanup.
                }
            }

            // Finally delete product row.
            $sql = "DELETE FROM Products WHERE ProductID='$id'";
            $result = $this->execute($sql);

            return $result;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function getimages($id){
        $sql="SELECT * FROM Image WHERE ProductID='$id'";
        return $this->getdata($sql);
    }

    public function insertimage($image_name, $product_id){
        $sql="INSERT INTO Image (Name_product, ProductID) VALUES ('$image_name','$product_id')";
        return $this->execute($sql);
    }

    public function deleteimage($id){
        $sql="DELETE FROM Image WHERE ImageID='$id'";
        return $this->execute($sql);
    }

    public function checkproduct($name){
        $sql="SELECT * FROM Products WHERE Name='$name'";
        return $this->getdata($sql);
    }

    public function getlowstockproducts($threshold = 5, $limit = 10){
        $threshold = (int)$threshold;
        $limit = (int)$limit;
        if ($threshold < 0) {
            $threshold = 0;
        }
        if ($limit <= 0) {
            $limit = 10;
        }

        $sql = "SELECT p.ProductID, p.Name, p.StockQuantity, c.Name AS CategoryName
                FROM Products p
                LEFT JOIN Categories c ON p.CategoryID = c.CategoryID
                WHERE p.StockQuantity <= '$threshold'
                ORDER BY p.StockQuantity ASC, p.Name ASC
                LIMIT $limit";
        return $this->getdata($sql);
    }
}
?>

