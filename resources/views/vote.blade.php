<x-app-layout>
    <section class="section">
        <div class="container">

            <div id="bgfx"><canvas id="runeParticles"></canvas></div>

            <!-- Vote Leaderboard at Top -->
            <div style="margin-bottom: 3rem;">
                <h2 class="h2" style="text-align: center; margin-bottom: 2rem;">🏆 Top Voters</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">

                    <!-- Daily Leaderboard -->
                    <div class="card">
                        <div class="card-header" style="background: linear-gradient(135deg, rgba(155, 92, 255, 0.2), rgba(184, 127, 255, 0.1)); border-bottom: 2px solid #9b5cff; padding: 1rem; text-align: center;">
                            <h3 style="color: #ffffff; margin: 0; font-size: 1.1rem; font-weight: 700;">Daily Top 3</h3>
                            <p style="color: #b8b4c7; margin: 0.5rem 0 0 0; font-size: 0.8rem;">{{ now()->format('M d, Y') }}</p>
                        </div>
                        <div class="card-body" style="padding: 1rem;">
                            @forelse($dailyLeaderboard as $index => $voter)
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(155, 92, 255, 0.1); border-radius: 6px; margin-bottom: {{ $index < 2 ? '0.75rem' : '0' }}; border: 1px solid rgba(155, 92, 255, 0.3);">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <span style="font-size: 1.25rem; font-weight: 700; color: {{ $index === 0 ? '#FFD700' : ($index === 1 ? '#C0C0C0' : '#CD7F32') }}; width: 25px; text-align: center;">
                                            {{ $index + 1 }}
                                        </span>
                                        <span style="color: #ffffff; font-weight: 600; font-size: 0.95rem;">{{ $voter->username }}</span>
                                    </div>
                                    <div style="background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%); padding: 0.4rem 0.75rem; border-radius: 5px; font-weight: 700; color: #ffffff; font-size: 0.85rem;">
                                        {{ $voter->vote_count }}
                                    </div>
                                </div>
                            @empty
                                <div style="text-align: center; padding: 1.5rem; color: #8b7fa8;">
                                    <p style="margin: 0; font-size: 0.9rem;">No votes yet today</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Monthly Leaderboard -->
                    <div class="card">
                        <div class="card-header" style="background: linear-gradient(135deg, rgba(155, 92, 255, 0.2), rgba(184, 127, 255, 0.1)); border-bottom: 2px solid #9b5cff; padding: 1rem; text-align: center;">
                            <h3 style="color: #ffffff; margin: 0; font-size: 1.1rem; font-weight: 700;">Monthly Top 3</h3>
                            <p style="color: #b8b4c7; margin: 0.5rem 0 0 0; font-size: 0.8rem;">{{ now()->format('F Y') }}</p>
                        </div>
                        <div class="card-body" style="padding: 1rem;">
                            @forelse($monthlyLeaderboard as $index => $voter)
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(155, 92, 255, 0.1); border-radius: 6px; margin-bottom: {{ $index < 2 ? '0.75rem' : '0' }}; border: 1px solid rgba(155, 92, 255, 0.3);">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <span style="font-size: 1.25rem; font-weight: 700; color: {{ $index === 0 ? '#FFD700' : ($index === 1 ? '#C0C0C0' : '#CD7F32') }}; width: 25px; text-align: center;">
                                            {{ $index + 1 }}
                                        </span>
                                        <span style="color: #ffffff; font-weight: 600; font-size: 0.95rem;">{{ $voter->username }}</span>
                                    </div>
                                    <div style="background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%); padding: 0.4rem 0.75rem; border-radius: 5px; font-weight: 700; color: #ffffff; font-size: 0.85rem;">
                                        {{ $voter->vote_count }}
                                    </div>
                                </div>
                            @empty
                                <div style="text-align: center; padding: 1.5rem; color: #8b7fa8;">
                                    <p style="margin: 0; font-size: 0.9rem;">No votes this month</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Last Month Leaderboard -->
                    <div class="card">
                        <div class="card-header" style="background: linear-gradient(135deg, rgba(155, 92, 255, 0.2), rgba(184, 127, 255, 0.1)); border-bottom: 2px solid #9b5cff; padding: 1rem; text-align: center;">
                            <h3 style="color: #ffffff; margin: 0; font-size: 1.1rem; font-weight: 700;">Last Month Top 3</h3>
                            <p style="color: #b8b4c7; margin: 0.5rem 0 0 0; font-size: 0.8rem;">{{ now()->subMonth()->format('F Y') }}</p>
                        </div>
                        <div class="card-body" style="padding: 1rem;">
                            @forelse($lastMonthLeaderboard as $index => $voter)
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(155, 92, 255, 0.1); border-radius: 6px; margin-bottom: {{ $index < 2 ? '0.75rem' : '0' }}; border: 1px solid rgba(155, 92, 255, 0.3);">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <span style="font-size: 1.25rem; font-weight: 700; color: {{ $index === 0 ? '#FFD700' : ($index === 1 ? '#C0C0C0' : '#CD7F32') }}; width: 25px; text-align: center;">
                                            {{ $index + 1 }}
                                        </span>
                                        <span style="color: #ffffff; font-weight: 600; font-size: 0.95rem;">{{ $voter->username }}</span>
                                    </div>
                                    <div style="background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%); padding: 0.4rem 0.75rem; border-radius: 5px; font-weight: 700; color: #ffffff; font-size: 0.85rem;">
                                        {{ $voter->vote_count }}
                                    </div>
                                </div>
                            @empty
                                <div style="text-align: center; padding: 1.5rem; color: #8b7fa8;">
                                    <p style="margin: 0; font-size: 0.9rem;">No votes last month</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

            <hr class="divider divider--runes" style="margin: 3rem 0;">

            @if(!$token)
                <h1 class="h2">Vote for {{ config('app.name', 'Elvarg') }}</h1>
                <p class="muted">Enter your in-game name to start. You can vote on each toplist once every <strong>12 hours</strong>.</p>

                @if($error)
                    <div class="card" style="border-color:#a33; margin-bottom: 1rem;">{{ $error }}</div>
                @endif

                @if($errors->any())
                    <div class="card" style="border-color:#a33; margin-bottom: 1rem;">
                        @foreach($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif

                <form method="post" action="{{ route('vote.session') }}" class="claim-form" style="max-width:520px">
                    @csrf
                    <label>
                        <span>In-game Name</span>
                        <input class="input" name="ign" maxlength="16" placeholder="Your IGN" value="{{ old('ign') }}" required>
                    </label>
                    <button class="btn btn--primary">Continue</button>
                </form>

            @else
                <h2 class="h2">Welcome, {{ $session->username }}</h2>
                <p class="muted">Click a site below (opens in a new tab). After you finish the vote, our system records it automatically. Cooldown: <strong>12h per site</strong>.</p>

                <div class="vote-grid">
                    @forelse($voteSites as $site)
                        @php
                            $canVote = $site->canVote($session->username);

                            // Build vote URL
                            $baseUrl = config('app.url');
                            $callbackUrl = $baseUrl . '/api/vote/callback?src=' . $site->slug . '&key=' . $site->secret;

                            switch($site->slug) {
                                case 'runeserver':
                                    $voteUrl = "https://rune-server.org/your-listing/vote?incentive=" . urlencode($token);
                                    break;
                                case 'runelocus':
                                    $voteUrl = "https://www.rune-locus.com/top-rsps-list/elvarg/vote/?callback=" . urlencode($callbackUrl) . "&t=" . urlencode($token);
                                    break;
                                case 'rspslist':
                                    $voteUrl = "https://www.rsps-list.com/index.php?a=in&u=YourListing&id=" . urlencode($token);
                                    break;
                                default:
                                    $voteUrl = "#";
                            }
                        @endphp

                        <div class="vote-card-wrapper">
                            <a class="vote-card {{ !$canVote ? 'disabled' : '' }}"
                               target="_blank"
                               href="{{ $canVote ? $voteUrl : '#' }}"
                               rel="noopener"
                               @if(!$canVote) onclick="event.preventDefault(); alert('You must wait before voting on this site again.');" @endif>
                                <span class="vote-ico">
                                    @switch($site->slug)
                                        @case('runeserver')
                                            🏆
                                            @break
                                        @case('runelocus')
                                            🗡️
                                            @break
                                        @case('rspslist')
                                            🛡️
                                            @break
                                        @default
                                            ⭐
                                    @endswitch
                                </span>
                                <span>{{ $site->name }}</span>
                                @if(!$canVote)
                                    <span class="vote-cooldown">⏳ Cooldown</span>
                                @endif
                            </a>
                        </div>
                    @empty
                        <p class="muted">No vote sites configured yet.</p>
                    @endforelse
                </div>

                <hr class="divider divider--runes">

                <div class="panel">
                    <h3 class="h4">Recent Voters</h3>
                    <ul id="recentVoters" class="recent-voters muted small"><li>Loading…</li></ul>
                </div>

                <script>
                (async function(){
                    try {
                        const res = await fetch('{{ route('vote.recent') }}');
                        const out = await res.json();
                        const el = document.getElementById('recentVoters');
                        if(!out.ok){ el.innerHTML = '<li>Error loading votes</li>'; return; }
                        if(!out.voters.length){ el.innerHTML = '<li>No votes yet</li>'; return; }
                        el.innerHTML = out.voters.map(v=>{
                            const badge = (+v.claimed===1)?'✅ Claimed':'⏳ Pending';
                            return `<li><strong>${v.username}</strong> — ${v.voted_at} <span style="opacity:.8">• ${badge}</span></li>`;
                        }).join('');
                    } catch(e){
                        const el = document.getElementById('recentVoters');
                        if (el) el.innerHTML = '<li>Network error</li>';
                    }
                })();
                </script>
            @endif

        </div>
    </section>
</x-app-layout>
