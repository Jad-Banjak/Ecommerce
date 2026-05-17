<?php
require_once('DAL.class.php');

class users extends DAL{

    public function getallusers(){
        $query="SELECT * FROM users ORDER BY username";
        return $this->getdata($query);
    }

    public function getuserbyusername($username){
        $query="SELECT * FROM users WHERE username='$username' LIMIT 1";
        $result = $this->getdata($query);
        return $result ? $result[0] : null;
    }

    public function insertuser($username, $pass, $user_type){
        $query="INSERT INTO `users`(`username`, `pass`, `user_type`) VALUES ('$username','$pass','$user_type')";
        return $this->execute($query);
    }

    public function checkuser($username){
        $query="SELECT * FROM users WHERE username='$username'";
        return $this->getdata($query);
    }

    public function deleteuser($username){
        $query="DELETE FROM users WHERE username='$username'";
        return $this->execute($query);
    }

    public function updateuser($username, $pass, $user_type){
        if(!empty($pass)) {
            $query="UPDATE `users` SET `pass`='$pass',`user_type`='$user_type' WHERE username='$username'";
        } else {
            $query="UPDATE `users` SET `user_type`='$user_type' WHERE username='$username'";
        }
        return $this->execute($query);
    }

    public function checkupdateuser($username, $exclude_username = null){
        if($exclude_username){
            $query="SELECT * FROM users WHERE username='$username' AND username!='$exclude_username'";
        } else {
            $query="SELECT * FROM users WHERE username='$username'";
        }
        return $this->getdata($query);
    }
}
?>

