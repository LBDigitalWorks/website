<x-admin-layout>
    <x-slot name="pageTitle">Products</x-slot>

    <div class="admin-actions">
        <button onclick="openModal('createModal')" class="btn btn--primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.5rem;">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add Product
        </button>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Sort Order</th>
                    <th>Featured</th>
                    <th>Enabled</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td><span class="admin-category-badge">{{ $product->category }}</span></td>
                        <td>${{ number_format($product->price_cents / 100, 2) }}</td>
                        <td>{{ $product->sort_order }}</td>
                        <td>
                            @if($product->featured)
                                <span class="admin-status-badge admin-status-badge--success">Yes</span>
                            @else
                                <span class="admin-status-badge">No</span>
                            @endif
                        </td>
                        <td>
                            @if($product->enabled)
                                <span class="admin-status-badge admin-status-badge--success">Yes</span>
                            @else
                                <span class="admin-status-badge admin-status-badge--error">No</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-table-actions">
                                <button onclick="editProduct({{ $product->id }})" class="admin-btn-icon" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <form action="{{ route('admin.products.delete', $product) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn-icon admin-btn-icon--danger" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="admin-table-empty">No products found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('createModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Add Product</h3>
                <button onclick="closeModal('createModal')" class="admin-modal__close">&times;</button>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf
                <div class="admin-modal__body">
                    <div class="admin-form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Description</label>
                        <textarea name="description" class="admin-input" rows="3" required></textarea>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Category</label>
                            <select name="category" class="admin-input" required>
                                <option value="cosmetics">Cosmetics</option>
                                <option value="boosts">Boosts</option>
                                <option value="utility">Utility</option>
                            </select>
                        </div>
                        <div class="admin-form-group">
                            <label>Price (cents)</label>
                            <input type="number" name="price_cents" class="admin-input" min="1" required>
                        </div>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" class="admin-input" value="0">
                        </div>
                        <div class="admin-form-group">
                            <label>Image URL</label>
                            <input type="text" name="image_url" class="admin-input">
                        </div>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label class="admin-checkbox">
                                <input type="checkbox" name="featured" value="1">
                                <span>Featured</span>
                            </label>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-checkbox">
                                <input type="checkbox" name="enabled" value="1" checked>
                                <span>Enabled</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('createModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Create Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('editModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Edit Product</h3>
                <button onclick="closeModal('editModal')" class="admin-modal__close">&times;</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="admin-modal__body">
                    <div class="admin-form-group">
                        <label>Name</label>
                        <input type="text" name="name" id="edit_name" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Description</label>
                        <textarea name="description" id="edit_description" class="admin-input" rows="3" required></textarea>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Category</label>
                            <select name="category" id="edit_category" class="admin-input" required>
                                <option value="cosmetics">Cosmetics</option>
                                <option value="boosts">Boosts</option>
                                <option value="utility">Utility</option>
                            </select>
                        </div>
                        <div class="admin-form-group">
                            <label>Price (cents)</label>
                            <input type="number" name="price_cents" id="edit_price_cents" class="admin-input" min="1" required>
                        </div>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" id="edit_sort_order" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label>Image URL</label>
                            <input type="text" name="image_url" id="edit_image_url" class="admin-input">
                        </div>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label class="admin-checkbox">
                                <input type="checkbox" name="featured" id="edit_featured" value="1">
                                <span>Featured</span>
                            </label>
                        </div>
                        <div class="admin-form-group">
                            <label class="admin-checkbox">
                                <input type="checkbox" name="enabled" id="edit_enabled" value="1">
                                <span>Enabled</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('editModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Update Product</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const products = @json($products);

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function editProduct(id) {
            const product = products.find(p => p.id === id);
            if (!product) return;

            document.getElementById('editForm').action = `/admin/products/${id}`;
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_description').value = product.description;
            document.getElementById('edit_category').value = product.category;
            document.getElementById('edit_price_cents').value = product.price_cents;
            document.getElementById('edit_sort_order').value = product.sort_order;
            document.getElementById('edit_image_url').value = product.image_url || '';
            document.getElementById('edit_featured').checked = product.featured;
            document.getElementById('edit_enabled').checked = product.enabled;

            openModal('editModal');
        }
    </script>
    @endpush

    @push('styles')
    <style>
        .admin-actions {
            margin-bottom: 2rem;
        }

        .admin-table-wrapper {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead {
            background: var(--panel-2);
        }

        .admin-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 700;
            color: var(--text);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
        }

        .admin-table td {
            padding: 1rem;
            color: var(--text);
            border-bottom: 1px solid var(--border);
        }

        .admin-table tbody tr:hover {
            background: var(--panel-2);
        }

        .admin-table-empty {
            text-align: center;
            padding: 3rem !important;
            color: var(--muted);
        }

        .admin-table-actions {
            display: flex;
            gap: 0.5rem;
        }

        .admin-btn-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .admin-btn-icon:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: white;
        }

        .admin-btn-icon--danger:hover {
            background: #f44336;
            border-color: #f44336;
        }

        .admin-category-badge {
            background: var(--panel-2);
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .admin-status-badge {
            background: var(--panel-2);
            border: 1px solid var(--border);
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .admin-status-badge--success {
            background: rgba(76, 175, 80, 0.1);
            border-color: #4caf50;
            color: #4caf50;
        }

        .admin-status-badge--error {
            background: rgba(244, 67, 54, 0.1);
            border-color: #f44336;
            color: #f44336;
        }

        /* Modal */
        .admin-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .admin-modal__overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
        }

        .admin-modal__content {
            position: relative;
            z-index: 1;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .admin-modal__header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-modal__title {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            margin: 0;
            color: var(--text);
        }

        .admin-modal__close {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            color: var(--muted);
            font-size: 1.5rem;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .admin-modal__close:hover {
            background: var(--panel-2);
            color: var(--text);
        }

        .admin-modal__body {
            padding: 1.5rem;
        }

        .admin-modal__footer {
            padding: 1.5rem;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        .admin-form-group {
            margin-bottom: 1.5rem;
        }

        .admin-form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text);
            font-size: 0.95rem;
        }

        .admin-input {
            width: 100%;
            padding: 0.75rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .admin-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(155, 92, 255, 0.1);
        }

        .admin-form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .admin-checkbox {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-weight: 500 !important;
        }

        .admin-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--brand);
            cursor: pointer;
        }
    </style>
    @endpush
</x-admin-layout>
