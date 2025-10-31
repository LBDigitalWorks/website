<x-app-layout>
    <!-- GLOBAL BACKGROUND PARTICLES -->
    <div id="bgfx"><canvas id="runeParticles"></canvas></div>

    <!-- HERO -->
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__copy reveal">
                <h1 class="display">Forge Your Legend on <span class="accent">Elvarg</span></h1>
                <p class="lead">A unique, modern RSPS with seasonal events, custom bosses, and a fair economy. Vote, shop, and jump in.</p>
                <div class="cta-row">
                    <a class="btn btn--primary" href="#download">Download Client</a>
                    <a class="btn btn--ghost" href="{{ url('/store') }}">Visit Store</a>
                </div>

                <!-- RUNE-STONE STYLE SERVER STATS -->
                <div class="hero__stats runechips">
                    <div class="runechip">
                        <span class="runechip__icon">🧙</span>
                        <span class="stat">{{ $onlineCount }}</span>
                        <span class="label">Online</span>
                    </div>
                    <div class="runechip">
                        <span class="runechip__icon">⚔️</span>
                        <span class="stat">x50</span>
                        <span class="label">XP Rate</span>
                    </div>
                    <div class="runechip">
                        <span class="runechip__icon">🏆</span>
                        <span class="stat">#3</span>
                        <span class="label">Toplists</span>
                    </div>
                </div>
            </div>

            <div class="hero__art reveal" data-parallax="10">
                <div class="orb" data-parallax="16"></div>
                <img class="hero__img" src="{{ asset('images/hero.webp') }}" alt="Elvarg world" data-parallax="8">
            </div>
        </div>
    </section>

    <!-- RUNIC DIVIDER -->
    <hr class="divider divider--runes">

    <!-- NEWS -->
    <section class="section" id="news">
        <div class="container">
            <h2 class="h2">Latest News</h2>
            <div class="news-grid">
                @forelse($news as $i => $article)
                    <article class="card newscard reveal" style="--delay:{{ $i * 80 }}ms">
                        <a class="newscard__link" href="{{ url('/news/' . $article->id) }}">
                            @if($article->image_url)
                                <img class="newscard__thumb" src="{{ $article->image_url }}"
                                     alt="{{ $article->title }}" loading="lazy" onerror="this.style.display='none'">
                            @endif
                            <div class="card__header">
                                <h3 class="h4">{{ $article->title }}</h3>
                                <time class="muted rune-date" datetime="{{ $article->created_at->format('Y-m-d') }}">
                                    {{ $article->created_at->format('M j, Y') }}
                                </time>
                            </div>
                            <p class="muted">{{ Str::limit($article->content, 120) }}</p>
                        </a>
                    </article>
                @empty
                    <p class="muted">No news yet. Check back soon!</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="section section--alt">
        <div class="container features">
            <div class="card feature reveal">
                <div class="badge">🛡️</div>
                <h3 class="h4">Custom PvM</h3>
                <p>Unique boss mechanics, teleports, and drops. Balanced for solo and groups.</p>
            </div>
            <div class="card feature reveal">
                <div class="badge">🎉</div>
                <h3 class="h4">Seasonal Events</h3>
                <p>Fresh challenges and cosmetics every season. Earn exclusive rewards.</p>
            </div>
            <div class="card feature reveal">
                <div class="badge">🛒</div>
                <h3 class="h4">Fair Webstore</h3>
                <p>Cosmetics-first with QoL boosts. No pay-to-win meta. Instant delivery.</p>
            </div>
        </div>
    </section>
</x-app-layout>
