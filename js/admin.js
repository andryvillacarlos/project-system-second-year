import { getData } from "./utils/getName.js";

const dashboard = document.querySelector(".dashboard");
const orderManagement = document.querySelector(".order-management");
const productManagement = document.querySelector(".product-management");
const customerManagement = document.querySelector(".cutomer-management");


mainDashboard();

function mainDashboard() {

    document.querySelector(".content").innerHTML = `
      <h1>Dashboard</h1>
      <div class="dash">
        <div class="con">
          <div class="jaja">
            <h1 class="he">Total Sales</h1>
            <p class="total_sales totals">1000</p>
          </div>
          <div class="icon">
            <i class="fi fi-rs-benefit-porcent lalala"></i>
          </div>
        </div>
        <div class="con">
          <div class="jaja">
            <h1 class="he">Total Orders</h1>
            <p class="total_orders totals">300</p>
          </div>
          <div class="icon">
            <i class="fi fi-rs-apps-sort lele"></i>
          </div>
        </div>
        <div class="con">
          <div class="jaja">
            <h1 class="he">Total Products</h1>
            <p class="total_products totals">200</p>
          </div>
          <div class="icon">
            <i class="fi fi-rs-pending pendingh"></i>
          </div>
        </div>
        <div class="con">
          <div class="jaja">
            <h1 class="he">Total Users</h1>
            <p class="total_customers totals">10</p>
          </div>
          <div class="icon">
            <i class="fi fi-rs-review customer"></i>
          </div>
        </div>
      </div>

      <div class = "chart-con">
       

        <canvas id="myChart"></canvas>


        
      </div>
    `;
   
    loadTotal();
    loadTotalSales();
    fetchChart();
    toggleBackground("#34495e", "", "","");
 }

function loadTotal(){
    fetch("http://localhost/Website/connect/api/total.php",{method : "GET"})
    .then(response => response.json())
    .then(data => {
        if(data){
          document.querySelector(".total_orders").textContent = data.total_orders ? data.total_orders : 0;
          document.querySelector(".total_products").textContent = data.total_product ? data.total_product : 0;
          document.querySelector(".total_customers").textContent = data.total_users ? data.total_users : 0;
          }
    })
    .catch(e => console.log(e));
 }

 function loadTotalSales(){
    fetch("http://localhost/Website/connect/api/total_sales.php",{method : "GET"})
    .then(response => response.json())
    .then(data => {
      document.querySelector(".total_sales").textContent = data.total_sales ? data.total_sales : 0;
    })
    .catch(e => console.log("Error : " + e));
 }


function toggleBackground(color1, color2, color3, color4) {
  dashboard.style.backgroundColor = color1;
  orderManagement.style.backgroundColor = color2;
  productManagement.style.backgroundColor = color3;
  customerManagement.style.backgroundColor = color4;
}

function showOrderManagement() {
  document.querySelector(".content").innerHTML = `
       <div class="container my-5">
        <h2>Manage Orders</h2>
        <div class = "table-container">
        <table>
            <thead>
                <tr>
                   <th>Id</th>
                   <th>Name</th>
                   <th>Address</th>
                   <th>Items</th>
                   <th>Price</th>
                   <th>Products</th>
                   <th>Order date</th>
                   <th>Status</th>
                </tr>
            </thead>
            <tbody id="table_orders">
                <tr>
                    <td>Andry Villacarlos</td>
                    <td>₱ 73,581.00</td>
                    <td>2</td>
                    <td>Balod, Sanfernando, Cebu</td>
                    <td>
                        <ul>
                            <li>Acer Nitro V ANV15-51-53DG</li>
                            <li>Asus Vivobook Go 15 E510KA-BR289W</li>
                        </ul>
                    </td>
                    <td>Pending</td>
                </tr>
                <!-- Add more rows here as needed -->
            </tbody>
        </table>
        </div>
    </div>

  `;
  
  toggleBackground("","#34495e","","");
  loadOrderTable();

  
}

