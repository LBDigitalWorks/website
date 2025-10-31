<x-app-layout>
    <section class="section">
        <div class="container">
            <!-- Welcome Header -->
            <div class="dashboard-header">
                <div>
                    <h1 class="h2">Welcome back, <span class="accent">{{ Auth::user()->name }}</span></h1>
                    <p class="muted">Manage your account and view your game statistics</p>
                </div>
                <div class="dashboard-header__actions">
                    <a href="{{ url('/store') }}" class="btn btn--primary">Visit Store</a>
                    <a href="{{ url('/vote') }}" class="btn btn--ghost">Vote Now</a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn--danger" style="margin: 0; padding: 0.75rem 1.5rem; font-size: 1rem; line-height: 1.5; height: auto; border: none; cursor: pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 0.25rem; vertical-align: middle;">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card__icon stat-card__icon--primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <div class="stat-card__content">
                        <div class="stat-card__label">Total Playtime</div>
                        <div class="stat-card__value">-</div>
                        <div class="stat-card__subtext">Coming soon</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon stat-card__icon--success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="stat-card__content">
                        <div class="stat-card__label">Total Votes</div>
                        <div class="stat-card__value">{{ Auth::user()->votes()->count() ?? 0 }}</div>
                        <div class="stat-card__subtext">Keep voting for rewards!</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon stat-card__icon--warning">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path>
                            <path d="M12 18V6"></path>
                        </svg>
                    </div>
                    <div class="stat-card__content">
                        <div class="stat-card__label">Store Purchases</div>
                        <div class="stat-card__value">0</div>
                        <div class="stat-card__subtext">No purchases yet</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card__icon stat-card__icon--info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="stat-card__content">
                        <div class="stat-card__label">Account Status</div>
                        <div class="stat-card__value">Active</div>
                        <div class="stat-card__subtext">Member since {{ Auth::user()->created_at->format('M Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            <div class="dashboard-panel" style="margin-bottom: 2rem;">
                <div class="dashboard-panel__header">
                    <h3 class="h4">Account Information</h3>
                </div>
                <div class="dashboard-panel__body">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-item__label">Email</div>
                            <div class="info-item__value">{{ Auth::user()->email }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item__label">Username</div>
                            <div class="info-item__value">{{ Auth::user()->name }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item__label">Joined</div>
                            <div class="info-item__value">{{ Auth::user()->created_at->format('F d, Y') }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item__label">Email Verified</div>
                            <div class="info-item__value">
                                @if(Auth::user()->email_verified_at)
                                    <span style="color: #4caf50;">✓ Verified</span>
                                @else
                                    <span style="color: #ff9800;">⚠ Not Verified</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Character Linking Section -->
            <div class="dashboard-panel" style="margin-bottom: 2rem;">
                <div class="dashboard-panel__header">
                    <h3 class="h4">Link Your Character</h3>
                </div>
                <div class="dashboard-panel__body dashboard-panel__body--centered">
                    <p class="muted" style="margin-bottom: 1.5rem;">
                        Link your in-game character to your website account to claim donations and rewards.
                    </p>

                    <!-- Link Character Form -->
                    <div x-data="characterLinking()" class="character-linking">
                        <form @submit.prevent="generateCode" class="link-form">
                            <div class="form-group">
                                <label for="ign" class="form-label">In-Game Name (IGN)</label>
                                <input
                                    type="text"
                                    id="ign"
                                    x-model="ign"
                                    class="form-input"
                                    placeholder="Enter your character name"
                                    maxlength="12"
                                    required
                                >
                                <p class="form-help">Enter your exact character name from the game</p>
                            </div>

                            <button type="submit" class="btn btn--primary" :disabled="loading" style="width: 100%;">
                                <span x-show="!loading">Generate Verification Code</span>
                                <span x-show="loading">Generating...</span>
                            </button>
                        </form>

                        <!-- Verification Code Display -->
                        <div x-show="verificationCode" class="verification-code-display" x-cloak>
                            <div class="verification-card">
                                <div class="verification-header">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                        <path d="M9 12l2 2 4-4"></path>
                                    </svg>
                                    <h4>Your Verification Code</h4>
                                </div>
                                <div class="verification-code" x-text="verificationCode"></div>
                                <div class="verification-instructions">
                                    <h5>How to verify:</h5>
                                    <ol>
                                        <li>Log into the game with character: <strong x-text="characterName"></strong></li>
                                        <li>Type this command: <code>::verify <span x-text="verificationCode"></span></code></li>
                                        <li>Your character will be linked automatically!</li>
                                    </ol>
                                    <div class="verification-expiry">
                                        Code expires in <strong>10 minutes</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Error Display -->
                        <div x-show="error" class="alert alert--error" x-cloak>
                            <strong>Error:</strong> <span x-text="error"></span>
                        </div>
                    </div>

                    <!-- Linked Characters -->
                    <div class="linked-characters" x-data="linkedCharacters()">
                        <h4 class="section-title" style="margin-top: 2rem; margin-bottom: 1rem;">Your Linked Characters</h4>
                        @forelse($linkedCharacters as $character)
                            <div class="character-card" x-data="{ deleting: false }">
                                <div class="character-info">
                                    <div class="character-name">
                                        {{ $character->ign }}
                                        @if($character->is_primary)
                                            <span class="badge badge--primary">Primary</span>
                                        @endif
                                        @if($character->isVerified())
                                            <span class="badge badge--success">Verified</span>
                                        @else
                                            <span class="badge badge--warning">Pending</span>
                                        @endif
                                    </div>
                                    @if($character->verified_at)
                                        <div class="character-meta">
                                            Verified {{ $character->verified_at->diffForHumans() }}
                                        </div>
                                    @else
                                        <div class="character-meta">
                                            Waiting for in-game verification
                                        </div>
                                    @endif
                                </div>
                                <div class="character-actions">
                                    @if($character->isVerified() && !$character->is_primary)
                                        <button
                                            @click="setPrimary({{ $character->id }})"
                                            class="btn btn--sm btn--ghost"
                                        >
                                            Set Primary
                                        </button>
                                    @endif
                                    <button
                                        @click="removeCharacter({{ $character->id }})"
                                        class="btn btn--sm btn--danger"
                                        :disabled="deleting"
                                    >
                                        <span x-show="!deleting">Remove</span>
                                        <span x-show="deleting">Removing...</span>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <p class="muted">No characters linked yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="dashboard-grid">
                <!-- Recent Activity -->
                <div class="dashboard-panel">
                    <div class="dashboard-panel__header">
                        <h3 class="h4">Recent Activity</h3>
                        <a href="#" class="panel-link">View All</a>
                    </div>
                    <div class="dashboard-panel__body">
                        <div class="activity-list">
                            @forelse(Auth::user()->votes()->orderBy('voted_on', 'desc')->limit(5)->get() as $vote)
                                <div class="activity-item">
                                    <div class="activity-item__icon">
                                        ✓
                                    </div>
                                    <div class="activity-item__content">
                                        <div class="activity-item__title">Voted on {{ $vote->voteSite->name ?? 'a vote site' }}</div>
                                        <div class="activity-item__time">{{ \Carbon\Carbon::createFromTimestamp($vote->voted_on)->diffForHumans() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    <p class="muted">No recent activity</p>
                                    <a href="{{ url('/vote') }}" class="btn btn--sm btn--primary">Vote Now</a>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="dashboard-panel">
                    <div class="dashboard-panel__header">
                        <h3 class="h4">Quick Actions</h3>
                    </div>
                    <div class="dashboard-panel__body">
                        <div class="quick-actions">
                            <a href="{{ url('/downloads') }}" class="quick-action">
                                <div class="quick-action__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                </div>
                                <div class="quick-action__content">
                                    <div class="quick-action__title">Download Client</div>
                                    <div class="quick-action__desc">Get the game launcher</div>
                                </div>
                            </a>

                            <a href="{{ url('/vote') }}" class="quick-action">
                                <div class="quick-action__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </div>
                                <div class="quick-action__content">
                                    <div class="quick-action__title">Vote for Rewards</div>
                                    <div class="quick-action__desc">Earn in-game items</div>
                                </div>
                            </a>

                            <a href="{{ url('/store') }}" class="quick-action">
                                <div class="quick-action__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="9" cy="21" r="1"></circle>
                                        <circle cx="20" cy="21" r="1"></circle>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                    </svg>
                                </div>
                                <div class="quick-action__content">
                                    <div class="quick-action__title">Visit Store</div>
                                    <div class="quick-action__desc">Browse items</div>
                                </div>
                            </a>

                            <a href="{{ route('profile.edit') }}" class="quick-action">
                                <div class="quick-action__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <div class="quick-action__content">
                                    <div class="quick-action__title">Edit Profile</div>
                                    <div class="quick-action__desc">Update settings</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function characterLinking() {
            return {
                ign: '',
                verificationCode: null,
                characterName: '',
                loading: false,
                error: null,

                async generateCode() {
                    this.loading = true;
                    this.error = null;
                    this.verificationCode = null;

                    try {
                        const response = await fetch('{{ route('dashboard.generate-code') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ ign: this.ign })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.verificationCode = data.verification_code;
                            this.characterName = data.ign;
                            // Reload page after 30 seconds to show updated character list
                            setTimeout(() => location.reload(), 30000);
                        } else {
                            this.error = data.error || 'Failed to generate verification code';
                        }
                    } catch (err) {
                        this.error = 'Network error. Please try again.';
                        console.error(err);
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }

        function linkedCharacters() {
            return {
                async removeCharacter(characterId) {
                    if (!confirm('Are you sure you want to remove this character?')) {
                        return;
                    }

                    try {
                        const response = await fetch(`/dashboard/characters/${characterId}`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.error || 'Failed to remove character');
                        }
                    } catch (err) {
                        alert('Network error. Please try again.');
                        console.error(err);
                    }
                },

                async setPrimary(characterId) {
                    try {
                        const response = await fetch(`/dashboard/characters/${characterId}/primary`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.error || 'Failed to set primary character');
                        }
                    } catch (err) {
                        alert('Network error. Please try again.');
                        console.error(err);
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }

        .dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border);
        }

        .dashboard-header__actions {
            display: flex;
            gap: 1rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            border-color: var(--brand);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(155, 92, 255, 0.15);
        }

        .stat-card__icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-card__icon--primary {
            background: linear-gradient(135deg, var(--brand), #b87fff);
            color: white;
        }

        .stat-card__icon--success {
            background: linear-gradient(135deg, #4caf50, #66bb6a);
            color: white;
        }

        .stat-card__icon--warning {
            background: linear-gradient(135deg, #ff9800, #ffa726);
            color: white;
        }

        .stat-card__icon--info {
            background: linear-gradient(135deg, #2196f3, #42a5f5);
            color: white;
        }

        .stat-card__content {
            flex: 1;
        }

        .stat-card__label {
            color: var(--muted);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .stat-card__value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0.25rem;
            font-family: 'Cinzel', serif;
        }

        .stat-card__subtext {
            color: var(--muted);
            font-size: 0.813rem;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .dashboard-panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .dashboard-panel__header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dashboard-panel__header .h4 {
            margin: 0;
            font-family: 'Cinzel', serif;
        }

        .panel-link {
            color: var(--brand);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .panel-link:hover {
            color: #b87fff;
        }

        .dashboard-panel__body {
            padding: 1.5rem 1.5rem 2.5rem 1.5rem;
        }

        .dashboard-panel__body--centered {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Activity List */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .activity-item__icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--brand), #b87fff);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .activity-item__content {
            flex: 1;
        }

        .activity-item__title {
            color: var(--text);
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
        }

        .activity-item__time {
            color: var(--muted);
            font-size: 0.813rem;
        }

        .empty-state {
            text-align: center;
            padding: 2rem 0;
        }

        .empty-state .muted {
            margin-bottom: 1rem;
        }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .quick-action {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .quick-action:hover {
            border-color: var(--brand);
            background: rgba(155, 92, 255, 0.05);
            transform: translateX(4px);
        }

        .quick-action__icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--panel);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--brand);
            flex-shrink: 0;
        }

        .quick-action__content {
            flex: 1;
        }

        .quick-action__title {
            color: var(--text);
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 0.95rem;
        }

        .quick-action__desc {
            color: var(--muted);
            font-size: 0.813rem;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .info-item {
            padding: 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .info-item__label {
            color: var(--muted);
            font-size: 0.813rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-item__value {
            color: var(--text);
            font-weight: 600;
            font-size: 1rem;
        }

        /* Character Linking Styles */
        .character-linking {
            margin-bottom: 2rem;
            width: 100%;
            max-width: 600px;
        }

        .link-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: var(--text);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(155, 92, 255, 0.1);
        }

        .form-help {
            margin-top: 0.5rem;
            color: var(--muted);
            font-size: 0.813rem;
        }

        .verification-code-display {
            margin-top: 2rem;
        }

        .verification-card {
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.1), rgba(184, 127, 255, 0.05));
            border: 2px solid var(--brand);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
        }

        .verification-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .verification-header svg {
            color: var(--brand);
        }

        .verification-header h4 {
            margin: 0;
            color: var(--text);
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
        }

        .verification-code {
            font-size: 3rem;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            color: var(--brand);
            letter-spacing: 0.5rem;
            margin: 1.5rem 0;
            padding: 1rem;
            background: var(--panel);
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .verification-instructions {
            text-align: left;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        .verification-instructions h5 {
            margin: 0 0 1rem 0;
            color: var(--text);
            font-family: 'Cinzel', serif;
        }

        .verification-instructions ol {
            margin: 0;
            padding-left: 1.5rem;
            color: var(--text);
        }

        .verification-instructions li {
            margin-bottom: 0.75rem;
            line-height: 1.6;
        }

        .verification-instructions code {
            background: var(--panel-2);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            color: var(--brand);
            border: 1px solid var(--border);
        }

        .verification-expiry {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            color: var(--muted);
            text-align: center;
        }

        .verification-expiry strong {
            color: #ff9800;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
        }

        .alert--error {
            background: rgba(244, 67, 54, 0.1);
            border: 1px solid #f44336;
            color: #f44336;
        }

        /* Linked Characters */
        .linked-characters {
            width: 100%;
            max-width: 600px;
        }

        .section-title {
            color: var(--text);
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .character-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 0.75rem;
            transition: all 0.2s ease;
        }

        .character-card:hover {
            border-color: var(--brand);
            background: rgba(155, 92, 255, 0.05);
        }

        .character-info {
            flex: 1;
        }

        .character-name {
            color: var(--text);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .character-meta {
            color: var(--muted);
            font-size: 0.813rem;
        }

        .character-actions {
            display: flex;
            gap: 0.5rem;
        }

        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge--primary {
            background: var(--brand);
            color: white;
        }

        .badge--success {
            background: #4caf50;
            color: white;
        }

        .badge--warning {
            background: #ff9800;
            color: white;
        }

        .btn--sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .btn--danger {
            background: #f44336;
            color: white;
        }

        .btn--danger:hover {
            background: #d32f2f;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .dashboard-header__actions {
                width: 100%;
                flex-direction: column;
            }

            .dashboard-header__actions .btn {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-app-layout>
