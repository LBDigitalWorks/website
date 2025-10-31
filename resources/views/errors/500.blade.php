<x-guest-layout>
    <div style="text-align: center; padding: 4rem 2rem; min-height: 60vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
        <h1 style="font-size: 6rem; margin: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">500</h1>
        <h2 style="font-size: 2rem; margin: 1rem 0;">Server Error</h2>
        <p style="color: var(--muted); margin-bottom: 2rem;">Something went wrong on our end. Please try again later.</p>
        <a href="{{ url('/') }}" class="btn btn--primary">Go Home</a>
    </div>
</x-guest-layout>
