<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="status-message">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
            @if ($errors->get('email'))
                <div class="error-message">
                    {{ $errors->first('email') }}
                </div>
            @endif
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" />
            @if ($errors->get('password'))
                <div class="error-message">
                    {{ $errors->first('password') }}
                </div>
            @endif
        </div>

        <!-- Remember Me -->
        <div class="checkbox-group">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me" class="checkbox-label">Remember me</label>
        </div>

        <div class="form-footer">
            @if (Route::has('password.request'))
                <a class="forgot-link" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif

            <button type="submit" class="btn btn--primary">
                Log in
            </button>
        </div>

        @if (Route::has('register'))
            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                <span style="color: var(--muted); margin-right: 0.5rem;">Don't have an account?</span>
                <a href="{{ route('register') }}" class="auth-link">Create one</a>
            </div>
        @endif
    </form>
</x-guest-layout>
