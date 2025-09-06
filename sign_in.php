<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/sign_in.css?v=<?php echo time();?>">
  <style>
    .loader {
        
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3; 
        border-top: 5px solid rgb(0, 0, 0); 
        border-radius: 50%;
        animation: spin 1s linear infinite;
        display: none; 
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1050;
     }
  
  @keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
  }

   </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100 py-4">

<div class="signup-container">
        <h2 class="text-center mb-4">Sign Up</h2>
        <form action="" class="signup-form">
                <div class="row g-3">
                      
                    <div class="col-md-6">
                              <label for="first-name" class="form-label">First Name</label>
                              <input type="text" id="first-name" class="form-control" placeholder="Enter first name" required>
                          </div>
                          <div class="col-md-6">
                              <label for="last-name" class="form-label">Last Name</label>
                              <input type="text" id="last-name" class="form-control" placeholder="Enter last name" required>
                    </div>

                 </div>

                <div class="mt-3">
                      <label for="dob" class="form-label">Date of Birth</label>
                      <input type="date" id="dob" class="form-control" required>
                </div>

                <div class="mt-3">
                      <label for="gender" class="form-label">Gender</label>
                      <select id="gender" class="form-select" required>
                          <option value="" disabled selected>Select your gender</option>
                          <option value="Male">Male</option>
                          <option value="Female">Female</option>
                      </select>
                </div>

                <div class="mt-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" id="address" class="form-control" placeholder="Enter your address" required>
                </div>

                <div class="mt-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" class="form-control" placeholder="Enter email" required>
                </div>

                <div class="mt-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" class="form-control" placeholder="Enter password" required>
                </div>

                

                <button type="submit" class="btn btn-primary flex-fill btn-signup w-100 mt-4">Sign Up</button>

                <p class="text-center mt-3">Already have an account? <a href="index.php">Login</a></p>
        </form>
    </div>
     
    <!--Success modal-->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 rounded-4 shadow-sm border-0">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title text-success fw-semibold" id="modalTitle">
              <i class="fas fa-check-circle me-2"></i>Success
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <p class="mb-3 fs-6 text-muted">You're successfully logged in. Welcome back!</p>
            <i class="fas fa-smile-beam text-warning fa-3x mb-2"></i>
          </div>
          <div class="modal-footer border-0 justify-content-center pt-0">
            <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal">
              Continue
            </button>
          </div>
        </div>
      </div>
</div>


<div class="loader"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type ="module" src="js/signin.js?v=<?php echo time(); ?>"></script>

</body>
</html>



