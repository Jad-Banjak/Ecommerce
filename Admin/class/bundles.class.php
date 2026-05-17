<?php
require_once('DAL.class.php');

class bundles extends DAL{

    private function ensureBundleImagesTable(){
        $sql = "CREATE TABLE IF NOT EXISTS BundleImages (
                BundleImageID INT AUTO_INCREMENT PRIMARY KEY,
                BundleID INT NOT NULL,
                ImageName VARCHAR(255) NOT NULL,
                CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_bundle_image (BundleID)
            )";
        $this->execute($sql);
    }

    public function getallbundles(){
        $this->ensureBundleImagesTable();
        $query="SELECT b.*, bi.ImageName AS BundleImage
                FROM Bundles b
                LEFT JOIN BundleImages bi ON b.BundleID=bi.BundleID
                ORDER BY b.BundleID DESC";
        return $this->getdata($query);
    }

    public function getbundlebyid($bundle_id){
        $this->ensureBundleImagesTable();
        $query="SELECT b.*, bi.ImageName AS BundleImage
                FROM Bundles b
                LEFT JOIN BundleImages bi ON b.BundleID=bi.BundleID
                WHERE b.BundleID='$bundle_id'
                LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function getallproducts(){
        $query="SELECT * FROM Products ORDER BY Name";
        return $this->getdata($query);
    }

    public function getallproductswithcategories(){
        $query="SELECT p.*, c.Name AS CategoryName 
                FROM Products p
                LEFT JOIN Categories c ON p.CategoryID=c.CategoryID
                ORDER BY c.Name, p.Name";
        return $this->getdata($query);
    }

    public function insertbundleitem($bundle_id, $product_id, $quantity = 1){
        $query="INSERT INTO `BundleItems`(`BundleID`, `ProductID`, `Quantity`) 
                VALUES ('$bundle_id','$product_id','$quantity')";
        return $this->execute($query);
    }

    public function deletebundleitems($bundle_id){
        $query="DELETE FROM BundleItems WHERE BundleID='$bundle_id'";
        return $this->execute($query);
    }

    public function insertbundle($name, $bundle_price, $start_date, $end_date, $is_active){
        $query="INSERT INTO `Bundles`(`Name`, `BundlePrice`, `StartDate`, `EndDate`, `IsActive`) 
                VALUES ('$name','$bundle_price','$start_date','$end_date','$is_active')";
        return $this->execute($query);
    }

    public function updatebundle($bundle_id, $name, $bundle_price, $start_date, $end_date, $is_active){
        $query="UPDATE `Bundles` SET `Name`='$name',`BundlePrice`='$bundle_price',
                `StartDate`='$start_date',`EndDate`='$end_date',`IsActive`='$is_active' 
                WHERE BundleID='$bundle_id'";
        return $this->execute($query);
    }

    public function deletebundle($bundle_id){
        $this->ensureBundleImagesTable();
        // First delete bundle items
        $delete_items_sql = "DELETE FROM BundleItems WHERE BundleID='$bundle_id'";
        $this->execute($delete_items_sql);
        $this->execute("DELETE FROM BundleImages WHERE BundleID='$bundle_id'");
        
        // Then delete bundle
        $query="DELETE FROM Bundles WHERE BundleID='$bundle_id'";
        return $this->execute($query);
    }

    public function upsertbundleimage($bundle_id, $image_name){
        $this->ensureBundleImagesTable();
        $bundle_id = (int)$bundle_id;
        $image_name = addslashes($image_name);
        $query = "INSERT INTO BundleImages (BundleID, ImageName)
                  VALUES ('$bundle_id', '$image_name')
                  ON DUPLICATE KEY UPDATE ImageName=VALUES(ImageName)";
        return $this->execute($query);
    }

    public function getbundleimage($bundle_id){
        $this->ensureBundleImagesTable();
        $bundle_id = (int)$bundle_id;
        $query = "SELECT ImageName FROM BundleImages WHERE BundleID='$bundle_id' LIMIT 1";
        $rows = $this->getdata($query);
        return (!empty($rows) && isset($rows[0]['ImageName'])) ? $rows[0]['ImageName'] : '';
    }

    public function checkbundle($name, $exclude_id = null){
        if($exclude_id){
            $query="SELECT * FROM Bundles WHERE Name='$name' AND BundleID!='$exclude_id'";
        } else {
            $query="SELECT * FROM Bundles WHERE Name='$name'";
        }
        return $this->getdata($query);
    }

    public function getimages($product_id){
        $query="SELECT * FROM Image WHERE ProductID='$product_id'";
        return $this->getdata($query);
    }

    public function insertimage($image_name, $product_id){
        $query="INSERT INTO Image (Name_product, ProductID) VALUES ('$image_name','$product_id')";
        return $this->execute($query);
    }

    public function deleteimage($id){
        $query="DELETE FROM Image WHERE ImageID='$id'";
        return $this->execute($query);
    }
}
?>

