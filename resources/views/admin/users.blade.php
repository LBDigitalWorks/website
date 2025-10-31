<x-admin-layout>
    <x-slot name="pageTitle">Users</x-slot>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Admin</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>#{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->is_admin)
                                <span class="admin-status-badge admin-status-badge--success">Yes</span>
                            @else
                                <span class="admin-status-badge admin-status-badge--error">No</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</td>
                        <td>
                            <div class="admin-table-actions">
                                <button onclick="editUser({{ $user->id }})" class="admin-btn-icon" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.delete', $user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-icon admin-btn-icon--danger" title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="admin-table-empty">No users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="admin-pagination">
            {{ $users->links() }}
        </div>
    @endif

    <!-- Edit Modal -->
    <div id="editModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('editModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Edit User</h3>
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
                        <label>Email</label>
                        <input type="email" name="email" id="edit_email" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-checkbox">
                            <input type="checkbox" name="is_admin" id="edit_is_admin" value="1">
                            <span>Administrator</span>
                        </label>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('editModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Update User</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const users = @json($users->items());

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function editUser(id) {
            const user = users.find(u => u.id === id);
            if (!user) return;

            document.getElementById('editForm').action = `/admin/users/${id}`;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_is_admin').checked = user.is_admin;

            openModal('editModal');
        }
    </script>
    @endpush

    @push('styles')
    <style>
        .admin-pagination {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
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
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.05), transparent);
        }

        .admin-modal__title {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            margin: 0;
            color: var(--text);
        }

        .admin-modal__close {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--panel-2);
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 1.5rem;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .admin-modal__close:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: white;
            transform: rotate(90deg);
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
            background: linear-gradient(135deg, transparent, rgba(155, 92, 255, 0.02));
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
        }
    </style>
    @endpush
</x-admin-layout>
