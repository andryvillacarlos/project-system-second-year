<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <!-- Bootstrap CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
.cart-img {
    width: 60px; 
    height: 60px;
    object-fit: cover; 
    border-radius: 5px; 
    border: 1px solid #ddd; 
   }

    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
<div>
  <button class="btn btn-primary mb-1 btn-back">
    <i class="fi fi-rs-arrow-small-left"></i> Back
  </button>
</div>

       
        <div class="container card p-4 shadow-sm">
            <h2 class="mb-3">
                <span class="name fw-bold text-primary"><?php echo $_SESSION["name"] ?? 'Guest'; ?></span> Shopping Cart
            </h2>
            <div class="lala border rounded p-3 mb-3 bg-white">Your cart items will be displayed here.</div>
            <div class="total fw-bold fs-5">Total: <span class="text-danger">$0</span></div>
            <button class="btn btn-success mt-3 btn-checkout">Proceed to Checkout</button>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="../../js/cart.js"></script>

   

</body>
</html>
