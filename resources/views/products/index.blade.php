<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 20px; padding-bottom: 40px; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .table th { background-color: #343a40; color: white; }
        .total-row { background-color: #28a745 !important; color: white; font-weight: bold; }
        .total-row td { color: white !important; }
        .btn-action { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
        .loading-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.8); display: none; justify-content: center; align-items: center; z-index: 9999; }
        .alert-container { position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 350px; }
    </style>
</head>
<body>
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <div class="alert-container" id="alertContainer"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="text-center mb-4">
                    <i class="bi bi-box-seam"></i> Product Inventory Management
                </h1>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Product</h5>
                    </div>
                    <div class="card-body">
                        <form id="productForm">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="product_name" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="product_name" name="product_name" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="quantity" class="form-label">Quantity in Stock</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="price" class="form-label">Price per Item ($)</label>
                                    <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-plus-lg"></i> Add
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Product List</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity in Stock</th>
                                        <th>Price per Item</th>
                                        <th>Datetime Submitted</th>
                                        <th>Total Value</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="productsTableBody"></tbody>
                                <tfoot>
                                    <tr class="total-row">
                                        <td colspan="4" class="text-end"><strong>Sum Total:</strong></td>
                                        <td id="totalSum">$0.00</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="text-center py-5 d-none" id="emptyState">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3">No products added yet.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="edit_id">
                        <div class="mb-3">
                            <label for="edit_product_name" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="edit_product_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_quantity" class="form-label">Quantity in Stock</label>
                            <input type="number" class="form-control" id="edit_quantity" min="0" step="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_price" class="form-label">Price per Item ($)</label>
                            <input type="number" class="form-control" id="edit_price" min="0" step="0.01" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveEditBtn">Save</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this product?</p>
                    <p class="mb-0"><strong id="deleteProductName"></strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let editModal, deleteModal, deleteProductId = null;

        document.addEventListener('DOMContentLoaded', function() {
            editModal = new bootstrap.Modal(document.getElementById('editModal'));
            deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            loadProducts();
            document.getElementById('productForm').addEventListener('submit', handleFormSubmit);
            document.getElementById('saveEditBtn').addEventListener('click', handleEditSave);
            document.getElementById('confirmDeleteBtn').addEventListener('click', handleDeleteConfirm);
        });

        function showLoading() { document.getElementById('loadingOverlay').style.display = 'flex'; }
        function hideLoading() { document.getElementById('loadingOverlay').style.display = 'none'; }

        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alertContainer');
            const alertId = 'alert-' + Date.now();
            alertContainer.insertAdjacentHTML('beforeend', `
                <div class="alert alert-${type} alert-dismissible fade show" id="${alertId}" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `);
            setTimeout(() => { const el = document.getElementById(alertId); if (el) el.remove(); }, 3000);
        }

        function formatCurrency(amount) { return '$' + parseFloat(amount).toFixed(2); }

        function formatDateTime(datetime) {
            return new Date(datetime).toLocaleString('en-US', {
                year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'
            });
        }

        function loadProducts() {
            fetch('/api/products', { method: 'GET', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken } })
            .then(response => response.json())
            .then(data => { if (data.success) renderProducts(data.products, data.totalSum); })
            .catch(() => showAlert('Error loading products.', 'danger'));
        }

        function renderProducts(products, totalSum) {
            const tbody = document.getElementById('productsTableBody');
            const emptyState = document.getElementById('emptyState');
            const tableCard = tbody.closest('.card');
            
            if (products.length === 0) {
                tableCard.classList.add('d-none');
                emptyState.classList.remove('d-none');
                return;
            }
            
            tableCard.classList.remove('d-none');
            emptyState.classList.add('d-none');
            
            let html = '';
            products.forEach(product => {
                html += `<tr data-id="${product.id}">
                    <td>${escapeHtml(product.product_name)}</td>
                    <td>${product.quantity}</td>
                    <td>${formatCurrency(product.price)}</td>
                    <td>${formatDateTime(product.datetime_submitted)}</td>
                    <td><strong>${formatCurrency(product.total_value)}</strong></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary btn-action me-1" onclick="openEditModal('${product.id}', '${escapeHtml(product.product_name)}', ${product.quantity}, ${product.price})"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-sm btn-outline-danger btn-action" onclick="openDeleteModal('${product.id}', '${escapeHtml(product.product_name)}')"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>`;
            });
            
            tbody.innerHTML = html;
            document.getElementById('totalSum').textContent = formatCurrency(totalSum);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function handleFormSubmit(e) {
            e.preventDefault();
            const form = e.target;
            const formData = {
                product_name: document.getElementById('product_name').value,
                quantity: document.getElementById('quantity').value,
                price: document.getElementById('price').value
            };
            
            showLoading();
            fetch('/api/products', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showAlert('Product added successfully!', 'success');
                    form.reset();
                    renderProducts(data.products, data.totalSum);
                } else {
                    showAlert(data.message || 'Error adding product', 'danger');
                }
            })
            .catch(() => { hideLoading(); showAlert('Error adding product.', 'danger'); });
        }

        function openEditModal(id, name, quantity, price) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_product_name').value = name;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('edit_price').value = price;
            editModal.show();
        }

        function handleEditSave() {
            const id = document.getElementById('edit_id').value;
            const formData = {
                product_name: document.getElementById('edit_product_name').value,
                quantity: document.getElementById('edit_quantity').value,
                price: document.getElementById('edit_price').value
            };
            
            showLoading();
            fetch(`/api/products/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                editModal.hide();
                if (data.success) {
                    showAlert('Product updated successfully!', 'success');
                    renderProducts(data.products, data.totalSum);
                } else {
                    showAlert(data.message || 'Error updating product', 'danger');
                }
            })
            .catch(() => { hideLoading(); editModal.hide(); showAlert('Error updating product.', 'danger'); });
        }

        function openDeleteModal(id, name) {
            deleteProductId = id;
            document.getElementById('deleteProductName').textContent = name;
            deleteModal.show();
        }

        function handleDeleteConfirm() {
            if (!deleteProductId) return;
            showLoading();
            fetch(`/api/products/${deleteProductId}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                deleteModal.hide();
                if (data.success) {
                    showAlert('Product deleted successfully!', 'success');
                    renderProducts(data.products, data.totalSum);
                } else {
                    showAlert(data.message || 'Error deleting product', 'danger');
                }
                deleteProductId = null;
            })
            .catch(() => { hideLoading(); deleteModal.hide(); showAlert('Error deleting product.', 'danger'); deleteProductId = null; });
        }
    </script>
</body>
</html>
