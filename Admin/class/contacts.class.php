<?php
require_once('DAL.class.php');

class contacts extends DAL{

    public function getallcontacts(){
        $query = "SELECT * FROM Contacts ORDER BY ContactID DESC";
        return $this->getdata($query);
    }

    public function getcontactbyid($contact_id){
        $query = "SELECT * FROM Contacts WHERE ContactID='$contact_id' LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function insertcontact($logo, $call_us, $address, $instagram, $facebook, $email, $shipping, $about_image, $about){
        $logo_value = !empty($logo) ? "'$logo'" : "NULL";
        $about_image_value = !empty($about_image) ? "'$about_image'" : "NULL";
        $shipping = is_numeric($shipping) ? number_format((float)$shipping, 2, '.', '') : '0.00';
        $query = "INSERT INTO `Contacts`(`Logo`, `CallUs`, `Address`, `Instagram`, `Facebook`, `Email`, `Shipping`, `AboutImage`, `About`)
                  VALUES ($logo_value, '$call_us', '$address', '$instagram', '$facebook', '$email', '$shipping', $about_image_value, '$about')";
        return $this->execute($query);
    }

    public function updatecontact($contact_id, $logo, $call_us, $address, $instagram, $facebook, $email, $shipping, $about_image, $about){
        $logo_value = !empty($logo) ? "'$logo'" : "NULL";
        $about_image_value = !empty($about_image) ? "'$about_image'" : "NULL";
        $shipping = is_numeric($shipping) ? number_format((float)$shipping, 2, '.', '') : '0.00';
        $query = "UPDATE `Contacts`
                  SET `Logo`=$logo_value, `CallUs`='$call_us', `Address`='$address', `Instagram`='$instagram',
                      `Facebook`='$facebook', `Email`='$email', `Shipping`='$shipping', `AboutImage`=$about_image_value, `About`='$about'
                  WHERE ContactID='$contact_id'";
        return $this->execute($query);
    }

    public function deletecontact($contact_id){
        $query = "DELETE FROM Contacts WHERE ContactID='$contact_id'";
        return $this->execute($query);
    }
}
?>
