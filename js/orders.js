function loadOrders() {
    const urlParams = new URLSearchParams(window.location.search);
    const customerName = urlParams.get('customerName');
    
  
    fetch(`http://localhost/Website/connect/api/load_user_orders.php?customer_name=${encodeURIComponent(customerName)}`, {
        method: "GET",
        headers: {
            "Content-Type": "application/json"
        }
    })
    .then(response => response.json())
    .then(data => {

        if (data.status === 'Success' && data.orders.length > 0) {
            displayOrders(data.orders); 
        } else {
            
            document.getElementById("orders-container").innerHTML = "<p>No orders found for this customer.</p>";
        }
    })
    .catch(e => {
        console.log("Error: " + e);
        document.getElementById("orders-container").innerHTML = "<p>An error occurred while loading orders.</p>";
    });
}
function displayOrders(orders) {
    const ordersContainer = document.getElementById("orders-container");
    ordersContainer.innerHTML = ""; 

  
    orders.sort((a, b) => new Date(b.order_date) - new Date(a.order_date));
     

    orders.forEach(order => {
        const orderDiv = document.createElement("div");
        orderDiv.classList.add("order-card", "card", "shadow-sm", "mb-4");
    
        let totalPrice = parseFloat(order.total_price);
        let formattedPrice = totalPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    
        let orderDate = new Date(order.order_date);
        let deliveryDate = new Date(order.delivery_date);
        let formattedDate = orderDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: '2-digit'
        }).replace(' ', ', ');
        let formattedDeliveryDate = deliveryDate.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: '2-digit'
        }).replace(' ', ', ');
    
        orderDiv.innerHTML = `
            <div class="card-body">
                <p class="order-date"><strong>Order Date:</strong> ${formattedDate}</p>
                 <p class="order-date"><strong>Expected Delivery Date:</strong> ${formattedDeliveryDate}</p>
                <p class="order-status">
                    <strong>Status:</strong> 
                    <span class="badge ${order.status === 'Delivered' ? 'bg-success' : 'bg-warning'}">${order.status}</span>
                </p>
                <p class="order-summary"><strong>Address:</strong> ${order.address}</p>
                <p class="order-summary"><strong>Total Items:</strong> ${order.total_items}</p>
                <p class="order-summary"><strong>Total Price:</strong> ₱${formattedPrice}</p>
    
                <h6>Products:</h6>
                <ul class="list-group">
                    ${JSON.parse(order.products).map(product => `
                        <li class="list-group-item d-flex align-items-center">
                            <img class="product-image" src="${product.product_image}" alt="${product.product_name}">
                            <span>${product.product_name}</span>
                        </li>
                    `).join('')}
                </ul>
            </div>
           <div class="card-footer text-center">
    ${order.status !== 'Delivered' && order.status !== 'Cancel' ? 
        `<button class="btn cancel-btn" data-order-id="${order.order_id}">Cancel Order</button>` 
        : 
        `${order.status === 'Cancel' ? '<span>Canceled</span>' : '<span class="text-muted">Order Delivered</span>'}`
    }
</div>

        `;
    
        ordersContainer.appendChild(orderDiv);
    });

    attachCancelListeners();
}


function attachCancelListeners() {
    document.querySelectorAll(".cancel-btn").forEach(button => {
        button.addEventListener("click", async function () {
            const orderId = this.getAttribute("data-order-id"); 

            try {
                const response = await fetch(`http://localhost/Website/connect/api/cancel_order.php?order_id=${orderId}`, { method: "GET" });
                const data = await response.json();

                if (data.status === "Success") {
                    alert("Order successfully canceled.");
                    loadOrders(); 
                } else {
                    alert("Failed to cancel order.");
                }
            } catch (error) {
                console.error("Error:", error);
                alert("An error occurred while canceling the order.");
            }
        });
    });
}

loadOrders();

document.querySelector('.btn-back').addEventListener("click", () => {
  window.location.href = "http://localhost/Website/pages/User/user_landing_page.php";
});
