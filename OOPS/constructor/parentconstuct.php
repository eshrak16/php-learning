<?php
/*
class Employee {
    protected $salary;

    public function __construct($salary) {
        $this->salary = $salary;
        echo "Employee constructor called<br>";
    }
}

class Manager extends Employee {

    public function __construct($salary) {
        echo "Manager constructor called<br>";

        parent::__construct($salary);
    }

    public function showSalary() {
        echo "Manager Salary: " . $this->salary;
    }
}

$manager = new Manager(50000);

$manager->showSalary();*/


class Vechicle{
    private $brand;
    public function __construct($brand){
        $this->brand=$brand;
        echo "vechile constructor created sucessfully!"."<br>";
    }
    public function getBrand(){
        return $this->brand;
    }
}
class Car extends Vechicle{
private $model; 
public function __construct($brand,$model){
        echo "car constructor created sucessfully!";
        parent::__construct($brand);
        $this->model=$model;
    }
    public function displayCarDetails(){
        echo $this->getBrand();
        echo "Model: " . $this->model . "<br>";
        
    }
}
$car1= new car("toyota","fortuner");
$car1->displayCarDetails();

?>