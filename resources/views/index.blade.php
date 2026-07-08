<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products Form - Coalition Technology</title>
    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card mb-5">
            <div class="card-header">
                <h3>Submit Product</h3>
            </div>
            <div class="card-body">
                <form id="productForm">

                    <input type="hidden" id="proudctId" />

                    <div class="mb-3">
                        <label>Product Name</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Quantity in Stock</label>
                        <input type="number" id="quantity" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Price per Item</label>
                        <input type="number" step="0.01" id="price" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>

        <h3>Submitted Products</h3>
        <table class="table table-striped table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Product name</th>
                    <th>Quantity in stock</th>
                    <th>Price per item</th>
                    <th>Datetime submitted</th>
                    <th>Total value number</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="productTableBody">
                <!-- Data will be here via AJAX -->
            </tbody>
            <tfoot>
                <tr class="table-info">
                    <th colspan="4" class="text-end">Sum Total:</th>
                    <th id="sumTotal">0</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script -->
    <script>
        const form = document.getElementById('productForm');
        const tbody = document.getElementById('productTableBody');
        const sumTotalEl = document.getElementById('sumTotal');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Fetch products and update the table
        const loadProducts = async () => {
            const res = await fetch('/products');
            const products = await res.json();
            
            tbody.innerHTML = '';
            let sumTotal = 0;

            products.forEach(p => {
                const totalValue = p.quantity * p.price;
                sumTotal += totalValue;

                tbody.innerHTML += `
                    <tr>
                        <td>${p.name}</td>
                        <td>${p.quantity}</td>
                        <td>$${parseFloat(p.price).toFixed(2)}</td>
                        <td>${p.datetime}</td>
                        <td>$${totalValue.toFixed(2)}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editProduct('${p.id}', '${p.name}', ${p.quantity}, ${p.price})">Edit</button>
                        </td>
                    </tr>
                `;
            });
            
            sumTotalEl.innerText = '$' + sumTotal.toFixed(2);
        };

        // Handle form submit
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                name: document.getElementById('name').value,
                quantity: document.getElementById('quantity').value,
                price: document.getElementById('price').value
            };

            await fetch('/products', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });

            form.reset(); // Clear the form
            loadProducts(); // Refresh the table
        });

        // Load products to init
        loadProducts();
    </script>

</body>
</html>