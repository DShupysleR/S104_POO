<?php
require 'shape.php';

class Rectangle extends Shape {

  public function area() {
    $area = $this->width*$this->height;
    echo "The area of this rectangle is: $area" . PHP_EOL;
  }
}

$test1 = new Rectangle(2, 2);
$test1->area();