export function showProductManagement() {
  document.querySelector(".content").innerHTML = `
      <h2>Product Management</h2>
<div class="container my-3">
  <div class="d-flex flex-wrap align-items-center gap-3">

    <!-- Search Input -->
    <input type="text" id="searchHehe" class="form-control" placeholder="Search Product Name or Category..." style="flex: 1; min-width: 200px;">

    <!-- Select Dropdown -->
    <select class="form-select" id="filterSelect" style="width: 200px;">
      <option value="">Select Brand</option>
      <option value="Acer">Acer</option>
      <option value="Lenovo">Lenovo</option>
      <option value="Asus">Asus</option>
      <option value="Hp">Hp</option>
    </select>

    <!-- Product Button -->
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#productFormModal">
      <i class="fi fi-rs-multiple"></i> Product
    </button>

  </div>
</div>


      <div class="table-container-2">
      <table id="heheTable">
          <thead>
              <tr>
                  <th>Id</th>
                  <th></th>
                  <th>Model</th>
                  <th>Brand</th>
                  <th>Processor</th>
                  <th>Ram</th>
                  <th>Storage</th>
                  <th>Display</th>
                  <th>Operating System</th>
                  <th>Graphics</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Actions</th>
              </tr>
          </thead>
          <tbody id="productTable"></tbody>
      </table>
      </div>

<!-- Bootstrap Modal for Adding Product -->
<div class="modal fade" id="productFormModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <input type="hidden" id="productId">
                <div class="mb-3">
                    <label class="form-label">Image:</label>
                    <input type="file" class="form-control" id="productImage" accept="image/*">
                </div>
                <div class="mb-3">
                    <label class="form-label">Model:</label>
                    <input type="text" class="form-control" id="productModel">
                </div>
                <div class="mb-3">
                    <label class="form-label">Brand Name:</label>
                    <input type="text" class="form-control" id="productBrand">
                </div>
                <div class="mb-3">
                    <label class="form-label">Processor:</label>
                    <input type="text" class="form-control" id="productProcessor">
                </div>
                <div class="mb-3">
                    <label class="form-label">Memory:</label>
                    <input type="text" class="form-control" id="productRam">
                </div>
                <div class="mb-3">
                    <label class="form-label">Storage:</label>
                    <input type="text" class="form-control" id="productStorage">
                </div>
                  <div class="mb-3">
                    <label class="form-label">Display:</label>
                    <input type="text" class="form-control" id="productDisplay">
                </div>
                <div class="mb-3">
                    <label class="form-label">Operating System:</label>
                    <input type="text" class="form-control" id="productOperatingSystem">
                </div>
                 <div class="mb-3">
                    <label class="form-label">Graphics:</label>
                    <input type="text" class="form-control" id="productGraphics">
                </div>
                <div class="mb-3">
                    <label class="form-label">Price:</label>
                    <input type="number" class="form-control" id="productPrice">
                </div>
                <div class="mb-3">
                    <label class="form-label">Quantity:</label>
                    <input type="number" class="form-control" id="productQuantity">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btnAdd" data-bs-dismiss="modal">Add</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Modal for Editing Product -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <input type="hidden" id="editProductId">
                <div class="mb-3">
                    <label class="form-label">Image:</label>
                    <input type="file" class="form-control" id="editProductImage" accept="image/*">
                </div>
                <div class="mb-3">
                    <label class="form-label">Model:</label>
                    <input type="text" class="form-control" id="editProductModel">
                </div>
                <div class="mb-3">
                    <label class="form-label">Brand Name:</label>
                    <input type="text" class="form-control" id="editProductBrand">
                </div>
                <div class="mb-3">
                    <label class="form-label">Processor:</label>
                    <input type="text" class="form-control" id="editProductProcessor">
                </div>
                <div class="mb-3">
                    <label class="form-label">RAM:</label>
                    <input type="text" class="form-control" id="editProductRam">
                </div>
                <div class="mb-3">
                    <label class="form-label">Storage:</label>
                    <input type="text" class="form-control" id="editProductStorage">
                </div>
                <div class="mb-3">
                    <label class="form-label">Graphics:</label>
                    <input type="text" class="form-control" id="editProductGraphics">
                </div>
                <div class="mb-3">
                    <label class="form-label">Display:</label>
                    <input type="text" class="form-control" id="editProductDisplay">
                </div>
                <div class="mb-3">
                    <label class="form-label">Operating System:</label>
                    <input type="text" class="form-control" id="editProductOperatingSystem">
                </div>
                <div class="mb-3">
                    <label class="form-label">Price:</label>
                    <input type="number" class="form-control" id="editProductPrice">
                </div>
                <div class="mb-3">
                    <label class="form-label">Quantity:</label>
                    <input type="number" class="form-control" id="editProductQuantity">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btnSaveEdit" data-bs-dismiss="modal">Save Changes</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
  `;

  toggleBackground("","","#34495e","");
}



