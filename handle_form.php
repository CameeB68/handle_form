<?php
// Turn off error reporting
error_reporting(0);

// Try to use an undefined variable
$total = $quantity * $price;

print "<p>Total cost: $total</p>";
?>
<?php
// Check for form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Assign form values to variables
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];

    // Display values separately
    echo "<p>First Name: $first_name</p>";
    echo "<p>Last Name: $last_name</p>";

} else {
    echo "<p>Please submit the form.</p>";
}
?>
