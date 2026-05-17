<?php
require_once('DAL.class.php');

class bundleitems extends DAL{

    public function getallbundleitems(){
        $query="SELECT bi.*, b.Name AS BundleName, p.Name AS ProductName
                FROM BundleItems bi
                LEFT JOIN Bundles b ON bi.BundleID=b.BundleID
                LEFT JOIN Products p ON bi.ProductID=p.ProductID
                ORDER BY bi.BundleItemID DESC";
        return $this->getdata($query);
    }

    public function getbundleitemsbybundle($bundle_id){
        $query="SELECT bi.*, p.Name AS ProductName
                FROM BundleItems bi
                LEFT JOIN Products p ON bi.ProductID=p.ProductID
                WHERE bi.BundleID='$bundle_id'
                ORDER BY bi.BundleItemID";
        return $this->getdata($query);
    }

    public function getbundleitembyid($item_id){
        $query="SELECT * FROM BundleItems WHERE BundleItemID='$item_id' LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function getallbundles(){
        $query="SELECT * FROM Bundles ORDER BY Name";
        return $this->getdata($query);
    }

    public function getallproducts(){
        $query="SELECT * FROM Products ORDER BY Name";
        return $this->getdata($query);
    }

    public function insertbundleitem($bundle_id, $product_id, $quantity){
        $query="INSERT INTO `BundleItems`(`BundleID`, `ProductID`, `Quantity`) 
                VALUES ('$bundle_id','$product_id','$quantity')";
        return $this->execute($query);
    }

    public function updatebundleitem($item_id, $bundle_id, $product_id, $quantity){
        $query="UPDATE `BundleItems` SET `BundleID`='$bundle_id',`ProductID`='$product_id',`Quantity`='$quantity' 
                WHERE BundleItemID='$item_id'";
        return $this->execute($query);
    }

    public function deletebundleitem($item_id){
        $query="DELETE FROM BundleItems WHERE BundleItemID='$item_id'";
        return $this->execute($query);
    }

    public function checkbundleitem($bundle_id, $product_id, $exclude_id = null){
        if($exclude_id){
            $query="SELECT * FROM BundleItems WHERE BundleID='$bundle_id' AND ProductID='$product_id' AND BundleItemID!='$exclude_id'";
        } else {
            $query="SELECT * FROM BundleItems WHERE BundleID='$bundle_id' AND ProductID='$product_id'";
        }
        return $this->getdata($query);
    }
}
?>

