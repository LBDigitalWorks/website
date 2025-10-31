<x-admin-layout>
    <x-slot name="pageTitle">Edit Payout Recipient</x-slot>

    <div class="admin-breadcrumb">
        <a href="{{ route('admin.payout-recipients.index') }}">Payout Recipients</a>
        <span>/</span>
        <span>{{ $payoutRecipient->name }}</span>
    </div>

    <div class="admin-form-container">
        <form action="{{ route('admin.payout-recipients.update', $payoutRecipient) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="admin-form-section">
                <h3 class="admin-form-section-title">Basic Information</h3>

                <div class="admin-form-group">
                    <label for="name">Name <span class="required">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="admin-input @error('name') admin-input--error @enderror"
                        value="{{ old('name', $payoutRecipient->name) }}"
                        required
                        placeholder="e.g., John Doe"
                    >
                    @error('name')
                        <span class="admin-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="admin-input @error('email') admin-input--error @enderror"
                        value="{{ old('email', $payoutRecipient->email) }}"
                        required
                        placeholder="recipient@example.com"
                    >
                    @error('email')
                        <span class="admin-error">{{ $message }}</span>
                    @enderror
                    <p class="admin-help">Used for notifications and contact purposes</p>
                </div>
            </div>

            <div class="admin-form-section">
                <h3 class="admin-form-section-title">Payout Configuration</h3>

                <div class="admin-form-group">
                    <label for="percentage">Payout Percentage <span class="required">*</span></label>
                    <div class="admin-input-group">
                        <input
                            type="number"
                            id="percentage"
                            name="percentage"
                            class="admin-input @error('percentage') admin-input--error @enderror"
                            value="{{ old('percentage', $payoutRecipient->percentage) }}"
                            min="0.01"
                            max="100"
                            step="0.01"
                            required
                            placeholder="30.00"
                        >
                        <span class="admin-input-addon">%</span>
                    </div>
                    @error('percentage')
                        <span class="admin-error">{{ $message }}</span>
                    @enderror
                    <p class="admin-help">Percentage of each payment this recipient will receive (e.g., 30.00 for 30%)</p>
                </div>

                <div class="admin-form-group">
                    <label for="stripe_account_id">Stripe Connect Account ID <span class="required">*</span></label>
                    <input
                        type="text"
                        id="stripe_account_id"
                        name="stripe_account_id"
                        class="admin-input admin-input--mono @error('stripe_account_id') admin-input--error @enderror"
                        value="{{ old('stripe_account_id', $payoutRecipient->stripe_account_id) }}"
                        required
                        placeholder="acct_XXXXXXXXXXXX"
                    >
                    @error('stripe_account_id')
                        <span class="admin-error">{{ $message }}</span>
                    @enderror
                    <p class="admin-help">The recipient's Stripe Connect account ID (starts with "acct_")</p>
                </div>
            </div>

            <div class="admin-form-section">
                <h3 class="admin-form-section-title">Additional Settings</h3>

                <div class="admin-form-group">
                    <label for="notes">Notes</label>
                    <textarea
                        id="notes"
                        name="notes"
                        class="admin-input @error('notes') admin-input--error @enderror"
                        rows="4"
                        placeholder="Internal notes about this recipient..."
                    >{{ old('notes', $payoutRecipient->notes) }}</textarea>
                    @error('notes')
                        <span class="admin-error">{{ $message }}</span>
                    @enderror
                    <p class="admin-help">Internal notes (not visible to recipient)</p>
                </div>

                <div class="admin-form-group">
                    <label class="admin-checkbox">
                        <input
                            type="checkbox"
                            name="active"
                            value="1"
                            {{ old('active', $payoutRecipient->active) ? 'checked' : '' }}
                        >
                        <span>Active</span>
                    </label>
                    <p class="admin-help">Only active recipients will receive payouts</p>
                </div>
            </div>

            <div class="admin-form-actions">
                <a href="{{ route('admin.payout-recipients.index') }}" class="btn btn--ghost">Cancel</a>
                <button type="submit" class="btn btn--primary">Update Recipient</button>
            </div>
        </form>
    </div>

    @push('styles')
    <style>
        .admin-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
            font-size: 0.875rem;
            color: var(--muted);
        }

        .admin-breadcrumb a {
            color: var(--brand);
            text-decoration: none;
        }

        .admin-breadcrumb a:hover {
            text-decoration: underline;
        }

        .admin-form-container {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            max-width: 800px;
        }

        .admin-form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border);
        }

        .admin-form-section:last-of-type {
            border-bottom: none;
        }

        .admin-form-section-title {
            font-family: 'Cinzel', serif;
            font-size: 1.125rem;
            margin: 0 0 1.5rem 0;
            color: var(--text);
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

        .admin-input--error {
            border-color: #f44336;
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

        .admin-error {
            display: block;
            margin-top: 0.5rem;
            color: #f44336;
            font-size: 0.875rem;
        }

        .admin-help {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: var(--muted);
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

        .admin-form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            padding-top: 2rem;
        }
    </style>
    @endpush
</x-admin-layout>
