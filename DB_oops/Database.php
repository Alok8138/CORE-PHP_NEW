<?php


class Database
{

    private $serverName;
    private $userName;
    private $dbName;
    private $password;
    private $conn;

    public function __construct($serverName, $userName, $password, $dbName)
    {

        $this->serverName = $serverName;
        $this->userName = $userName;
        $this->dbName = $dbName;
        $this->password = $password;
    }

    public function connect()
    {

        $this->conn = new mysqli($this->serverName, $this->userName, $this->password, $this->dbName);

        echo "<pre>";
        //print_r($this->conn->query("select * from product"));
        echo "</pre>";


        if ($this->conn->connect_error) {
            die("Connection Failed: " . $this->conn->connect_error);
        }

        return $this;
    }


    public function insert($query)
    {
        $result = $this->conn->query($query);

        if ($result) {
            return $this->conn->insert_id;
        }
        return false;
    }

    public function update($query)
    {
        $result = $this->conn->query($query);


        return $result ? true : false;
    }

    public function delete($query)
    {
        $result = $this->conn->query($query);


        return $result ? true : false;
    }

    public function fetchRow($query)
    {
        $result = $this->conn->query($query);

        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }

    public function fetchAll($query)
    {
        $result = $this->conn->query($query);

        if ($result && $result->num_rows > 0) {
            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            return $rows;
        }
        return false;
    }
}