document.addEventListener("click", async function (event) {
  
  if (event.target.classList.contains("btnSaveEdit")) {
      event.preventDefault();
      

      const fileInput = document.getElementById("editProductImage");
      const file = fileInput.files[0];  

      const formData = new FormData();

      formData.append("product_id", document.getElementById("editProductId").value);
      formData.append("product", document.getElementById("editProductModel").value);
      formData.append("brand_name", document.getElementById("editProductBrand").value);
      formData.append("processor", document.getElementById("editProductProcessor").value);
      formData.append("ram", document.getElementById("editProductRam").value);
      formData.append("storage", document.getElementById("editProductStorage").value);
      formData.append("price", parseFloat(document.getElementById("editProductPrice").value));
      formData.append("quantity", parseInt(document.getElementById("editProductQuantity").value, 10));
      formData.append("graphics", document.getElementById("editProductGraphics").value);
      formData.append("display", document.getElementById("editProductDisplay").value);
      formData.append("opSystem", document.getElementById("editProductOperatingSystem").value);

      if (file) {
          formData.append("productImage", file);
      }

      try {
          const response = await fetch("http://localhost/Website/connect/edit_product.php", {
              method: "POST",
              body: formData,  
          });

          const result = await response.json();

             
          if (result.status) {
              alert("Product updated successfully!");
              fetching(); 
          }
          
      } catch (error) {
          console.error("Error updating product:", error);
          alert("An error occurred while updating the product.");
      }
  }
});





dashboard.addEventListener('click', () => {
  mainDashboard();
})

orderManagement.addEventListener('click', () => {
  showOrderManagement();
})


  let isFetching = false;

  async function handleProductManagementClick() {
        if (isFetching) return; 
        isFetching = true;
        showProductManagement();
        await fetching();
        isFetching = false;
  }


  productManagement.removeEventListener("click", handleProductManagementClick);
  productManagement.addEventListener("click", handleProductManagementClick);



  export async function fetching() {
 
    document.getElementById("productTable").innerHTML = "<tr><td colspan='10'>Loading...</td></tr>";

    try {
        const response = await fetch("http://localhost/Website/connect/api/load_product.php", { method: "GET" });
        if (!response.ok) throw new Error("Error fetching products");

        const data = await response.json();
        console.log(data);
        let tableRows = data.status === "success" && Array.isArray(data.products) 
            ? data.products.map(product => `
                <tr data-id="${product.id}" data-name="${product.name}">
                    <td>${product.id}</td>
                    <td><img src="../../connect/${product.image}" width="50"></td>
                    <td>${product.name}</td>
                    <td>${product.brand}</td>
                    <td>${product.processor}</td>
                    <td>${product.ram}</td>
                    <td>${product.storage}</td>
                    <td>${product.display}</td>
                    <td>${product.opSystem}</td>
                    <td>${product.graphics}</td>
                    <td>₱${product.price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                    <td>${product.quantity}</td>
                    <td>
                    <div class="d-flex gap-2">
                   <button class="edit-btn btn btn-primary btn-sm">Edit</button>
                   <button class="delete-btn btn btn-danger btn-sm">Delete</button>
                   </div>
                    </td>
                </tr>
            `).join("")
            : `<tr><td colspan="10">No products found</td></tr>`;

        document.getElementById("productTable").innerHTML = tableRows;
        attachDeleteListeners();
        attachEditListeners();
     
    } catch (error) {
        console.error("Error fetching products:", error);
        document.getElementById("productTable").innerHTML = "<tr><td colspan='10'>Failed to load products.</td></tr>";
    }
  }

