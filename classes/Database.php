<?php

class Database {
    private $servername = "localhost";
    private $username = "root";
    private $password = ""; // if MAMP, password is "root"
    private $db_name = "the_company_yasuto";
    protected $conn;

    public function __construct() {
        $this->conn = new mysqli($this->servername, $this->username, $this->password, $this->db_name);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        } else {
            return $this->conn;
        }
    }
}

?>