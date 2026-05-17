<?php
require_once('DAL.class.php');

class deals extends DAL{

    public function getalldeals(){
        $query="SELECT d.*, p.Name AS ProductName,
                (SELECT i.Name_product
                 FROM Image i
                 WHERE i.ProductID = p.ProductID
                 ORDER BY i.ImageID ASC
                 LIMIT 1) AS ProductImage
                FROM Deals d
                LEFT JOIN Products p ON d.ProductID=p.ProductID
                ORDER BY d.DealID DESC";
        return $this->getdata($query);
    }

    public function getdealbyid($deal_id){
        $query="SELECT * FROM Deals WHERE DealID='$deal_id' LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function getallproducts(){
        $query="SELECT * FROM Products ORDER BY Name";
        return $this->getdata($query);
    }

    public function insertdeal($product_id, $discount_percentage, $start_date, $end_date, $is_active){
        $query="INSERT INTO `Deals`(`ProductID`, `DiscountPercentage`, `StartDate`, `EndDate`, `IsActive`) 
                VALUES ('$product_id','$discount_percentage','$start_date','$end_date','$is_active')";
        return $this->execute($query);
    }

    public function updatedeal($deal_id, $product_id, $discount_percentage, $start_date, $end_date, $is_active){
        $query="UPDATE `Deals` SET `ProductID`='$product_id',`DiscountPercentage`='$discount_percentage',
                `StartDate`='$start_date',`EndDate`='$end_date',`IsActive`='$is_active' 
                WHERE DealID='$deal_id'";
        return $this->execute($query);
    }

    public function deletedeal($deal_id){
        // First delete associated images
        $product = $this->getdealbyid($deal_id);
        if($product && isset($product['ProductID'])){
            $delete_images_sql = "DELETE FROM Image WHERE ProductID='".$product['ProductID']."'";
            $this->execute($delete_images_sql);
        }
        
        $query="DELETE FROM Deals WHERE DealID='$deal_id'";
        return $this->execute($query);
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

