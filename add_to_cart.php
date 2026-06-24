<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "fooddb");

if (!isset($_SESSION['user'])) {
    echo "not_logged_in";
    exit;
}

$user_id = $_SESSION['user'];
$food_id = $_POST['food_id'];

// Check if already in cart
$check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id' AND food_id='$food_id'");

if (mysqli_num_rows($check) > 0) {
    // Already in cart: increase quantity
    $item = mysqli_fetch_assoc($check);
    $new_qty = $item['quantity'] + 1;
    $price = $item['offer_price'];
    $new_total = $price * $new_qty;

    mysqli_query($conn, "UPDATE cart SET quantity='$new_qty', total='$new_total' WHERE user_id='$user_id' AND food_id='$food_id'");
} else {
    // Fetch food details from biryanis table
    $food = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM biryanis WHERE id='$food_id'"));

    $name = $food['food_name'];
    $image = $food['image'];
    $offer_price = $food['offer_price'];
    $original_price = $food['price'];

    // If offer price is valid and greater than 0, use it; otherwise use original price
    $final_price = ($offer_price > 0) ? $offer_price : $original_price;
    $total = $final_price;

    // Insert into cart
    mysqli_query($conn, "INSERT INTO cart (user_id, food_id, food_name, offer_price, quantity, image, total)
                         VALUES ('$user_id', '$food_id', '$name', '$final_price', 1, '$image', '$total')");
}

echo "added";
?>
