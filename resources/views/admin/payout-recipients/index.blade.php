<x-admin-layout>
    <x-slot name="pageTitle">Payout Recipients</x-slot>

    @if(!$isValid)
        <div class="alert alert--warning">
            <strong>Warning:</strong> Total active percentages = {{ number_format($totalPercentage, 2) }}%. Must equal 100%!
        </div>
    @endif

    <div class="admin-actions">
        <button onclick="openModal('createModal')" class="btn btn--primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.5rem;">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add Recipient
        </button>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Percentage</th>
                    <th>Stripe Account</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recipients as $recipient)
                    <tr>
                        <td>{{ $recipient->id }}</td>
                        <td>
                            <a href="{{ route('admin.payout-recipients.show', $recipient) }}" class="admin-link">
                                {{ $recipient->name }}
                            </a>
                        </td>
                        <td>{{ $recipient->email }}</td>
                        <td>
                            <span class="admin-percentage-badge">{{ number_format($recipient->percentage, 2) }}%</span>
                        </td>
                        <td>
                            <code class="admin-code">{{ Str::limit($recipient->stripe_account_id, 20) }}</code>
                        </td>
                        <td>
                            <form action="{{ route('admin.payout-recipients.toggle', $recipient) }}" method="POST" style="display: inline;">
                                @csrf
                                @if($recipient->active)
                                    <button type="submit" class="admin-status-badge admin-status-badge--success" title="Click to deactivate">
                                        Active
                                    </button>
                                @else
                                    <button type="submit" class="admin-status-badge admin-status-badge--error" title="Click to activate">
                                        Inactive
                                    </button>
                                @endif
                            </form>
                        </td>
                        <td>
                            <div class="admin-table-actions">
                                <a href="{{ route('admin.payout-recipients.show', $recipient) }}" class="admin-btn-icon" title="View History">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a>
                                <button onclick="editRecipient({{ $recipient->id }})" class="admin-btn-icon" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <form action="{{ route('admin.payout-recipients.destroy', $recipient) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this recipient?')">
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
                        <td colspan="7" class="admin-table-empty">No payout recipients found. Add one to start splitting payments.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-summary">
        <h3>Summary</h3>
        <div class="admin-summary-grid">
            <div class="admin-summary-item">
                <span class="admin-summary-label">Total Recipients:</span>
                <span class="admin-summary-value">{{ $recipients->count() }}</span>
            </div>
            <div class="admin-summary-item">
                <span class="admin-summary-label">Active Recipients:</span>
                <span class="admin-summary-value">{{ $recipients->where('active', true)->count() }}</span>
            </div>
            <div class="admin-summary-item">
                <span class="admin-summary-label">Total Active %:</span>
                <span class="admin-summary-value {{ $isValid ? 'text-success' : 'text-error' }}">
                    {{ number_format($totalPercentage, 2) }}%
                </span>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('createModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Add Payout Recipient</h3>
                <button onclick="closeModal('createModal')" class="admin-modal__close">&times;</button>
            </div>
            <form action="{{ route('admin.payout-recipients.store') }}" method="POST">
                @csrf
                <div class="admin-modal__body">
                    <div class="admin-form-group">
                        <label>Name <span class="required">*</span></label>
                        <input type="text" name="name" class="admin-input" required placeholder="e.g., John Doe">
                    </div>
                    <div class="admin-form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" class="admin-input" required placeholder="recipient@example.com">
                        <p class="admin-help">Used for notifications and contact</p>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Percentage <span class="required">*</span></label>
                            <div class="admin-input-group">
                                <input type="number" name="percentage" class="admin-input" min="0.01" max="100" step="0.01" required placeholder="30.00">
                                <span class="admin-input-addon">%</span>
                            </div>
                        </div>
                        <div class="admin-form-group">
                            <label>Stripe Account ID <span class="required">*</span></label>
                            <input type="text" name="stripe_account_id" class="admin-input admin-input--mono" required placeholder="acct_XXXXXXXXXXXX">
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label>Notes</label>
                        <textarea name="notes" class="admin-input" rows="3" placeholder="Internal notes..."></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-checkbox">
                            <input type="checkbox" name="active" value="1" checked>
                            <span>Active</span>
                        </label>
                        <p class="admin-help">Only active recipients receive payouts</p>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('createModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Create Recipient</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('editModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Edit Payout Recipient</h3>
                <button onclick="closeModal('editModal')" class="admin-modal__close">&times;</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="admin-modal__body">
                    <div class="admin-form-group">
                        <label>Name <span class="required">*</span></label>
                        <input type="text" name="name" id="edit_name" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" id="edit_email" class="admin-input" required>
                        <p class="admin-help">Used for notifications and contact</p>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Percentage <span class="required">*</span></label>
                            <div class="admin-input-group">
                                <input type="number" name="percentage" id="edit_percentage" class="admin-input" min="0.01" max="100" step="0.01" required>
                                <span class="admin-input-addon">%</span>
                            </div>
                        </div>
                        <div class="admin-form-group">
                            <label>Stripe Account ID <span class="required">*</span></label>
                            <input type="text" name="stripe_account_id" id="edit_stripe_account_id" class="admin-input admin-input--mono" required>
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label>Notes</label>
                        <textarea name="notes" id="edit_notes" class="admin-input" rows="3"></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-checkbox">
                            <input type="checkbox" name="active" id="edit_active" value="1">
                            <span>Active</span>
                        </label>
                        <p class="admin-help">Only active recipients receive payouts</p>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('editModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Update Recipient</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const recipients = @json($recipients);

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function editRecipient(id) {
            const recipient = recipients.find(r => r.id === id);
            if (!recipient) return;

            document.getElementById('editForm').action = `/admin/payout-recipients/${id}`;
            document.getElementById('edit_name').value = recipient.name;
            document.getElementById('edit_email').value = recipient.email;
            document.getElementById('edit_percentage').value = recipient.percentage;
            document.getElementById('edit_stripe_account_id').value = recipient.stripe_account_id;
            document.getElementById('edit_notes').value = recipient.notes || '';
            document.getElementById('edit_active').checked = recipient.active;

            openModal('editModal');
        }
    </script>
    @endpush

    @push('styles')
    <style>
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert--warning {
            background: rgba(255, 152, 0, 0.1);
            border: 1px solid #ff9800;
            color: #ff9800;
        }

        .admin-actions {
            margin-bottom: 2rem;
        }

        .admin-table-wrapper {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 2rem;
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
            text-decoration: none;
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

        .admin-link {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
        }

        .admin-link:hover {
            text-decoration: underline;
        }

        .admin-percentage-badge {
            background: rgba(76, 175, 80, 0.1);
            border: 1px solid #4caf50;
            color: #4caf50;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 700;
        }

        .admin-code {
            background: var(--panel-2);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.813rem;
            color: var(--muted);
        }

        .admin-status-badge {
            background: var(--panel-2);
            border: 1px solid var(--border);
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .admin-status-badge--success {
            background: rgba(76, 175, 80, 0.1);
            border-color: #4caf50;
            color: #4caf50;
        }

        .admin-status-badge--success:hover {
            background: rgba(244, 67, 54, 0.1);
            border-color: #f44336;
            color: #f44336;
        }

        .admin-status-badge--error {
            background: rgba(244, 67, 54, 0.1);
            border-color: #f44336;
            color: #f44336;
        }

        .admin-status-badge--error:hover {
            background: rgba(76, 175, 80, 0.1);
            border-color: #4caf50;
            color: #4caf50;
        }

        .admin-summary {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .admin-summary h3 {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            margin: 0 0 1rem 0;
            color: var(--text);
        }

        .admin-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .admin-summary-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .admin-summary-label {
            font-size: 0.875rem;
            color: var(--muted);
            font-weight: 500;
        }

        .admin-summary-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text);
        }

        .text-success {
            color: #4caf50 !important;
        }

        .text-error {
            color: #f44336 !important;
        }

        /* Modal Styles */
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

        .required {
            color: #f44336;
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

        .admin-input--mono {
            font-family: 'Courier New', monospace;
        }

        .admin-input-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-input-addon {
            padding: 0.75rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            font-weight: 700;
        }

        .admin-help {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: var(--muted);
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
