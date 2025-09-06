function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

function loadUserInfo(){
    const name = getQueryParam("userId");

    fetch(`http://localhost/Website/connect/api/user_info.php?id=${encodeURIComponent(name)}`, {

        method : "GET",
        headers : {
            "Content-Type" : "application/json"
        }
    }).then(response => response.json())
    .then(data => {

    
       
    document.getElementById('profile-name').textContent = data.user_info.user_fName;
    document.getElementById('profile-gender').textContent = data.user_info.gender;
    document.getElementById('profile-address').textContent = data.user_info.address;
    document.getElementById("profile-lastName").textContent = data.user_info.user_lName; 
    document.getElementById("my_id").textContent = data.user_info.user_id;
    document.getElementById("my_profile_pic").src = data.user_info.profile_image ? `../../connect/api/${data.user_info.profile_image}`: `../../images/user.png`;
    editUserInfo();


    }).catch(e => console.log("Error : " + e));
}
    

loadUserInfo();

function editUserInfo() {
    const editInfoButton = document.getElementById('edit-user-info');
    const modal = new bootstrap.Modal(document.getElementById('editProfileModal'));

  
    editInfoButton.addEventListener('click', () => {
        const firstName = document.getElementById('profile-name');
        const lastName = document.getElementById('profile-lastName');
        const address = document.getElementById('profile-address');
        const pic = document.getElementById('my_profile_pic').getAttribute("src");

        document.getElementById('editName').value = firstName.textContent;
        document.getElementById('editAddress').value = address.textContent;
        document.getElementById('editLname').value = lastName.textContent;
        document.querySelector(".my_image").src = pic; 
        modal.toggle();
    });

    
    document.getElementById('my_profile').addEventListener('change', function () {
        const file = this.files[0];

        if (file && file.type.startsWith("image/")) {
            const reader = new FileReader();

            reader.onload = function (e) {
             
                document.querySelector('.my_image').src = e.target.result;
            };

            reader.readAsDataURL(file); 
        } else {
            alert("Please select a valid image file.");
        }
    });


    document.getElementById('editProfileForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById("my_id").textContent; // Get user ID
        const profileImageInput = document.getElementById("my_profile");
        const file = profileImageInput.files[0];


        const fName = document.getElementById('editName').value;
        const lName = document.getElementById("editLname").value;
        const gender = document.getElementById('editGender').value;
        const address = document.getElementById('editAddress').value;

        const formData = new FormData();
        formData.append("id", id);
        formData.append("profile_image", file); 
        formData.append("fName", fName);
        formData.append("lName", lName); 
        formData.append("gender", gender); 
        formData.append("address", address); 

        
        fetch("http://localhost/Website/connect/api/edit_profile_info.php", {
            method: "POST",
            body: formData, 
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                alert("Profile updated successfully!");
                location.reload();
            } else {
                alert("Error: " + data.message); 
            }
        })
        .catch(e => {
            console.log("Error: " + e);
        });

        modal.hide(); 
    });
}

  document.querySelector(".btn-back").addEventListener("click", () => {
     window.location.href = "http://localhost/Website/pages/User/user_landing_page.php";
  })

