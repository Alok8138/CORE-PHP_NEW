<?php

class product{

    private $_price = null;

    public function getPrice() {
        return $this->_price;
    }
    public function setPrice($price) {
        $this->_price = $price;
    }
}

class Money
{

    private $_product = null;

    public function getProduct()
    {
        return $this->_product;
    }
    public function setProduct($product)
    {
        $this->_product = $product;
    }

    public function transfer(){ 
        return $this->getProduct()->getPrice();
    }
}

?>