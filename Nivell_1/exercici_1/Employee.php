<?php
/*
Crea una classe que representi un empleat, amb atributs referits al seu nom i sou. Defineix un mètode que rebi com a paràmetres el nom i el sou. Planteja un segon mètode que imprimeixi el nom i un missatge que mostri si ha de pagar o no impostos (si el sou en supera 6000, paga impostos).
*/

class Employee {
  private $name;
  private $salary;

  public function setDetails($name, $salary) {
    $this->name = $name;
    $this->salary = $salary;
  }

  public function getDetails() {
    echo "Name: " . "$this->name" . PHP_EOL;
    if ($this->salary > 6000) {
        echo "This employee has to pay taxes" . PHP_EOL;
    } else {
        echo "This employee does not has to pay taxes" . PHP_EOL;
    }
  }
}

$test1 = new Employee;
$test1->setDetails("David", 3000);
$test1->getDetails();
$test2 = new Employee;
$test2->setDetails("Daniel", 6001);
$test2->getDetails();

$nameTest3 = readline("Introdueix el nom del nou empleat: ");
$salaryTest3 = readline("Introdueix el sou del nou empleat: ");
$test3 = new Employee;
$test3->setDetails($nameTest3, $salaryTest3);
$test3->getDetails();
