
// Get the id then attach an event listener then filter
document.getElementById("searchInput").addEventListener("input", applyFilters);
document.getElementById("filterSelect").addEventListener("change", applyFilters);

// Go to cart page
gotoCart();
// Get the cart count
getCartCount();
// Go to profile
gotoProfile();
// Load the profile pic
loadProfilePic();

// Filter method
function applyFilters() {
    const searchQuery = document.getElementById("searchInput").value;
    const selectedBrand = document.getElementById("filterSelect").value;
    loadProducts(searchQuery, selectedBrand);
}

// Fecth the products to the backend
function loadProducts(searchQuery = "", filterBrand = "") {
    // Perform fetch request to the backend
    fetch("http://localhost/Website/connect/api/display_product.php", {
        // Method is get request
        method: "GET",
        headers: {
            
            "Content-Type": "application/json"
        }
    })
    // Parse the response data of backend into json 
    .then(response => response.json())
    .then(data => {
        // Check if the response data is not an array
        if (!data.products || !Array.isArray(data.products)) {
            console.error("Invalid API response format", data);
            return;
        }
        // Get the class lala
        const lala = document.querySelector('.lala');

        let datos = "";

        // Filter the products
        const filteredProducts = data.products.filter(product => 
            (product.name.toLowerCase().includes(searchQuery.toLowerCase()) || 
            product.processor.toLowerCase().includes(searchQuery.toLowerCase()) || 
            product.brand.toLowerCase().includes(searchQuery.toLowerCase())) &&
            (filterBrand === "" || product.brand === filterBrand) // Filter by brand if selected
        );
        // Loop the response 
        filteredProducts.forEach(product => {
            datos += `
                <div class="col" data-id="${product.id}">
                    <div class="card h-100 shadow-sm">
                        <img src="../../connect/${product.image}" class="card-img-top" alt="${product.name}">
                        <div class="card-body">
                            <h5 class="card-title mb-1">${product.name}</h5>
                            <p class="mb-1 small-text" style="font-weight: 400;"><span class = "label-items">Processor:  </span> ${product.processor}</p>
                            <p class="mb-1 small-text" style="font-weight: 400;"><span class = "label-items">Storage:  </span> ${product.storage}</p>
                            <p class="mb-1 small-text" style="font-weight: 400;"><span class = "label-items">Display:  </span> ${product.ram} RAM</p>
                            <p class="mb-1 small-text" style="font-weight: 400;"><span class = "label-items">Graphics:  </span> ${product.graphics}</p>
                            <p class="mb-1 small-text" style="font-weight: 400;"><span class = "label-items">Display:  </span> ${product.display}</p>
                            <p class="mb-1 small-text" style="font-weight: 400;"><span class = "label-items">Operating System:  </span> ${product.opSystem}</p>
                            <p class="mb-1 small-text" style="font-weight: 400;"><span class = "label-items">Stock:</span> ${product.quantity}</p>
                            <p class="mb-1" style = "font-weight : 400;"><span class = "label-items">Price:</span> ₱<span class="price" style = "font-weight : 400;">${product.price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span></p>

                            <div class="d-flex gap-2">
                                <button class="btn btn-primary flex-fill btn-cart">Add to Cart</button>
                              
                            </div>
                        </div>
                    </div>
                </div>`;
        });
         // Set the innerhtml of lala class
         // If datos is true then datos will be assign
        lala.innerHTML = datos || "<p>No products found</p>";
    })
    .catch(error => console.error("Error loading products:", error));
}
// Set the show into false
let show = false;

// Get the hehehehhe class then attach an eventListener
document.querySelector(".hehehehhe").addEventListener("click",() => {
    const hehe = document.querySelector(".lala-profile");
    
    // !show is equals to true
    if(!show){
        // Set the display into block
        hehe.style.display = "block";
        // Set the show into true
        show = true;
   }else {
        // Set the display into none
        hehe.style.display = "none";
        // Set the show into false
        show = false;
   }
});
// Get the loader class
const loader = document.querySelector('.loader');
// Get the class of logout then attach an event listener which is click
document.querySelector(".logout").addEventListener("click", () => {
    // Set the loader into block
    loader.style.display = "block"; 
    // Get the class of lala-profile
    const hehe = document.querySelector(".lala-profile");
    // Wait 2 seconds before it runs
    setTimeout(() => {
        // Set the loader into none
        loader.style.display = "none";
            
        if(hehe.style.display === "block"){
            window.location.href = "http://localhost/Website/index.php";
        }
   
    
    },2000)

});

