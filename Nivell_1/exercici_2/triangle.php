<?php
require 'shape.php';

class Triangle extends Shape {

  public function area() {
    $area = ($this->width*$this->height)/2;
    echo "The area of this rectangle is: $area" . PHP_EOL;
  }
}

$test1 = new Triangle(2, 2);
$test1->area();