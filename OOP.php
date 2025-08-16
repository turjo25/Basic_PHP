<?php
//class
class Car{
    //properties/Fields
    public $vehicleType = "Car";
    protected $brand;
    private $color;

    //constrcutor
    public function __construct($brand,$color = "none")
    {
        $this->brand = $brand;
        $this->color = $color;
    }
    //getter and setter
    public function getBrand(){
        return $this->brand;
    }
    public function setBrand($brand){
        $this->brand = $brand;
    }

    //method
    public function getCarInfo(){
        return "Brand: ".$this->brand . "Color: ".$this->color;
    }
}

$car1 = new Car("Marcedes","black");
$car2 = new Car("BMW");
echo $car2->setBrand("BMW");
echo $car2->getBrand();
