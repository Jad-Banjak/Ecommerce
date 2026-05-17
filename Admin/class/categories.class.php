<?php
require_once('DAL.class.php');

class categories extends DAL{

    public function getallcategories(){
        $query="SELECT c.*, GROUP_CONCAT(s.Name ORDER BY s.Name SEPARATOR ', ') AS Subcategories
                FROM Categories c
                LEFT JOIN Subcategories s ON c.CategoryID=s.CategoryID
                GROUP BY c.CategoryID
                ORDER BY c.Name";
        return $this->getdata($query);
    }

    public function getcategorybyid($cat_id){
        $query="SELECT c.*, GROUP_CONCAT(s.Name ORDER BY s.Name SEPARATOR ', ') AS Subcategories
                FROM Categories c
                LEFT JOIN Subcategories s ON c.CategoryID=s.CategoryID
                WHERE c.CategoryID='$cat_id'
                GROUP BY c.CategoryID
                LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function insertcategories($name, $image_name = null){
        $image_value = !empty($image_name) ? "'$image_name'" : "NULL";
        $query="INSERT INTO `Categories`(`Name`, `ImageName`) VALUES ('$name', $image_value)";
        return $this->execute($query);
    }

    public function checkcategories($name){
        $query="SELECT * FROM Categories WHERE Name='$name'";
        return $this->getdata($query);
    }

    public function deletecategories($cat_id){
        $delete_subcategories = "DELETE FROM Subcategories WHERE CategoryID='$cat_id'";
        $this->execute($delete_subcategories);
        $query="DELETE FROM Categories WHERE CategoryID='$cat_id'";
        return $this->execute($query);
    }

    public function updatecategories($cat_id, $name, $image_name = null){
        $image_value = !empty($image_name) ? "'$image_name'" : "NULL";
        $query="UPDATE `Categories` SET `Name`='$name', `ImageName`=$image_value WHERE CategoryID='$cat_id'";
        return $this->execute($query);
    }

    public function checkupdatecategories($cat_id, $name){
        $query="SELECT * FROM Categories WHERE Name='$name' AND CategoryID!='$cat_id'";
        return $this->getdata($query);
    }

    public function getsubcategoriesbycategoryid($cat_id){
        $query = "SELECT * FROM Subcategories WHERE CategoryID='$cat_id' ORDER BY Name";
        return $this->getdata($query);
    }

    public function deletesubcategoriesbycategoryid($cat_id){
        $query = "DELETE FROM Subcategories WHERE CategoryID='$cat_id'";
        return $this->execute($query);
    }

    public function insertsubcategory($cat_id, $name){
        $query = "INSERT INTO Subcategories (CategoryID, Name) VALUES ('$cat_id', '$name')";
        return $this->execute($query);
    }

    public function checksubcategory($cat_id, $name){
        $query = "SELECT * FROM Subcategories WHERE CategoryID='$cat_id' AND Name='$name'";
        return $this->getdata($query);
    }
}
?>