function attachDeleteListeners() {
    document.querySelectorAll(".delete-btn").forEach(button => {
      button.addEventListener("click", async function () {
        const productId = this.closest("tr").getAttribute("data-id");
        const productName = this.closest("tr").getAttribute("data-name");
        const lala = confirm(`Are you sure you want to delete ${productName}?`);
        if(lala){
        try {
          const response = await fetch(`http://localhost/Website/connect/delete.php?delete_id=${productId}`, { method: "GET" });
          const data = await response.text();

          if (data.trim() === "success") {
          
            await fetching(); 
          } else {
            alert("Failed to delete product.");
          }
        } catch (error) {
       
          alert("An error occurred while deleting the product.");
        }
      }
      });
    });
  }




  function attachEditListeners() {
    document.querySelectorAll(".edit-btn").forEach(button => {
      button.addEventListener("click", function () {
        const row = this.closest("tr");
  
        const productId = row.getAttribute("data-id");
  
   
        const cells = row.querySelectorAll("td");
  
        const imageSrc = cells[1].querySelector("img").getAttribute("src"); // If you want to show preview
        const model = cells[2].textContent;
        const brand = cells[3].textContent;
        const processor = cells[4].textContent;
        const ram = cells[5].textContent;
        const storage = cells[6].textContent;
        const display = cells[7].textContent;
        const opSystem = cells[8].textContent;
        const graphics = cells[9].textContent;
        const price = cells[10].textContent.replace("₱", "").replace(/,/g, "").trim();
        const quantity = cells[11].textContent.trim();
  
        document.getElementById("editProductId").value = productId;
        document.getElementById("editProductModel").value = model;
        document.getElementById("editProductBrand").value = brand;
        document.getElementById("editProductProcessor").value = processor;
        document.getElementById("editProductRam").value = ram;
        document.getElementById("editProductStorage").value = storage;
        document.getElementById("editProductPrice").value = price;
        document.getElementById("editProductQuantity").value = quantity;
        document.getElementById("editProductGraphics").value = graphics;
        document.getElementById("editProductDisplay").value = display;
        document.getElementById("editProductOperatingSystem").value = opSystem;
       
        document.getElementById("editProductImage").value = "";
  
        
        const modal = new bootstrap.Modal(document.getElementById("editProductModal"));
        modal.show();
      });
    });
  }




