<?php
require_once('DAL.class.php');

class coupons extends DAL{

    public function getallcoupons(){
        $query="SELECT c.*, p.Name AS ProductName
                FROM Coupons c
                LEFT JOIN Products p ON c.ProductID=p.ProductID
                ORDER BY c.CouponID DESC";
        return $this->getdata($query);
    }

    public function getcouponbyid($coupon_id){
        $query="SELECT * FROM Coupons WHERE CouponID='$coupon_id' LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function getallproducts(){
        $query="SELECT * FROM Products ORDER BY Name";
        return $this->getdata($query);
    }

    public function insertcoupon($coupon_code, $discount_percentage, $expiry_date, $is_active, $product_id, $usage_limit){
        $product_value = (!empty($product_id) && is_numeric($product_id)) ? "'$product_id'" : "NULL";
        $usage_limit = is_numeric($usage_limit) ? (int)$usage_limit : 0;
        $query="INSERT INTO `Coupons`(`CouponCode`, `DiscountPercentage`, `ExpiryDate`, `IsActive`, `ProductID`, `UsageLimit`) 
                VALUES ('$coupon_code','$discount_percentage','$expiry_date','$is_active',$product_value,'$usage_limit')";
        return $this->execute($query);
    }

    public function updatecoupon($coupon_id, $coupon_code, $discount_percentage, $expiry_date, $is_active, $product_id, $usage_limit){
        $product_value = (!empty($product_id) && is_numeric($product_id)) ? "'$product_id'" : "NULL";
        $usage_limit = is_numeric($usage_limit) ? (int)$usage_limit : 0;
        $query="UPDATE `Coupons` SET `CouponCode`='$coupon_code',`DiscountPercentage`='$discount_percentage',
                `ExpiryDate`='$expiry_date',`IsActive`='$is_active',`ProductID`=$product_value,`UsageLimit`='$usage_limit' 
                WHERE CouponID='$coupon_id'";
        return $this->execute($query);
    }

    public function deletecoupon($coupon_id){
        $query="DELETE FROM Coupons WHERE CouponID='$coupon_id'";
        return $this->execute($query);
    }

    public function checkcoupon($coupon_code, $exclude_id = null){
        if($exclude_id){
            $query="SELECT * FROM Coupons WHERE CouponCode='$coupon_code' AND CouponID!='$exclude_id'";
        } else {
            $query="SELECT * FROM Coupons WHERE CouponCode='$coupon_code'";
        }
        return $this->getdata($query);
    }
}
?>

