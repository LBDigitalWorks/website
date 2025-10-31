<x-app-layout>
    <section class="section">
        <div class="container">

            <div id="bgfx"><canvas id="runeParticles"></canvas></div>

            <h1 class="h2">Vote Leaderboard</h1>
            <p class="muted">Top voters for today, this month, and last month</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">

                <!-- Daily Leaderboard -->
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, rgba(155, 92, 255, 0.2), rgba(184, 127, 255, 0.1)); border-bottom: 2px solid #9b5cff; padding: 1.5rem; text-align: center;">
                        <h3 style="color: #ffffff; margin: 0; font-size: 1.25rem; font-weight: 700;">🏆 Daily Top 3</h3>
                        <p style="color: #b8b4c7; margin: 0.5rem 0 0 0; font-size: 0.875rem;">{{ now()->format('M d, Y') }}</p>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        @forelse($dailyLeaderboard as $index => $voter)
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; background: rgba(155, 92, 255, 0.1); border-radius: 8px; margin-bottom: {{ $index < 2 ? '1rem' : '0' }}; border: 1px solid rgba(155, 92, 255, 0.3);">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <span style="font-size: 1.5rem; font-weight: 700; color: {{ $index === 0 ? '#FFD700' : ($index === 1 ? '#C0C0C0' : '#CD7F32') }}; width: 30px; text-align: center;">
                                        {{ $index + 1 }}
                                    </span>
                                    <span style="color: #ffffff; font-weight: 600; font-size: 1rem;">{{ $voter->username }}</span>
                                </div>
                                <div style="background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%); padding: 0.5rem 1rem; border-radius: 6px; font-weight: 700; color: #ffffff;">
                                    {{ $voter->vote_count }} {{ Str::plural('vote', $voter->vote_count) }}
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; padding: 2rem; color: #8b7fa8;">
                                <p style="margin: 0;">No votes recorded today yet.</p>
                                <p style="margin: 0.5rem 0 0 0; font-size: 0.875rem;">Be the first to vote!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Monthly Leaderboard -->
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, rgba(155, 92, 255, 0.2), rgba(184, 127, 255, 0.1)); border-bottom: 2px solid #9b5cff; padding: 1.5rem; text-align: center;">
                        <h3 style="color: #ffffff; margin: 0; font-size: 1.25rem; font-weight: 700;">📅 Monthly Top 3</h3>
                        <p style="color: #b8b4c7; margin: 0.5rem 0 0 0; font-size: 0.875rem;">{{ now()->format('F Y') }}</p>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        @forelse($monthlyLeaderboard as $index => $voter)
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; background: rgba(155, 92, 255, 0.1); border-radius: 8px; margin-bottom: {{ $index < 2 ? '1rem' : '0' }}; border: 1px solid rgba(155, 92, 255, 0.3);">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <span style="font-size: 1.5rem; font-weight: 700; color: {{ $index === 0 ? '#FFD700' : ($index === 1 ? '#C0C0C0' : '#CD7F32') }}; width: 30px; text-align: center;">
                                        {{ $index + 1 }}
                                    </span>
                                    <span style="color: #ffffff; font-weight: 600; font-size: 1rem;">{{ $voter->username }}</span>
                                </div>
                                <div style="background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%); padding: 0.5rem 1rem; border-radius: 6px; font-weight: 700; color: #ffffff;">
                                    {{ $voter->vote_count }} {{ Str::plural('vote', $voter->vote_count) }}
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; padding: 2rem; color: #8b7fa8;">
                                <p style="margin: 0;">No votes recorded this month yet.</p>
                                <p style="margin: 0.5rem 0 0 0; font-size: 0.875rem;">Be the first to vote!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Last Month Leaderboard -->
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, rgba(155, 92, 255, 0.2), rgba(184, 127, 255, 0.1)); border-bottom: 2px solid #9b5cff; padding: 1.5rem; text-align: center;">
                        <h3 style="color: #ffffff; margin: 0; font-size: 1.25rem; font-weight: 700;">⏮️ Last Month Top 3</h3>
                        <p style="color: #b8b4c7; margin: 0.5rem 0 0 0; font-size: 0.875rem;">{{ now()->subMonth()->format('F Y') }}</p>
                    </div>
                    <div class="card-body" style="padding: 1.5rem;">
                        @forelse($lastMonthLeaderboard as $index => $voter)
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; background: rgba(155, 92, 255, 0.1); border-radius: 8px; margin-bottom: {{ $index < 2 ? '1rem' : '0' }}; border: 1px solid rgba(155, 92, 255, 0.3);">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <span style="font-size: 1.5rem; font-weight: 700; color: {{ $index === 0 ? '#FFD700' : ($index === 1 ? '#C0C0C0' : '#CD7F32') }}; width: 30px; text-align: center;">
                                        {{ $index + 1 }}
                                    </span>
                                    <span style="color: #ffffff; font-weight: 600; font-size: 1rem;">{{ $voter->username }}</span>
                                </div>
                                <div style="background: linear-gradient(135deg, #9b5cff 0%, #b87fff 100%); padding: 0.5rem 1rem; border-radius: 6px; font-weight: 700; color: #ffffff;">
                                    {{ $voter->vote_count }} {{ Str::plural('vote', $voter->vote_count) }}
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; padding: 2rem; color: #8b7fa8;">
                                <p style="margin: 0;">No votes recorded last month.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- Back to Vote Button -->
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('vote') }}" class="btn btn--primary">Back to Vote</a>
            </div>

        </div>
    </section>
</x-app-layout>