document.addEventListener("click", async function (event) {
    if (event.target.classList.contains("btnAdd")) {
        

            const fileInput = document.getElementById("productImage"); 
            const file = fileInput.files[0];
            const graphics = document.getElementById("productGraphics");
            const graphicsValue = graphics.value ? graphics.value : "None";
            const display = document.getElementById("productDisplay").value;
            const opSystem = document.getElementById("productOperatingSystem").value;
            const model = document.getElementById("productModel").value;
            const brand = document.getElementById("productBrand").value;
            const processor = document.getElementById("productProcessor").value;
            const ram = document.getElementById("productRam").value;
            const storage = document.getElementById("productStorage").value;
            const price = document.getElementById("productPrice").value;
            const quantity = document.getElementById("productQuantity").value;

            if(!file || !model || !brand || !processor || !ram || !storage || !price || !quantity) {
                alert("Please fill all the fields.");
                return;
            }
            const formData = new FormData();

            formData.append("graphics", graphicsValue);
            formData.append("display",display);
            formData.append("opSystem",opSystem);
            formData.append("productImage", file);
            formData.append("product", model);
            formData.append("brand_name", brand);
            formData.append("processor", processor);
            formData.append("ram", ram);
            formData.append("storage", storage);
            formData.append("price", price);
            formData.append("quantity", quantity);

            const server = "http://localhost/Website/connect/add_product.php";

            fetch(server, {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                 if(data){
                  fetching();
                 }
          
            })
            .catch(error => console.error("Error adding product:", error));
    }
  });


 function filterTable() {
      
      let input = document.getElementById("searchHehe");
      let filter = input.value.toLowerCase();
      let table = document.getElementById("heheTable");
      let tr = table.getElementsByTagName("tr");


      for (let i = 1; i < tr.length; i++) { 
          let td = tr[i].getElementsByTagName("td");
          let rowMatch = false;

          for (let j = 0; j < td.length; j++) {
              if (td[j]) {
                  let textValue = td[j].textContent || td[j].innerText;
                  if (textValue.toLowerCase().indexOf(filter) > -1) {
                      rowMatch = true;
                      break; 
                  }
              }
          }
          

          tr[i].style.display = rowMatch ? "" : "none";

      }

      
  }



  document.querySelector(".content").addEventListener("input", (event) => {
    if (event.target.id === "searchHehe") {
        filterTable(); 
    }
  });

  document.querySelector(".content").addEventListener("change", (event) => {
    if(event.target.id === "filterSelect"){
      filterProduct();
    }
  });



  export function editProduct(product) {
    
    document.getElementById('editProductId').value = product.id;

    document.getElementById('editProductModel').value = product.name;
    document.getElementById('editProductBrand').value = product.brand;
    document.getElementById('editProductProcessor').value = product.processor;
    document.getElementById('editProductRam').value = product.ram;
    document.getElementById('editProductStorage').value = product.storage;
    document.getElementById('editProductPrice').value = product.price;
    document.getElementById('editProductQuantity').value = product.quantity;

    var editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
    editModal.show();
}


function loadOrderTable() {
  const tableBody = document.getElementById("table_orders");
  let tableContent = "";

  fetch("http://localhost/Website/connect/api/load_orders_table.php", {
      method: "GET",
      headers: {
          "Content-Type": "application/json"
      }
  })
  .then(response => response.json())
  .then(data => {
      if (data.status) {
          data.data.forEach(order => {
              const products = JSON.parse(order.products);
              let productDetails = products.map(product => `<div>${product.product_name}</div>`).join(""); // Display multiple products correctly

            
              let statusSelect = `
                  <select class="status-select" data-order-id="${order.order_id}" data-original-status="${order.status}">
                      <option value="Pending" ${order.status === 'Pending' ? 'selected' : ''}>Pending</option>
                      <option value="Shipped" ${order.status === 'Shipped' ? 'selected' : ''}>Shipped</option>
                      <option value="Delivered" ${order.status === 'Delivered' ? 'selected' : ''}>Delivered</option>
                      <option value="Canceled" ${order.status === 'Cancel' ? 'selected' : ''}>Canceled</option>
                  </select>
              `;

              tableContent += `
                  <tr>
                      <td>${order.order_id}</td>
                      <td>${order.customer_name}</td>
                      <td>${order.address}</td>
                      <td>${order.total_items}</td>
                      <td>₱${Number(order.total_price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                      <td>${productDetails}</td>
                      <td>${order.order_date}</td>
                      <td>${statusSelect}</td> <!-- Added select element for status -->
                  </tr>
              `;
          });

          tableBody.innerHTML = tableContent ? tableContent : "<td colspan='8'> No orders yet </td>"; // Update colspan for the row to span all columns

      } else {
          console.error("Error loading orders:", data.message || "Unknown error");
      }
  })
  .catch(error => console.error("Fetch error:", error));
}

