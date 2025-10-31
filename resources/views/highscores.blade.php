<x-app-layout>
    <!-- HERO -->
    <section class="hero hero--compact">
        <div class="container">
            <h1 class="hero__title">Highscores</h1>
            <p class="hero__subtitle">Top players ranked by skill</p>
        </div>
    </section>

    <!-- HIGHSCORES -->
    <section class="section">
        <div class="container container-wide">
            <!-- Top Bar with Mode Filter -->
            <div class="highscore-topbar card">
                <div class="mode-filters">
                    <a href="{{ route('highscores', ['skill' => $skill, 'mode' => 'all']) }}"
                       class="mode-filter-btn {{ $mode === 'all' ? 'is-active' : '' }}">
                        All
                    </a>
                    <a href="{{ route('highscores', ['skill' => $skill, 'mode' => 'normal']) }}"
                       class="mode-filter-btn {{ $mode === 'normal' ? 'is-active' : '' }}">
                        Normal
                    </a>
                    <a href="{{ route('highscores', ['skill' => $skill, 'mode' => 'ironman']) }}"
                       class="mode-filter-btn {{ $mode === 'ironman' ? 'is-active' : '' }}">
                        Ironman
                    </a>
                    <a href="{{ route('highscores', ['skill' => $skill, 'mode' => 'hardcore']) }}"
                       class="mode-filter-btn {{ $mode === 'hardcore' ? 'is-active' : '' }}">
                        Hardcore
                    </a>
                </div>
            </div>

            <div class="highscore-layout">
                <!-- Sidebar with Skills -->
                <aside class="highscore-sidebar card">
                    <div class="sidebar-header">
                        <h3>Skills</h3>
                    </div>
                    <div class="skill-buttons">
                        @foreach($skills as $skillKey => $skillName)
                            <a href="{{ route('highscores', ['skill' => $skillKey, 'mode' => $mode]) }}"
                               class="skill-btn {{ $skill === $skillKey ? 'is-active' : '' }}">
                                @if($skillKey !== 'overall')
                                    <img src="{{ asset('images/icons/icon_' . $skillKey . '.webp') }}"
                                         alt="{{ $skillName }}"
                                         class="skill-icon">
                                @else
                                    <span class="skill-icon-text">⭐</span>
                                @endif
                                <span class="skill-name">{{ $skillName }}</span>
                            </a>
                        @endforeach
                    </div>
                </aside>

                <!-- Main Content Area -->
                <div class="highscore-main">
                    <!-- Highscores Table -->
                    <div class="highscore-table-wrapper card">
                <table class="highscore-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Player</th>
                            <th>Mode</th>
                            @if($skill === 'overall')
                                <th>Total Level</th>
                                <th>Total XP</th>
                            @else
                                <th>Level</th>
                                <th>Experience</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($highscores as $index => $player)
                            <tr class="highscore-row">
                                <td class="rank">
                                    @if($index === 0)
                                        <span class="rank-badge rank-badge--gold">🥇 {{ $index + 1 }}</span>
                                    @elseif($index === 1)
                                        <span class="rank-badge rank-badge--silver">🥈 {{ $index + 1 }}</span>
                                    @elseif($index === 2)
                                        <span class="rank-badge rank-badge--bronze">🥉 {{ $index + 1 }}</span>
                                    @else
                                        <span class="rank-number">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="player-name">
                                    <span class="name">{{ $player->username }}</span>
                                </td>
                                <td class="mode">
                                    @if($player->mode === 'ironman')
                                        <span class="mode-badge mode-badge--ironman">Ironman</span>
                                    @elseif($player->mode === 'hardcore')
                                        <span class="mode-badge mode-badge--hardcore">Hardcore</span>
                                    @else
                                        <span class="mode-badge mode-badge--normal">Normal</span>
                                    @endif
                                </td>
                                @if($skill === 'overall')
                                    <td class="level">{{ number_format($player->total_level) }}</td>
                                    <td class="xp">{{ number_format($player->total_xp) }}</td>
                                @else
                                    @php
                                        $xpField = $skill . '_xp';
                                        $xpValue = $player->$xpField;
                                    @endphp
                                    <td class="level">{{ \App\Models\Highscore::xpToLevel($xpValue) }}</td>
                                    <td class="xp">{{ number_format($xpValue) }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <div class="empty-message">
                                        <div class="empty-icon">📊</div>
                                        <p>No players found on the highscores yet.</p>
                                        <p class="muted">Be the first to make it to the top!</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
                </div>

                <!-- Right Sidebar -->
                <aside class="highscore-right-sidebar">
                    <!-- Player Search -->
                    <div class="card search-card">
                        <div class="sidebar-header">
                            <h3>Player Lookup</h3>
                        </div>
                        <form action="{{ route('highscores') }}" method="GET" class="search-form">
                            <input type="hidden" name="skill" value="{{ $skill }}">
                            <input type="hidden" name="mode" value="{{ $mode }}">
                            <input type="text" name="search" class="search-input" placeholder="Search username..." value="{{ request('search') }}">
                            <button type="submit" class="search-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.35-4.35"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Player Compare -->
                    <div class="card compare-card">
                        <div class="sidebar-header">
                            <h3>Compare Players</h3>
                        </div>
                        <form action="{{ route('highscores') }}" method="GET" class="compare-form">
                            <input type="hidden" name="compare" value="1">
                            <div class="compare-input-group">
                                <label class="compare-label">Player 1</label>
                                <input type="text" name="player1" class="compare-input" placeholder="Username" value="{{ request('player1') }}">
                            </div>
                            <div class="compare-vs">VS</div>
                            <div class="compare-input-group">
                                <label class="compare-label">Player 2</label>
                                <input type="text" name="player2" class="compare-input" placeholder="Username" value="{{ request('player2') }}">
                            </div>
                            <button type="submit" class="compare-btn btn btn--primary">
                                Compare Stats
                            </button>
                        </form>

                        @if(request('compare') && request('player1') && request('player2'))
                            @php
                                $p1 = \App\Models\Highscore::where('username', request('player1'))->first();
                                $p2 = \App\Models\Highscore::where('username', request('player2'))->first();
                            @endphp

                            @if($p1 && $p2)
                                <div class="compare-results">
                                    <div class="compare-result-divider"></div>
                                    <div class="compare-result-header">Comparison Results</div>

                                    <div class="compare-stat">
                                        <div class="compare-stat-label">Total Level</div>
                                        <div class="compare-stat-values">
                                            <span class="{{ $p1->total_level > $p2->total_level ? 'winner' : '' }}">{{ number_format($p1->total_level) }}</span>
                                            <span class="vs-divider">-</span>
                                            <span class="{{ $p2->total_level > $p1->total_level ? 'winner' : '' }}">{{ number_format($p2->total_level) }}</span>
                                        </div>
                                    </div>

                                    <div class="compare-stat">
                                        <div class="compare-stat-label">Total XP</div>
                                        <div class="compare-stat-values">
                                            <span class="{{ $p1->total_xp > $p2->total_xp ? 'winner' : '' }}">{{ number_format($p1->total_xp) }}</span>
                                            <span class="vs-divider">-</span>
                                            <span class="{{ $p2->total_xp > $p1->total_xp ? 'winner' : '' }}">{{ number_format($p2->total_xp) }}</span>
                                        </div>
                                    </div>

                                    <div class="compare-stat">
                                        <div class="compare-stat-label">Combat Level</div>
                                        <div class="compare-stat-values">
                                            <span class="{{ $p1->combat_level > $p2->combat_level ? 'winner' : '' }}">{{ $p1->combat_level }}</span>
                                            <span class="vs-divider">-</span>
                                            <span class="{{ $p2->combat_level > $p1->combat_level ? 'winner' : '' }}">{{ $p2->combat_level }}</span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="compare-error">
                                    <p class="muted">One or both players not found.</p>
                                </div>
                            @endif
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <style>
        .container-wide {
            width: min(1600px, 95%);
            max-width: 1600px;
        }

        .hero--compact {
            padding: 4rem 0 2rem;
        }

        .highscore-topbar {
            margin-bottom: 2rem;
            padding: 1rem 1.5rem;
        }

        .mode-filters {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .mode-filter-btn {
            padding: 0.75rem 1.5rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .mode-filter-btn:hover {
            background: rgba(155, 92, 255, 0.1);
            border-color: var(--brand);
            transform: translateY(-2px);
        }

        .mode-filter-btn.is-active {
            background: linear-gradient(135deg, var(--brand), #b87fff);
            border-color: var(--brand);
            color: white;
            box-shadow: 0 4px 12px rgba(155, 92, 255, 0.3);
        }

        .highscore-layout {
            display: grid;
            grid-template-columns: 240px 1fr 280px;
            gap: 1.5rem;
            align-items: start;
        }

        .highscore-sidebar {
            position: sticky;
            top: 2rem;
            padding: 1.5rem;
        }

        .sidebar-header {
            margin-bottom: 1rem;
        }

        .sidebar-header h3 {
            font-family: 'Cinzel', serif;
            font-size: 1rem;
            margin: 0;
            color: var(--brand);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .skill-buttons,
        .mode-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .skill-btn,
        .mode-btn {
            padding: 0.75rem 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-align: left;
        }

        .skill-icon {
            width: 24px;
            height: 24px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .skill-icon-text {
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
        }

        .skill-name {
            flex: 1;
        }

        .skill-btn:hover,
        .mode-btn:hover {
            background: rgba(155, 92, 255, 0.1);
            border-color: var(--brand);
            transform: translateX(4px);
        }

        .skill-btn.is-active,
        .mode-btn.is-active {
            background: linear-gradient(135deg, var(--brand), #b87fff);
            border-color: var(--brand);
            color: white;
            font-weight: 700;
        }

        .highscore-main {
            min-width: 0;
        }

        .highscore-right-sidebar {
            position: sticky;
            top: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .search-card,
        .compare-card {
            padding: 1.5rem;
        }

        .search-form {
            display: flex;
            gap: 0.5rem;
        }

        .search-input {
            flex: 1;
            min-width: 0;
            padding: 0.75rem 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(155, 92, 255, 0.1);
        }

        .search-btn {
            padding: 0.75rem;
            width: 44px;
            height: 44px;
            background: var(--brand);
            border: 1px solid var(--brand);
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .search-btn:hover {
            background: #b87fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(155, 92, 255, 0.4);
        }

        .compare-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .compare-input-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .compare-label {
            color: var(--brand);
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .compare-input {
            padding: 0.75rem 1rem;
            background: var(--panel-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .compare-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(155, 92, 255, 0.1);
        }

        .compare-vs {
            text-align: center;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--brand);
            font-family: 'Cinzel', serif;
        }

        .compare-btn {
            width: 100%;
            padding: 0.875rem;
            margin-top: 0.5rem;
        }

        .compare-results {
            margin-top: 1.5rem;
        }

        .compare-result-divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 1rem;
        }

        .compare-result-header {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            color: var(--brand);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        .compare-stat {
            margin-bottom: 1rem;
        }

        .compare-stat-label {
            color: var(--muted);
            font-size: 0.813rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .compare-stat-values {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
            font-size: 1rem;
        }

        .compare-stat-values span {
            color: var(--text);
        }

        .compare-stat-values .winner {
            color: var(--brand);
            font-weight: 700;
        }

        .vs-divider {
            color: var(--muted);
            font-size: 0.875rem;
        }

        .compare-error {
            margin-top: 1rem;
            padding: 1rem;
            background: rgba(244, 67, 54, 0.1);
            border: 1px solid #f44336;
            border-radius: 8px;
            text-align: center;
        }

        .highscore-table-wrapper {
            overflow-x: auto;
            padding: 0;
        }

        .highscore-table {
            width: 100%;
            border-collapse: collapse;
        }

        .highscore-table thead {
            background: linear-gradient(135deg, rgba(155, 92, 255, 0.1), rgba(155, 92, 255, 0.05));
            border-bottom: 2px solid var(--brand);
        }

        .highscore-table th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 700;
            color: var(--brand);
            font-size: 0.813rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .highscore-row {
            border-bottom: 1px solid var(--border);
            transition: all 0.2s ease;
        }

        .highscore-row:last-child {
            border-bottom: none;
        }

        .highscore-row:hover {
            background: rgba(155, 92, 255, 0.05);
            transform: scale(1.002);
        }

        .highscore-table td {
            padding: 1rem 1.5rem;
            color: var(--text);
            font-size: 0.95rem;
            vertical-align: middle;
        }

        .rank {
            font-weight: 700;
        }

        .rank-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.875rem;
            display: inline-block;
        }

        .rank-badge--gold {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.2), rgba(255, 215, 0, 0.1));
            border: 1px solid #FFD700;
            color: #FFD700;
        }

        .rank-badge--silver {
            background: linear-gradient(135deg, rgba(192, 192, 192, 0.2), rgba(192, 192, 192, 0.1));
            border: 1px solid #C0C0C0;
            color: #C0C0C0;
        }

        .rank-badge--bronze {
            background: linear-gradient(135deg, rgba(205, 127, 50, 0.2), rgba(205, 127, 50, 0.1));
            border: 1px solid #CD7F32;
            color: #CD7F32;
        }

        .rank-number {
            color: var(--muted);
            font-weight: 600;
        }

        .player-name .name {
            font-weight: 600;
            color: var(--text);
        }

        .mode-badge {
            padding: 0.25rem 0.625rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }

        .mode-badge--normal {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.15), rgba(76, 175, 80, 0.05));
            border: 1px solid #4caf50;
            color: #4caf50;
        }

        .mode-badge--ironman {
            background: linear-gradient(135deg, rgba(158, 158, 158, 0.2), rgba(158, 158, 158, 0.1));
            border: 1px solid #9e9e9e;
            color: #9e9e9e;
        }

        .mode-badge--hardcore {
            background: linear-gradient(135deg, rgba(244, 67, 54, 0.15), rgba(244, 67, 54, 0.05));
            border: 1px solid #f44336;
            color: #f44336;
        }

        .level {
            font-weight: 700;
            color: var(--brand);
        }

        .xp {
            color: var(--muted);
            font-family: 'Monaco', 'Courier New', monospace;
        }

        .empty-state {
            padding: 4rem 2rem !important;
            text-align: center;
        }

        .empty-message {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .empty-icon {
            font-size: 3rem;
        }

        .empty-message p {
            margin: 0;
        }

        @media (max-width: 1400px) {
            .highscore-layout {
                grid-template-columns: 240px 1fr 280px;
            }
        }

        @media (max-width: 1200px) {
            .highscore-layout {
                grid-template-columns: 1fr;
            }

            .highscore-sidebar,
            .highscore-right-sidebar {
                position: static;
            }

            .skill-buttons {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .highscore-right-sidebar {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .highscore-table th,
            .highscore-table td {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }

            .skill-buttons {
                grid-template-columns: repeat(2, 1fr);
            }

            .highscore-right-sidebar {
                grid-template-columns: 1fr;
            }

            .mode-filters {
                gap: 0.5rem;
            }

            .mode-filter-btn {
                padding: 0.625rem 1rem;
                font-size: 0.875rem;
            }
        }

        @media (max-width: 480px) {
            .skill-buttons {
                grid-template-columns: 1fr;
            }

            .mode-filters {
                flex-direction: column;
            }

            .mode-filter-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</x-app-layout>
