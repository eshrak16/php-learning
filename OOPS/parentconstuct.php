<?php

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

$manager->showSalary();

?>