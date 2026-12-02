<?php
class BankEmployee{
    private $employeeName;
    private $employeeID;
    protected $salary;
public function __construct()
{
    $this->employeeName = $empolyeeName;
    $this->employeeID = $empolyeeID;
    $this->salary = $salary;
    echo "Employee constructor created sucessfully!";
}
public function getemployeename(){
    return $this->employeeName;
}
public function getemployeeID(){
    return $this->employeeID;
}
public function displayEmployeeDetails(){
    echo "EmployeeName: " . $this->employeeName . "<br>";
    echo "EmployeeId: " . $this->employeeID . "<br>";
    echo "salary: " . $this->salary . "<br>";
}
}
class BranchManager extends BankEmployee{
    private $branchName;
    #[Override]
    public function __construct()
    {
        parent::__construct();
        echo
    }
}
?>