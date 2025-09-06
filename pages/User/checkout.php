<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Payment</title>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>



<div class="container my-5">
<p style = "display : none;" class ="hehe"><?php echo $_GET["username"];?></p>
    <h2 class="mb-4 text-center">Checkout</h2>


    <div class="row justify-content-center">
        <div class="col-md-6">
     
            <h4>Order Summary</h4>
            <ul class="list-group mb-4">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Total Products:</span>
                    <strong class = "lalalalala">3</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Total Price:</span>
                    <strong class="prices-hehe">$50.00</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Shipping Fee:</span>
                    <strong class ="shipping-fee">₱ 87.00</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between bg-light">
                    <span><strong>Grand Total:</strong></span>
                    <strong class ="grand-total">$55.00</strong>
                </li>
            </ul>

            
            <h5>Payment Method</h5>
           
            <div class="form-check">
                <p>Cash on delivery</p>
            </div>
            

            <button class="btn btn-success w-100 mt-4 btn-order">Order Now</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script type="module" src="../../js/check_out.js?v=<?php echo time(); ?>"></script>
</body>
</html>
