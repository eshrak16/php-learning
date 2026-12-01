<?php 
class Employee{
    public $name;
    protected $salary;
    private $employerId;
    public function __construct($name, $salary, $employerId){
        echo "object created sucessfully!";
        $this->name = $name;
        $this->salary = $salary;
        $this->employerId = $employerId;
    }
    public function displaySalary(){
        echo "Name : " . $this->name . "<br>";
        echo "Salary : ". $this->salary ."<br>";
        echo "Employee id: ". $this->employerId ."<br>";
    }
}
class Manager extends Employee{
    public function displayManagerSalary(){
        echo "Manager salary : ". $this->salary ."<br>";
    }
}


$employee1 = new Employee("eshrak",322222,2345);
$employee1->displaySalary();
$manager2 = new Manager("faisal",23445,345);
$manager2->displayManagerSalary();
$manager2->displaySalary();

?>