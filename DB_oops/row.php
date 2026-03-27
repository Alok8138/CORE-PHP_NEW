<?php
include "Database.php";
class Row
{
    protected $db;
    protected $data = [];
    protected $table = "product";
    protected $primaryKey = "product_id";

    public function __construct($db)
    {
        $this->db = $db;
    }


    public function load($query)
    {
        $result = $this->db->fetchRow($query);

        if ($result) {
            $this->data = $result;
            return $this;
        }

        return false;
    }


    public function insert($query)
    {
        $id = $this->db->insert($query);

        if ($id !== false) {
            $this->data['last_insert_id'] = $id;
            return $this;
        }

        return false;
    }


    public function update($query)
    {
        if ($this->db->update($query)) {
            return $this;
        }

        return false;
    }


    public function delete($query)
    {
        return $this->db->delete($query);
    }



    public function value($key, $value = null)
    {
        if (!isset($key)) {
            throw new Exception("Key should not be null", 1);
        }
        if ($value !== null) {
            $this->data[$key] = $value;
            return $this; 
        }
        if (array_key_exists($key, $this->data)) {
            return $this->data[$key];
        }
        return null;
    }


    public function save()
    {
        
        if (!empty($this->data[$this->primaryKey])) {

            
        }
        else {
           
        }
    }
    public function print_data(){
        echo "<pre>";
        print_r($this->data);
        echo "</pre>";
    }
    
}


$db = new Database("localhost", "root", "", "product_db");
$db->connect();


echo "<pre>";
//print_r($db);


$product = new Row($db);

$query = "select * from product";
$dataa = $product->load($query);


print_r($this->print_data());

