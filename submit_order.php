<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "fooddb");

if (!isset($_SESSION['user'])) {
    echo "Please login to place an order.";
    exit;
}

$user_id = $_SESSION['user'];

$cart_result = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$user_id'");
if (mysqli_num_rows($cart_result) == 0) {
    echo "Your cart is empty!";
    exit;
}

$order_time = date("Y-m-d H:i:s");
$grand_total = 0;
$order_items = [];

while ($row = mysqli_fetch_assoc($cart_result)) {
    $food_id = $row['food_id'];
    $food_name = $row['food_name'];
    $price = $row['offer_price'];
    $quantity = $row['quantity'];
    $total = $row['total'];
    $grand_total += $total;

    $insert = "INSERT INTO orders (user_id, food_id, food_name, offer_price, quantity, total, order_date)
               VALUES ('$user_id', '$food_id', '$food_name', '$price', '$quantity', '$total', '$order_time')";
    mysqli_query($conn, $insert);

    $order_items[] = $food_name . " x" . $quantity;
}

// Clear the cart
mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Order Placed</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f7f9fc;
      color: #333;
      overflow: hidden;
    }
    .container {
      position: relative;
      z-index: 2;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .box {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 50px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      text-align: center;
      max-width: 500px;
    }
    .box h2 {
      color: #28a745;
      font-size: 28px;
      margin-bottom: 20px;
    }
    .box p {
      font-size: 18px;
      margin: 10px 0;
    }
    .back-btn {
      margin-top: 25px;
      display: inline-block;
      padding: 12px 24px;
      background: #007bff;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .back-btn:hover {
      background: #0056b3;
    }

    /* Background Video */
    video.bg-video {
      position: fixed;
      top: 0;
      left: 0;
      min-width: 100%;
      min-height: 100%;
      z-index: 0;
      object-fit: cover;
      opacity: 0.2;
    }

    /* Confetti animation */
    @keyframes float {
      0% { transform: translateY(0); opacity: 1; }
      100% { transform: translateY(-100px); opacity: 0; }
    }
    .emoji {
      font-size: 30px;
      animation: float 3s ease-in-out infinite alternate;
    }
  </style>
</head>
<body>

<!-- 🎥 Optional Background Video -->
<!-- <video autoplay muted loop class="bg-video">
  <source src="https://www.w3schools.com/howto/rain.mp4" type="video/mp4">
</video> -->

<!-- 🔊 Music -->
<audio autoplay loop>
  <source src="https://www.bensound.com/bensound-music/bensound-sunny.mp3" type="audio/mpeg">
</audio>

<div class="container">
  <div class="box">
    <div class="emoji">🎉🎊</div>
    <h2>Order Successfully Placed!</h2>
    <p><strong>Order Time:</strong> <?= $order_time ?></p>
    <p><strong>Items Ordered:</strong> <?= implode(", ", $order_items) ?></p>
    <p><strong>Grand Total:</strong> ₹<?= $grand_total ?></p>
    <a href="index.php" class="back-btn">Return to Home</a>
  </div>
</div>

</body>
</html>