document.querySelector(".orders-btn").addEventListener("click", () => {
    const name = document.querySelector(".profile_name").textContent;
    setTimeout(() => {

    },2000)
   window.location.href = `http://localhost/Website/pages/User/order.php?customerName=${encodeURIComponent(name)}`;
});


document.addEventListener("DOMContentLoaded", () => {
    loadProducts();


    document.body.addEventListener('click', async (event) => {
        if (event.target.classList.contains('btn-cart')) {
            console.log("cart");
            const productCard = event.target.closest('.col');
            if (!productCard) return;

            const productId = productCard.getAttribute('data-id');
         
            
            const productName = productCard.querySelector('.card-title').innerText;
            const priceElement = productCard.querySelector('.price');
            const initialPrice = priceElement ? parseFloat(priceElement.textContent.replace(',', '')) : 0;

            const productImage = productCard.querySelector('.card-img-top').getAttribute('src'); 
            const userName = document.querySelector('.lalahehe')?.innerText || "Guest"; 
            const productPrice = initialPrice * 1;
           

            const data = {
                productId,  
                productName,
                userName,
                selectedQuantity : 1,
                productPrice,
                productImage 
            };

            try {

                 
                const response = await fetch("http://localhost/Website/connect/api/cart.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
         

                if (response.ok) {
                   
                    getCartCount();
                    showCartAdd();

                    
                } else {
                    alert("Failed to add item to cart.");
                }

                
            } catch (error) {
                console.error("Error adding to cart:", error);
            }
        }
    });
});

function loadProfilePic(){
    const id = document.querySelector(".id-customer").textContent;

    fetch(`http://localhost/Website/connect/api/user_info.php?id=${encodeURIComponent(id)}`, {

        method : "GET",
        headers : {
            "Content-Type" : "application/json"
        }
    }).then(response => response.json())
    .then(data => {
    const profile_pic = document.querySelector(".profile_pic_user");
    const profile_pic2 = document.querySelector(".profile_lala");
    console.log(data);
    profile_pic.src = data.user_info.profile_image ? `../../connect/api/${data.user_info.profile_image}` : `../../images/user.png`;
    profile_pic2.src = data.user_info.profile_image ? `../../connect/api/${data.user_info.profile_image}` : `../../images/user.png`;
    }).catch(e => console.log("Error : " + e));
}
    

function gotoCart() {
    const cartButton = document.querySelector('.cart');
    if (cartButton) {
        cartButton.addEventListener("click", () => {
            const userName = document.querySelector('.profile_name')?.innerText || "Guest"; 
            window.location.href = `http://localhost/Website/pages/User/cart_page.php?username=${encodeURIComponent(userName)}`;
        });
    } else {
        console.error("Cart button not found");
    }
}

async function getCartCount() {
    try {
        const userName = document.querySelector('.profile_name')?.innerText || "Guest"; 
        const response = await fetch(`http://localhost/Website/connect/api/getCartCount.php?userName=${encodeURIComponent(userName)}`, {
            method: "GET",
            headers: {
                "Content-Type": "application/json"
            }
        });

        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);

        const text = await response.text(); 

        if (!text.trim()) throw new Error("Empty response from server"); 

        const result = JSON.parse(text);
        console.log("Cart Data:", result); 

        document.querySelector('.lalalala').innerText = result.total_items ?? 0;

    } catch (error) {
        console.error("Error fetching cart data:", error);
        document.querySelector('.lalalala').innerText = "0"; 
    }
}

function gotoProfile() {
    const profile = document.querySelector(".edit_profile");

    if (profile) {
        profile.addEventListener("click", () => {
            const userId = document.querySelector(".id-customer")?.innerText.trim() || "Guest"; // Trim whitespace
            window.location.href = `http://localhost/Website/pages/User/edit_profile_info.php?userId=${encodeURIComponent(userId)}`;
        });
    } else {
        alert("Something Wrong waaka!!");
    }
}


function showCartAdd(){

    const popup = document.getElementById("pop-up-message");
    popup.classList.add("show");
    setTimeout(() => {
        popup.classList.remove("show");
    }, 2000);
}












