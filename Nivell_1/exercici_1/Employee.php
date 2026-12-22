<?php
/*
Crea una classe que representi un empleat, amb atributs referits al seu nom i sou. Defineix un mètode que rebi com a paràmetres el nom i el sou. Planteja un segon mètode que imprimeixi el nom i un missatge que mostri si ha de pagar o no impostos (si el sou en supera 6000, paga impostos).
*/

class Employee {
  public $name;
  public $salary;

  public function set_details($name, $salary) {
    $this->name = $name;
    $this->salary = $salary;
  }

  public function get_details() {
    echo "Name: " . "$this->name" . PHP_EOL;
    if ($this->salary > 6000) {
        echo "This employee has to pay taxes" . PHP_EOL;
    } else {
        echo "This employee does not has to pay taxes" . PHP_EOL;
    }
  }
}

$test1 = new Employee;
$test1->set_details("David", 3000);
$test1->get_details();
$test2 = new Employee;
$test2->set_details("Daniel", 6001);
$test2->get_details();