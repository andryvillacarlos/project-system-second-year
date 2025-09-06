 <?php 
 
 session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laptop Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link rel="stylesheet" href="../../styles/user_landing.css?v=<?php echo time(); ?>">
    <style>
      
        
      html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }


        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: white;
        }

   
        .scroll-container {
            flex-grow: 1; 
            overflow-y: auto;
            padding: 20px;
        }

 
    </style>
</head>
<body>



<span class ="lalahehe" style = "display : none;"><?php echo $_SESSION['name']?></span>
<div class="container-fluid bg-light shadow-sm py-3 sticky-header">
    <div class="row align-items-center">
          <p class="id-customer" style = "display : none;">
                
             <?php echo $_SESSION['user_id']; ?>
             
          </p>
        <div class="col-md-3 text-center text-md-start">
          
           <img src="../../images/techTopLogo.png" alt="" style = "width : 30px; height : 30px; margin-left : 15px;" >
           <p>TechTop</p>
          
        </div>

     
        <div class="col-md-2 text-center">
            <select class="form-select" id="filterSelect">
                <option value="">Select Brand</option>
                <option value="Acer">Acer</option>
                <option value="Lenovo">Lenovo</option>
                <option value="Asus">Asus</option>
                <option value="Hp">Hp</option>
            </select>
        </div>


        <div class="col-md-4">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Search..." id="searchInput">
                <button class="btn btn-primary" id ="searchButton">Search</button>
            </div>
        </div>


        <div class="col-md-3 d-flex justify-content-center align-items-center gap-3 mt-2 mt-md-0">
   <div class="text-center cart position-relative">
    <img src="../../images/cart.png" alt="Cart" class="img-fluid" style="width: 40px;">

    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger lalalala">
     0
    </span>
</div>
<button class="btn btn-warning px-4 py-2 rounded-pill shadow-sm orders-btn text-white">

    Orders
    
</button>
    <div class="hehehehhe" style = "position : relative; cursor : pointer;">
    <div class="profile">
  <img src="../../images/user.png" alt="Cart" 
       class="img-fluid profile_pic_user rounded-circle" 
       style="width: 40px; height: 40px; object-fit: cover;">
</div>

    <div class ="profile-settings">
    <i class="fi fi-rs-angle-small-down text-dark"></i>
</div>



    </div>
</div>

    </div>
</div>


<div class="container-fluid scroll-container">
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 lala">
       
     <p>No products</p>
`
       
    </div>
</div>

<div class="card profile-sec p-3 shadow-sm lala-profile" style="max-width: 800px;">
    <div class="d-flex align-items-center mb-3 edit_profile" style = "cursor : pointer;">
        <img src="../../images/user.png" alt="Error" class="rounded-circle profile_lala" style="width: 40px; height: 40px;">
        <div class="ms-2">
            <h6 class="m-0 profile_name"><?php echo $_SESSION['name'];?></h6>
          
        </div>
   
    </div>

    <div class="d-flex flex-column">
 
        
       <button class="btn btn-outline-danger btn-sm d-flex align-items-center logout">
            <i class="fi fi-rs-sign-out-alt me-2"></i>
            Logout
        </button>
    </div>
</div>

<div class="message-success-cart" id = "pop-up-message">
    <div class="message-header">
       <img src="../../images/checkMark.png" alt="Error" class = "image-lala">
    </div>
    <div class="message">
        Item was added to your cart
    </div>
</div>

<div class="loader"></div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="module" src="../../js/user_page.js?v=<?php echo time()?>"></script>

</body>
</html>
