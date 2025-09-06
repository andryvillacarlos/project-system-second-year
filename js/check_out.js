let lala = "";
let hehe;

async function loads() {
    const nameElement = document.querySelector(".hehe");

    if (!nameElement) {
        console.error("Element with class 'hehe' not found.");
        return;
    }

    const name = nameElement.innerText.trim();

    try {
        const response = await fetch("http://localhost/Website/connect/api/load_check_out.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ name })  
        });

        const text = await response.text(); 

        try {
            const result = JSON.parse(text); 
            hehe = result;  

            lala = result.address || "";  

            const totalItems = document.querySelector('.lalalalala');
            if (totalItems) totalItems.textContent = result.total_items || 0;

            const totalPrice = document.querySelector(".prices-hehe");
            if (totalPrice) {
                totalPrice.textContent = "₱ " + (result.total_price || 0).toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });
            }

            const shippingFeeElement = document.querySelector(".shipping-fee");
            const shippingFeeValue = shippingFeeElement ? parseFloat(shippingFeeElement.textContent.replace("₱ ", "")) || 0 : 0;
            const totalPriceValue = parseFloat(result.total_price) || 0;
            const grandTotal = totalPriceValue + shippingFeeValue;

            const grandTotalElement = document.querySelector(".grand-total");
            if (grandTotalElement) {
                grandTotalElement.textContent = "₱ " + grandTotal.toLocaleString('en-US', { 
                    minimumFractionDigits: 2, 
                    maximumFractionDigits: 2 
                });
            }

            if (result.products && result.products.length > 0) {
                console.log(result.products[0].product_name);  
            }

            order();


        } catch (jsonError) {
            console.error("Invalid JSON response:", text); 
        }

    } catch (error) {
        console.error("Fetch error:", error);
    }
}

loads();  

function order() {
    const orderNow = document.querySelector(".btn-order");
    if (orderNow) {
            orderNow.addEventListener("click", () => {
                if (hehe && hehe.products) {
                            
                            const totalItems = parseInt(document.querySelector(".lalalalala").textContent) || 0;
                            const grandTotal = parseFloat(document.querySelector(".grand-total").textContent.replace("₱ ", "").replace(",", "")) || 0;
                            const products = hehe.products;
                            const address = hehe.address;
                            const name = document.querySelector(".hehe").textContent;
                            const date = new Date();
                            const day = date.getDate();
                            const month = date.getMonth() + 1;
                            const year = date.getFullYear();
                            const newDate = new Date(year, month - 1, day);
                            const deliverDate = new Date(newDate);
                            deliverDate.setDate(deliverDate.getDate() + 7); 
                         
                            const formatted = new Intl.DateTimeFormat('en-US', {
                                month: 'long',
                                day: '2-digit',
                                year: 'numeric'
                              }).format(newDate);

                            const formattedDeliverDate = new Intl.DateTimeFormat('en-US', {
                                month: 'long',
                                day: '2-digit',
                                year: 'numeric'
                              }).format(deliverDate);



                           
                               
                            if(!totalItems || !grandTotal || !products || !address || !name || !formatted){
                                alert("Your cart is empty, please add items to your cart.");
                                window.location.href = "http://localhost/Website/pages/User/user_landing_page.php";
                                return
                            }else{

                                const orderData = {
                            
                                    name: name,
                                    totalItems: totalItems,
                                    grandTotal: grandTotal,
                                    date: formatted,
                                    deliveryDate: formattedDeliverDate,
                                    products: products,
                                    address: address
                                };
    
                
                                fetch("http://localhost/Website/connect/api/orders.php", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json"
                                    },
                                    body: JSON.stringify(orderData)  
                                })
                                .then(response => response.json())  
                                .then(data => {
                                    if (data.success) {
                                            console.log("Order submitted successfully:", data);
                                            alert("Order placed successfully!");
                                            deleteCart();
                                            window.location.href = "http://localhost/Website/pages/User/user_landing_page.php";
                                    } else {
                                            console.error("Order submission failed:", data.error);
                                            alert("Failed to place order, please try again.");
                                    }
                                })
                                .catch(error => {
                                        console.error("Error submitting order:", error);
                                        alert("There was an error processing your order.");
                                });

                            }

                         
                } else {
                        console.error("Order data is missing or incomplete.");
                        alert("Unable to process the order. Please try again.");
                }
            });
    }
}



function deleteCart() {
    const name = document.querySelector(".hehe").textContent;

    fetch("http://localhost/Website/connect/api/delete.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json" 
        },

        body : JSON.stringify({name})
    })
    .then(response => response.json()) 
    .then(data => console.log(data))
    .catch(error => console.error("Error:", error));
}


