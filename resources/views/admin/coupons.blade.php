<x-admin-layout>
    <x-slot name="pageTitle">Coupons</x-slot>

    <div class="admin-actions">
        <button onclick="openModal('createModal')" class="btn btn--primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.5rem;">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add Coupon
        </button>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Usage</th>
                    <th>Min Purchase</th>
                    <th>Valid Period</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td><strong style="color: var(--brand); text-transform: uppercase;">{{ $coupon->code }}</strong></td>
                        <td>
                            @if($coupon->type === 'percentage')
                                <span class="admin-category-badge">Percentage</span>
                            @else
                                <span class="admin-category-badge" style="background: rgba(72, 187, 120, 0.1); color: #48bb78;">Fixed</span>
                            @endif
                        </td>
                        <td>
                            @if($coupon->type === 'percentage')
                                {{ $coupon->value }}%
                            @else
                                ${{ number_format($coupon->value, 2) }}
                            @endif
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $coupon->times_used }}</span>
                            @if($coupon->max_uses)
                                / {{ $coupon->max_uses }}
                            @else
                                / ∞
                            @endif
                        </td>
                        <td>
                            @if($coupon->minimum_purchase)
                                ${{ number_format($coupon->minimum_purchase, 2) }}
                            @else
                                <span class="admin-status-badge">None</span>
                            @endif
                        </td>
                        <td style="font-size: 0.813rem;">
                            @if($coupon->valid_from || $coupon->valid_until)
                                @if($coupon->valid_from)
                                    From {{ $coupon->valid_from->format('M d, Y') }}<br>
                                @endif
                                @if($coupon->valid_until)
                                    Until {{ $coupon->valid_until->format('M d, Y') }}
                                @endif
                            @else
                                <span class="admin-status-badge">Always</span>
                            @endif
                        </td>
                        <td>
                            @if($coupon->isValid())
                                <span class="admin-status-badge admin-status-badge--success">Active</span>
                            @elseif(!$coupon->active)
                                <span class="admin-status-badge admin-status-badge--error">Disabled</span>
                            @elseif($coupon->max_uses && $coupon->times_used >= $coupon->max_uses)
                                <span class="admin-status-badge" style="background: rgba(255, 159, 10, 0.1); color: #ff9f0a;">Limit Reached</span>
                            @elseif($coupon->valid_until && $coupon->valid_until->isPast())
                                <span class="admin-status-badge admin-status-badge--error">Expired</span>
                            @else
                                <span class="admin-status-badge">Pending</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-table-actions">
                                <button onclick="editCoupon({{ $coupon->id }})" class="admin-btn-icon" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <form action="{{ route('admin.coupons.delete', $coupon) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this coupon? Orders using this coupon will keep their discount.')">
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
                        <td colspan="8" class="admin-table-empty">No coupons found. Create your first coupon to get started!</td>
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
                <h3 class="admin-modal__title">Add Coupon</h3>
                <button onclick="closeModal('createModal')" class="admin-modal__close">&times;</button>
            </div>
            <form action="{{ route('admin.coupons.store') }}" method="POST">
                @csrf
                <div class="admin-modal__body">
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Coupon Code <span style="color: #e53e3e;">*</span></label>
                            <input type="text" name="code" class="admin-input" placeholder="e.g., WELCOME10" style="text-transform: uppercase;" required>
                            <small style="color: var(--muted); font-size: 0.813rem;">Will be converted to uppercase</small>
                        </div>
                        <div class="admin-form-group">
                            <label>Type <span style="color: #e53e3e;">*</span></label>
                            <select name="type" class="admin-input" required onchange="updateValueLabel(this, 'createValueLabel')">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount ($)</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label id="createValueLabel">Value (%) <span style="color: #e53e3e;">*</span></label>
                            <input type="number" name="value" class="admin-input" step="0.01" min="0" placeholder="10.00" required>
                        </div>
                        <div class="admin-form-group">
                            <label>Max Uses</label>
                            <input type="number" name="max_uses" class="admin-input" min="1" placeholder="Unlimited">
                            <small style="color: var(--muted); font-size: 0.813rem;">Leave empty for unlimited</small>
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Minimum Purchase ($)</label>
                        <input type="number" name="minimum_purchase" class="admin-input" step="0.01" min="0" placeholder="No minimum">
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Valid From</label>
                            <input type="datetime-local" name="valid_from" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label>Valid Until</label>
                            <input type="datetime-local" name="valid_until" class="admin-input">
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Description</label>
                        <textarea name="description" class="admin-input" rows="2" placeholder="Internal notes about this coupon"></textarea>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('createModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Create Coupon</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('editModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Edit Coupon</h3>
                <button onclick="closeModal('editModal')" class="admin-modal__close">&times;</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="admin-modal__body">
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Coupon Code <span style="color: #e53e3e;">*</span></label>
                            <input type="text" id="edit_code" name="code" class="admin-input" style="text-transform: uppercase;" required>
                        </div>
                        <div class="admin-form-group">
                            <label>Type <span style="color: #e53e3e;">*</span></label>
                            <select id="edit_type" name="type" class="admin-input" required onchange="updateValueLabel(this, 'editValueLabel')">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Amount ($)</option>
                            </select>
                        </div>
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label id="editValueLabel">Value (%) <span style="color: #e53e3e;">*</span></label>
                            <input type="number" id="edit_value" name="value" class="admin-input" step="0.01" min="0" required>
                        </div>
                        <div class="admin-form-group">
                            <label>Max Uses</label>
                            <input type="number" id="edit_max_uses" name="max_uses" class="admin-input" min="1" placeholder="Unlimited">
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Minimum Purchase ($)</label>
                        <input type="number" id="edit_minimum_purchase" name="minimum_purchase" class="admin-input" step="0.01" min="0" placeholder="No minimum">
                    </div>

                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Valid From</label>
                            <input type="datetime-local" id="edit_valid_from" name="valid_from" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label>Valid Until</label>
                            <input type="datetime-local" id="edit_valid_until" name="valid_until" class="admin-input">
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label>Description</label>
                        <textarea id="edit_description" name="description" class="admin-input" rows="2"></textarea>
                    </div>

                    <div class="admin-form-group">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" id="edit_active" name="active" value="1" style="width: auto;">
                            <span>Active</span>
                        </label>
                        <small style="color: var(--muted); font-size: 0.813rem;">Uncheck to disable this coupon</small>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('editModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Update Coupon</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const coupons = @json($coupons);

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function updateValueLabel(select, labelId) {
            const label = document.getElementById(labelId);
            if (select.value === 'percentage') {
                label.textContent = 'Value (%)';
            } else {
                label.textContent = 'Value ($)';
            }
        }

        function editCoupon(id) {
            const coupon = coupons.find(c => c.id === id);
            if (!coupon) return;

            document.getElementById('editForm').action = `/admin/coupons/${id}`;
            document.getElementById('edit_code').value = coupon.code;
            document.getElementById('edit_type').value = coupon.type;
            document.getElementById('edit_value').value = coupon.value;
            document.getElementById('edit_max_uses').value = coupon.max_uses || '';
            document.getElementById('edit_minimum_purchase').value = coupon.minimum_purchase || '';
            document.getElementById('edit_description').value = coupon.description || '';
            document.getElementById('edit_active').checked = coupon.active;

            // Update value label based on type
            updateValueLabel(document.getElementById('edit_type'), 'editValueLabel');

            // Format dates for datetime-local input
            if (coupon.valid_from) {
                const from = new Date(coupon.valid_from);
                document.getElementById('edit_valid_from').value = from.toISOString().slice(0, 16);
            } else {
                document.getElementById('edit_valid_from').value = '';
            }

            if (coupon.valid_until) {
                const until = new Date(coupon.valid_until);
                document.getElementById('edit_valid_until').value = until.toISOString().slice(0, 16);
            } else {
                document.getElementById('edit_valid_until').value = '';
            }

            openModal('editModal');
        }

        // Close modals on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal('createModal');
                closeModal('editModal');
            }
        });
    </script>

    <style>
        /* Actions */
        .admin-actions {
            margin-bottom: 2rem;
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
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5),
                        0 0 0 1px rgba(155, 92, 255, 0.2);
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

        .admin-form-group:last-child {
            margin-bottom: 0;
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
            margin-bottom: 1.5rem;
        }

        /* Custom scrollbar for modal */
        .admin-modal__content::-webkit-scrollbar {
            width: 8px;
        }

        .admin-modal__content::-webkit-scrollbar-track {
            background: var(--panel-2);
            border-radius: 4px;
        }

        .admin-modal__content::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .admin-modal__content::-webkit-scrollbar-thumb:hover {
            background: var(--brand);
        }

        @media (max-width: 640px) {
            .admin-modal {
                padding: 1rem;
            }

            .admin-modal__content {
                max-width: 100%;
            }

            .admin-form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-admin-layout>
