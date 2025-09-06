function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}


goToCheckOut();

document.querySelector(".btn-back").addEventListener("click",() => {
    window.location.href = "http://localhost/Website/pages/User/user_landing_page.php";
})

function loadCart() {
    const name = getQueryParam("username") || "Guest"; 

    if (!name) {
        console.error("User name not found in URL");
        return;
    }

    fetch(`http://localhost/Website/connect/api/loadCart.php?name=${encodeURIComponent(name)}`, {
        method: "GET",
        headers: {
            "Content-Type": "application/json"
        }
    })
    .then(response => response.json())
    .then(data => {
        if (!data.cart || !Array.isArray(data.cart)) {
            console.error("Invalid API response format", data);
            return;
        }
        console.log("Cart Data:", data);

        const lala = document.querySelector('.lala');
        let datos = "";
        let totalPrice = 0;

        data.cart.forEach(item => {
            totalPrice += parseFloat(item.price);
            datos += `
                <div class="cart-item d-flex align-items-center p-3 mb-3 border rounded bg-white shadow-sm" data-id="${item.cart_id}">
                    <img src="${item.product_image}" alt="${item.product_name}" class="cart-img me-3 rounded">
                    <div class="cart-details flex-grow-1">
                        <p class="mb-1 fw-bold">${item.product_name}</p>
                        <p class="mb-1 text-muted">Quantity: <span class="quantity-he">${item.quantity}</span></p>
                        <p class="mb-1 text-danger">Price: ₱${Number(item.price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</p>
                    </div>
                    <button class="btn btn-danger btn-sm btn-remove">Remove</button>
                </div>`;
        });

        lala.innerHTML = datos || "<p>No products in cart</p>";
        document.querySelector('.total').innerText = `Total: ₱${totalPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    })
    .catch(error => console.error("Error loading cart:", error));
}

document.addEventListener("DOMContentLoaded",() => {
    loadCart();

    document.body.addEventListener('click' , async (event) => {
        if(event.target.classList.contains('btn-remove')){
            const product = event.target.closest('.cart-item');
            if (!product) {
            console.log("lala");
            return;
            }


            const cartId = product.getAttribute("data-id");
          

            removeItem(cartId);


        }
    })
});


function removeItem(productId) {
    const name = getQueryParam("username") || "Guest"; 
    console.log(productId);
    console.log(name);

    if (!name) {
        console.error("User name not found in URL");
        return;
    }

    fetch(`http://localhost/Website/connect/api/removeCart.php`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ product_id: productId, username: name }) 
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success" ) {
            console.log(`Item ${productId} removed successfully`);
            
          
            document.querySelector(`.cart-item[data-id="${productId}"]`).remove();
            recalculateTotal();
        } else {
            console.error("Failed to remove item:", data.message);
        }
    })
    .catch(error => console.error("Error removing item:", error));
}

function recalculateTotal() {
    let totalPrice = 0;
    
    document.querySelectorAll(".cart-item").forEach(item => {
        const priceElement = item.querySelector(".text-danger"); 
        if (priceElement) {
            const priceText = priceElement.innerText.replace(/[^0-9.]/g, ""); 
            const price = parseFloat(priceText);
            totalPrice += isNaN(price) ? 0 : price; 
        }
    });

    document.querySelector('.total').innerText = `Total: ₱ ${totalPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}


function goToCheckOut(){
    const checkOutButton = document.querySelector('.btn-checkout');
    if (checkOutButton) {
        checkOutButton.addEventListener("click", () => {
            const userName = document.querySelector('.name')?.innerText || "Guest"; 
            
            window.location.href = `http://localhost/Website/pages/User/checkout.php?username=${encodeURIComponent(userName)}`;
        });
    } else {
        console.error("Cart button not found");
    }

}




