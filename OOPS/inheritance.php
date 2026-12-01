<?php
class employee{
    public $name;
    public $salary;

    public function displaydetails(){
        echo "Name: " . $this->name . "<br>";
        echo "Salary" . $this->salary . "<br>";
    }
}
class Manager extends employee{
    public function manageTeam(){
        echo $this->name . " is managing the team";
    }
}
$manager1=new Manager();
$manager1->name="faisal";
$manager1->salary=50000;
$manager1->displaydetails();
$manager1->manageTeam();
?>