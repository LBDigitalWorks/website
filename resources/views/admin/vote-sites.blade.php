<x-admin-layout>
    <x-slot name="pageTitle">Vote Sites</x-slot>

    <div class="admin-actions">
        <button onclick="openModal('createModal')" class="btn btn--primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.5rem;">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add Vote Site
        </button>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>URL</th>
                    <th>Cooldown (hrs)</th>
                    <th>Reward</th>
                    <th>Sort Order</th>
                    <th>Enabled</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($voteSites as $site)
                    <tr>
                        <td>{{ $site->id }}</td>
                        <td>{{ $site->name }}</td>
                        <td><a href="{{ $site->url }}" target="_blank" class="admin-link">{{ Str::limit($site->url, 40) }}</a></td>
                        <td>{{ $site->cooldown_hours }}h</td>
                        <td>{{ $site->reward_amount ?? 'N/A' }}</td>
                        <td>{{ $site->sort_order }}</td>
                        <td>
                            @if($site->enabled)
                                <span class="admin-status-badge admin-status-badge--success">Yes</span>
                            @else
                                <span class="admin-status-badge admin-status-badge--error">No</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-table-actions">
                                <button onclick="editVoteSite({{ $site->id }})" class="admin-btn-icon" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <form action="{{ route('admin.vote-sites.delete', $site) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this vote site?')">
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
                        <td colspan="8" class="admin-table-empty">No vote sites found</td>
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
                <h3 class="admin-modal__title">Add Vote Site</h3>
                <button onclick="closeModal('createModal')" class="admin-modal__close">&times;</button>
            </div>
            <form action="{{ route('admin.vote-sites.store') }}" method="POST">
                @csrf
                <div class="admin-modal__body">
                    <div class="admin-form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Vote URL</label>
                        <input type="url" name="url" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Callback Secret</label>
                        <input type="text" name="callback_secret" class="admin-input" required>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Cooldown (hours)</label>
                            <input type="number" name="cooldown_hours" class="admin-input" min="1" value="12" required>
                        </div>
                        <div class="admin-form-group">
                            <label>Reward Amount</label>
                            <input type="number" name="reward_amount" class="admin-input" min="0">
                        </div>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" class="admin-input" value="0">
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
                    <button type="submit" class="btn btn--primary">Create Vote Site</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('editModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Edit Vote Site</h3>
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
                        <label>Vote URL</label>
                        <input type="url" name="url" id="edit_url" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Callback Secret</label>
                        <input type="text" name="callback_secret" id="edit_callback_secret" class="admin-input" required>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Cooldown (hours)</label>
                            <input type="number" name="cooldown_hours" id="edit_cooldown_hours" class="admin-input" min="1" required>
                        </div>
                        <div class="admin-form-group">
                            <label>Reward Amount</label>
                            <input type="number" name="reward_amount" id="edit_reward_amount" class="admin-input" min="0">
                        </div>
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" id="edit_sort_order" class="admin-input">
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
                    <button type="submit" class="btn btn--primary">Update Vote Site</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const voteSites = @json($voteSites);

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function editVoteSite(id) {
            const site = voteSites.find(s => s.id === id);
            if (!site) return;

            document.getElementById('editForm').action = `/admin/vote-sites/${id}`;
            document.getElementById('edit_name').value = site.name;
            document.getElementById('edit_url').value = site.url;
            document.getElementById('edit_callback_secret').value = site.callback_secret;
            document.getElementById('edit_cooldown_hours').value = site.cooldown_hours;
            document.getElementById('edit_reward_amount').value = site.reward_amount || '';
            document.getElementById('edit_sort_order').value = site.sort_order;
            document.getElementById('edit_enabled').checked = site.enabled;

            openModal('editModal');
        }
    </script>
    @endpush

    @push('styles')
    <style>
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
            padding-top: 0.5rem;
        }

        .admin-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--brand);
            cursor: pointer;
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
    @endpush
</x-admin-layout>
