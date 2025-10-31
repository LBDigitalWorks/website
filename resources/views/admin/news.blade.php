<x-admin-layout>
    <x-slot name="pageTitle">News Management</x-slot>

    <div class="admin-actions">
        <button onclick="openModal('createModal')" class="btn btn--primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.5rem;">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Add News Article
        </button>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Sort Order</th>
                    <th>Published</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($news as $article)
                    <tr>
                        <td>{{ $article->id }}</td>
                        <td>{{ Str::limit($article->title, 50) }}</td>
                        <td>{{ $article->author }}</td>
                        <td>{{ $article->sort_order }}</td>
                        <td>
                            @if($article->published)
                                <span class="admin-status-badge admin-status-badge--success">Yes</span>
                            @else
                                <span class="admin-status-badge admin-status-badge--error">No</span>
                            @endif
                        </td>
                        <td>{{ $article->created_at ? $article->created_at->format('M d, Y') : 'N/A' }}</td>
                        <td>
                            <div class="admin-table-actions">
                                <button onclick="editNews({{ $article->id }})" class="admin-btn-icon" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <form action="{{ route('admin.news.delete', $article) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this news article?')">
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
                        <td colspan="7" class="admin-table-empty">No news articles found</td>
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
                <h3 class="admin-modal__title">Add News Article</h3>
                <button onclick="closeModal('createModal')" class="admin-modal__close">&times;</button>
            </div>
            <form action="{{ route('admin.news.store') }}" method="POST">
                @csrf
                <div class="admin-modal__body">
                    <div class="admin-form-group">
                        <label>Title</label>
                        <input type="text" name="title" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Content</label>
                        <textarea name="content" class="admin-textarea" rows="6" required></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label>Image URL</label>
                        <input type="text" name="image_url" class="admin-input" placeholder="https://example.com/image.jpg">
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Author</label>
                            <input type="text" name="author" class="admin-input" value="Admin">
                        </div>
                        <div class="admin-form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" class="admin-input" value="0">
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-checkbox">
                            <input type="checkbox" name="published" value="1" checked>
                            <span>Published</span>
                        </label>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('createModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Create Article</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="admin-modal" style="display:none;">
        <div class="admin-modal__overlay" onclick="closeModal('editModal')"></div>
        <div class="admin-modal__content">
            <div class="admin-modal__header">
                <h3 class="admin-modal__title">Edit News Article</h3>
                <button onclick="closeModal('editModal')" class="admin-modal__close">&times;</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="admin-modal__body">
                    <div class="admin-form-group">
                        <label>Title</label>
                        <input type="text" name="title" id="edit_title" class="admin-input" required>
                    </div>
                    <div class="admin-form-group">
                        <label>Content</label>
                        <textarea name="content" id="edit_content" class="admin-textarea" rows="6" required></textarea>
                    </div>
                    <div class="admin-form-group">
                        <label>Image URL</label>
                        <input type="text" name="image_url" id="edit_image_url" class="admin-input">
                    </div>
                    <div class="admin-form-row">
                        <div class="admin-form-group">
                            <label>Author</label>
                            <input type="text" name="author" id="edit_author" class="admin-input">
                        </div>
                        <div class="admin-form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" id="edit_sort_order" class="admin-input">
                        </div>
                    </div>
                    <div class="admin-form-group">
                        <label class="admin-checkbox">
                            <input type="checkbox" name="published" id="edit_published" value="1">
                            <span>Published</span>
                        </label>
                    </div>
                </div>
                <div class="admin-modal__footer">
                    <button type="button" onclick="closeModal('editModal')" class="btn btn--ghost">Cancel</button>
                    <button type="submit" class="btn btn--primary">Update Article</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const news = @json($news);

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        function editNews(id) {
            const article = news.find(n => n.id === id);
            if (!article) return;

            document.getElementById('editForm').action = `/admin/news/${id}`;
            document.getElementById('edit_title').value = article.title;
            document.getElementById('edit_content').value = article.content;
            document.getElementById('edit_image_url').value = article.image_url || '';
            document.getElementById('edit_author').value = article.author;
            document.getElementById('edit_sort_order').value = article.sort_order;
            document.getElementById('edit_published').checked = article.published;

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
            max-width: 700px;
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

        .admin-input,
        .admin-textarea {
            width: 100%;
            padding: 0.75rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 0.95rem;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .admin-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .admin-input:focus,
        .admin-textarea:focus {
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
