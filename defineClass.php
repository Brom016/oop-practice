<?php
class fruit {
    public $name;
    public $color;
    // Constructor to initialize properties
    function set_details($name, $color) {
        $this->name = $name;
        $this->color = $color;
    }

    // Method to display details
    function get_details() {
        echo "Name: " .$this->name . ". Color: " . $this->color . ". <br>";
    }
}

$apple = new fruit();
$apple->set_details("Apple", "Red"); // Setting properties
$apple->get_details(); // Output: Name: Apple. Color: Red.

$banana = new fruit();
$banana->set_details("Banana", "Yellow"); // Setting properties
$banana->get_details(); // Output: Name: Banana. Color: Yellow.

// Check if $apple is an instance of Fruit class
// instanceof keyword to check if an object belongs to a specific class:
$apple = new Fruit();
var_dump($apple instanceof Fruit);


?>
<br>
<a href="ConstrucMethod.php">Next Page</a>