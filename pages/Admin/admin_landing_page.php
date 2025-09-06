<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link rel="stylesheet" href="../../styles/admin.css?v=<?php echo time(); ?>">
    
</head>
<body>
    <div class="lalalahehe">
        <div class="rowLala">
            
     
            <nav class="sidebar">
            <div class="lala">
                <i class="fi fi-rs-admin"></i>
                Admin
            </div>
                <ul class="nav-list">
                    <li class="nav-item">
                        <div class="dashboard">
                            <i class="fi fi-rs-home"></i> 
                            Dashboard
                        </div>
                    </li>
                    <li class="nav-item">
                        <div class="order-management">
                            <i class="fi fi-rs-order-history"></i>
                            Orders
                        </div>
                    </li>
                    <li class="nav-item">
                        <div class="product-management">
                            <i class="fi fi-rs-boxes"></i>
                            Products
                        </div>
                    </li>

                    <li class="nav-item">
                        <div class="cutomer-management">
                        <i class="fi fi-rs-review"></i>
                            Users
                        </div>
                    </li>
                  
                    <li class="nav-item">
                        <div class="logout">
                            <i class="fi fi-rs-exit"></i>
                            Logout
                        </div>
                    </li>   
                </ul>
            </nav>
            
            <div class="content">
              
           
            </div>
        </div>
    </div>
    <div class="loader"></div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script type="module" src="../../js/admin.js?v=<?php echo time(); ?>"></script>

</body>
</html>
