<?php
$conn = new mysqli("localhost", "root", "", "coffee_shop");

$sql = "SELECT * FROM menu";
$result = $conn->query($sql);

$menu_items = [];
while ($row = $result->fetch_assoc()) {
    $menu_items[] = $row;
}
$conn->close();

header('Content-Type: application/json');
echo json_encode($menu_items);
?>
