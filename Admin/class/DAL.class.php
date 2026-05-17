<?php
class DAL{
    public $servername = '127.0.0.1';
    public $username = 'root';
    public $password = '';
    public $dbname = 'Ecommerce';
    public $port = 3306;

    public function __construct()
    {
        $configDir = dirname(__DIR__, 2) . '/config';
        $configPaths = array(
            $configDir . '/config.php',
            $configDir . '/db.config.php',
        );

        foreach ($configPaths as $configPath) {
            if (!is_readable($configPath)) {
                continue;
            }
            $config = require $configPath;
            if (!is_array($config)) {
                continue;
            }
            $this->servername = isset($config['servername']) ? $config['servername'] : $this->servername;
            $this->username = isset($config['username']) ? $config['username'] : $this->username;
            $this->password = isset($config['password']) ? $config['password'] : $this->password;
            $this->dbname = isset($config['dbname']) ? $config['dbname'] : $this->dbname;
            $this->port = isset($config['port']) ? (int)$config['port'] : $this->port;
            break;
        }
    }

    /**
     * @return mysqli
     * @throws Exception
     */
    private function connect()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $conn = @new mysqli(
            $this->servername,
            $this->username,
            $this->password,
            $this->dbname,
            $this->port
        );

        if ($conn->connect_errno) {
            throw new Exception($this->connectionHelpMessage($conn->connect_error, $conn->connect_errno));
        }

        if (!$conn->set_charset('utf8mb4')) {
            throw new Exception('Could not set database charset: ' . $conn->error);
        }

        return $conn;
    }

    private function connectionHelpMessage($error, $errno = 0)
    {
        $hints = array(
            'Start **MySQL** in the XAMPP Control Panel (it must show green / Running).',
            'Confirm the database **Ecommerce** exists — import `database/database.sql` in phpMyAdmin.',
            'Use host **127.0.0.1** instead of `localhost` in `config/config.php` (fixes many Windows/XAMPP errors).',
            'Check MySQL port (default **3306**) in XAMPP → MySQL → Config → my.ini.',
        );

        $message = 'Database connection failed';
        if ($error) {
            $message .= ' (' . $error . ')';
        }
        if ($errno) {
            $message .= ' [errno ' . $errno . ']';
        }
        $message .= ". Troubleshooting:\n- " . implode("\n- ", $hints);

        return $message;
    }

    public static function isConnectionException(Exception $e)
    {
        $msg = $e->getMessage();
        $needles = array(
            'Database connection failed',
            'MySQL server has gone away',
            'Connection refused',
            'No connection could be made',
            'reading greeting packet',
            'Access denied',
            'Unknown database',
        );
        foreach ($needles as $needle) {
            if (stripos($msg, $needle) !== false) {
                return true;
            }
        }
        return false;
    }

    public function getdata($sql){
        $conn = $this->connect();
        $result = $conn->query($sql);
        if(!$result){
            $error = $conn->error;
            $conn->close();
            throw new Exception($error);
        }
        $results = $result->fetch_all(MYSQLI_ASSOC);
        $conn->close();
        return $results;
    }

    public function execute($sql){
        $conn = $this->connect();
        $result = $conn->query($sql);
        if(!$result){
            $error = $conn->error;
            $conn->close();
            throw new Exception($error);
        }
        if($conn->insert_id > 0){
            $returnValue = $conn->insert_id;
        } else {
            $returnValue = $conn->affected_rows;
        }
        $conn->close();
        return $returnValue;
    }

    public function movemultiplefiles($image, $i)
    {
        $target_dir = "../assets/img/";
        $extension = strtolower(pathinfo($image["name"][$i], PATHINFO_EXTENSION));
        $img_name = pathinfo($image["name"][$i], PATHINFO_FILENAME);
        $new_image = $img_name . "-" . date("Ymd_His") . "-" . uniqid() . "." . $extension;
        $target_file = $target_dir . $new_image;
        move_uploaded_file($image["tmp_name"][$i], $target_file);
        return $new_image;
    }

    public function ConnectionDatabase(){
        return $this->connect();
    }

    public function data($sql, $params = array())
    {
        $conn = $this->connect();

        if (!empty($params)) {
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                $error = $conn->error;
                $conn->close();
                throw new Exception($error);
            }
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
            $result = $stmt->execute();
            if ($result === false) {
                $error = $stmt->error;
                $stmt->close();
                $conn->close();
                throw new Exception($error);
            }
            $resultSet = $stmt->get_result();
            $results = $resultSet->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $result = $conn->query($sql);
            if ($result === false) {
                $error = $conn->error;
                $conn->close();
                throw new Exception($error);
            }
            $results = $result->fetch_all(MYSQLI_ASSOC);
        }

        $conn->close();
        return $results;
    }
}