document.addEventListener('change', function(event) {
  if (event.target.classList.contains('status-select')) {
      const newStatus = event.target.value;
      const orderId = event.target.getAttribute('data-order-id');
      const originalStatus = event.target.getAttribute('data-original-status');
      const date = new Date();

      const months = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
      ];

      const month = months[date.getMonth()];
      const day = date.getDate();
      const year = date.getFullYear();

      const formatted = `${month}, ${day}, ${year}`;


    
      const userConfirmed = confirm(`Do you want to change the status of Order ID ${orderId} to ${newStatus}?`);

      if (!userConfirmed) {
         
          event.target.value = originalStatus;
          return; 
      }

      
     fetch("http://localhost/Website/connect/api/update_order_status.php", {
          method: "POST",
          headers: {
              "Content-Type": "application/json"
          },
          body: JSON.stringify({ order_id: orderId, status: newStatus,formatted})
      })
      .then(response => response.json())
      .then(data => {
          if (data.status) {
              console.log('Order status updated successfully');
          } else {
              console.error('Error updating order status:', data.message);
          }
      })
      .catch(error => console.error('Fetch error:', error));
  }
});


document.querySelector(".logout").addEventListener("click", () => {
  const loader = document.querySelector('.loader');

  loader.style.display = "block";

  setTimeout(() => {
    loader.style.display = "none";
    window.location.href = "http://localhost/Website/index.php";
  },2000);
 
});

function filterProduct(){
  const filterSelect = document.getElementById("filterSelect");
  const table = document.getElementById("heheTable");
  const rows = table.querySelectorAll("tbody tr");

  filterSelect.addEventListener("change", () => {
    const selectedBrand = filterSelect.value.toLowerCase();

    rows.forEach(row => {
      const brandCell = row.cells[3]; 

      if (!brandCell) return;

      const brandText = brandCell.textContent.toLowerCase();

      const matches = selectedBrand === "" || brandText.includes(selectedBrand);
      row.style.display = matches ? "" : "none";
    });
  });
}




function fetchChart(){

  const ctx = document.getElementById('myChart');

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
      datasets: [{
        label: 'Total Sales',
        data: [300, 105, 187, 190, 276, 400, 277, 187, 402, 124, 302, 156],
        backgroundColor: 'rgba(54, 162, 235, 0.6)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          min: 100,
          max : 500,
          ticks: {
            stepSize: 100
          } 
        }
      }
    }
  });
}


function loadUserTable() {
  fetch("http://localhost/Website/connect/api/load_user_table.php", {
    method: "GET",
    headers: {
      "Content-Type": "application/json"
    }
  })
    .then(response => response.json())
    .then(data => {
      if (data && data.data && Array.isArray(data.data)) {
        let userDataInfo = '';
        
        data.data.forEach(userData => {
          userDataInfo += `
            <tr>
              <td>${userData.id}</td>
              <td>${userData.firstname + " " + userData.lastname}</td>
              <td>${userData.date_of_birth}</td>
              <td>${userData.gender}</td>
              <td>${userData.address}</td>
              <td>${userData.email}</td>
             
              
            </tr>
          `;
        });

        document.getElementById("user_info_body").innerHTML = userDataInfo || "<tr><td colspan='3'>No data found</td></tr>";
      }
    })
    .catch(error => {
      console.error("Error loading user data:", error);
      document.getElementById("user_info_body").innerHTML = "<tr><td colspan='3'>Failed to load data</td></tr>";
    });
}


function loadCustomerData(){
  document.querySelector('.content').innerHTML = 

  ` 
  <h3>List of All Users</h3>
  
  <div class = "table-con">
        <table>

        <thead>
          
          <th>Id</th>
          <th>Name</th>
          <th>Date of Birth</th>
          <th>Gender</th>
          <th>Address</th>
          <th>Email</th>
         
         
        </thead>

        <tbody id = "user_info_body">

        </tbody>

        </table>
    `

    loadUserTable();
    
}

customerManagement.addEventListener('click', () => {
  loadCustomerData();
  toggleBackground("","","","#34495e");
})



