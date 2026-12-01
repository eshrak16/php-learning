<?php
/*
class BankAccount{
    private $balance =2000;

//getter 
    public function getbalance(){
        return $this-> balance;
    }

//setter with validation
    public function setbalance($amount){
        if($amount>0){
            $this->balance=$amount;
            echo "Balance updated sucessfully!<br>";
        }else{
            echo "invalid amount<br>";
        }
    }
}

$account1 = new BankAccount();
echo "current balance: " . $account1->getBalance()."<br>";
$account1->setBalance(3000);
echo "updated balance:" . $account1->getBalance()."<br>";
$account1->setBalance(-500);*/

class Student{
    public $isValid = false;
    
    public $name;
    private $marks;
    public function __construct($name,$marks){
        if($marks>=0 && $marks<=100 ){
        $this->isValid = true;
        $this-> name = $name;
        $this->marks=$marks;
        echo "object created sucessfully!"."<br>";
        }else{
            echo "invalid marks!";
        }
        
    } 
    public function getmarks(){//getter
        if($this->isValid){
            return $this->marks;
        }
        return null;
    }
    public function setmarks($marks){
        if($marks >=0 && $marks<=100 && $this->isValid){
            echo "marks updated sucessfully!";
            $this->marks = $marks;
            echo "Name:" . $this->name . "Marks: " . $this->marks;
        }else{
            echo "invalid values!";
        }
    }
}
$student1 = new Student("faisal",65);
echo $student1->getmarks(). "<br>";
$student1->setmarks(79);
$student1->setmarks(120);
$student2 =new Student("faisal",-10);
$student2->setmarks(80);



?> 


