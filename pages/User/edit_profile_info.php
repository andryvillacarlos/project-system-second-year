<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-straight/css/uicons-regular-straight.css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../styles/profile.css?v=<?php echo time();?>">

    <style>
        *{
          font-family : "poppins";
        }
        .my_pp:hover {
            cursor: pointer;
        }
        .my_image:hover {
            cursor: pointer;
        }
    </style>
</head>
<body>


<div class="main-con">
<button class="btn btn-primary mb-1 btn-back">
    <i class="fi fi-rs-arrow-small-left"></i> Back
  </button>
    <span id ="my_id" style = "display : none;"></span>
    <h1>Profile info</h1>
    <div class="profile">
        <img src="" alt="Error" id ="my_profile_pic">
    </div>
    <div class="profile-con">
        <p>First name: <span id="profile-name"  style = "font-weight : 400;">Guess</span></p>
    </div>
    <div class="profile-con">
        <p>Last name: <span id="profile-lastName"  style = "font-weight : 400;">Guess</span></p>
    </div>
    <div class="profile-con">
        <p>Gender: <span id="profile-gender" style = "font-weight : 400;">Bayot</span></p>
    </div>
    <div class="profile-con">
        <p>Address: <span id="profile-address"  style = "font-weight : 400;">Kapanang</span></p>
    </div>
    <div class="profile-con">
        <button id="edit-user-info" class="btn btn-primary">Edit Info</button>
    </div>
</div>


<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editProfileForm">
           
                <div class="mb-3 text-center position-relative d-inline-block">
    <label for="my_profile" class="form-label m-0 my_pp">
        <img src="" alt="Profile Picture" class="my_image rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
        <p class="position-absolute bottom-0 start-50 translate-middle-x bg-dark text-white px-3 py-1 rounded-pill small mb-2">
        Upload Photo
    </p>
    </label>
    <input type="file" class="form-control d-none lala-profile" id="my_profile" accept="image/*">

    
</div>


                  
                    <div class="mb-3">
                        <label for="editName" class="form-label">First name</label>
                        <input type="text" class="form-control" id="editName">
                    </div>
                    <div class="mb-3">
                        <label for="editLname" class="form-label">Last name</label>
                        <input type="text" class="form-control lastname" id="editLname">
                    </div>

                    <div class="mb-3">
                        <label for="editGender" class="form-label">Gender</label>
                        <select class="form-select" id="editGender">
                            
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                  
                    <div class="mb-3">
                        <label for="editAddress" class="form-label">Address</label>
                        <input type="text" class="form-control" id="editAddress">
                    </div>

                  
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
<script type="module" src="../../js/edit_profile.js?v=<?php echo time();?>"></script>



</body>
</html>
