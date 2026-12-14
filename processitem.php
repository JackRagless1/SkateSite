
<?php
session_start();
require_once 'connection.php';

// Check that the user is logged in
if (!isset($_SESSION["loggedinuser"])) {
    header("Location: login.php");
    exit();
}

// Check that the user is a seller
if (!isset($_SESSION["Type"]) || $_SESSION["Type"] != 1) {
    header("Location: index.php");
    exit();
}

// Only accept data submitted through the form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: additem.php");
    exit();
}

// Get the details entered into the form
$itemName = trim($_POST["itemName"] ?? "");
$descrip = trim($_POST["descrip"] ?? "");
$catID = $_POST["catID"] ?? "";
$price = $_POST["price"] ?? "";
$stock = $_POST["stock"] ?? "";

// Get seller ID
$userID = $_SESSION["loggedinuser"];

// Check everything completed
if ($itemName == "" || $descrip == "" || $catID === "" ||
    $price === "" || $stock === "") {
    header("Location: additem.php?error=empty");
    exit();
}

// Check the category is valid
if (!ctype_digit((string)$catID) || (int)$catID > 6) {
    header("Location: additem.php?error=invalid");
    exit();
}

// Check price and stock
if (!is_numeric($price) || !is_numeric($stock) ||
    $price < 0.01 || $price > 9999.99 ||
    filter_var($stock, FILTER_VALIDATE_INT) === false ||
    $stock < 1) {
    header("Location: additem.php?error=invalid");
    exit();
}

// Insert the product into tblitems

$sql = "INSERT INTO tblitems
        (itemName, descrip, userID, price, catID, stock)
        VALUES
        (:itemName, :descrip, :userID, :price, :catID, :stock)";

$stmt = $conn->prepare($sql);

$stmt->bindValue(":itemName", $itemName);
$stmt->bindValue(":descrip", $descrip);
$stmt->bindValue(":userID", $userID, PDO::PARAM_INT);
$stmt->bindValue(":price", $price);
$stmt->bindValue(":catID", (int)$catID, PDO::PARAM_INT);
$stmt->bindValue(":stock", (int)$stock, PDO::PARAM_INT);

$stmt->execute();

// Get ID of new product
$itemID = $conn->lastInsertId();

// Redirect to the product page
header("Location: product.php?id=" . $itemID);
exit();
?>
