<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f8fc">
    <title>Sign in · DocuChat AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-shell">
        <a class="brand login-brand" href="{{ route('login') }}" aria-label="DocuChat AI">
            <span class="brand-mark"><i class="bi bi-file-earmark-text-fill"></i><span></span></span>
            <span class="brand-name">DocuChat <b>AI</b></span>
        </a>

        <section class="login-card" aria-labelledby="login-title">
            <div class="login-heading">
                <span class="login-icon"><i class="bi bi-person-lock"></i></span>
                <div class="eyebrow"><span class="eyebrow-dot"></span> YOUR WORKSPACE</div>
                <h1 id="login-title">Welcome back</h1>
                <p>Sign in to continue to your documents.</p>
            </div>

            @if ($errors->any())
                <div class="login-alert" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="login-form">
                @csrf
                <div class="login-field">
                    <label for="email">Email address</label>
                    <div class="login-input-wrap {{ $errors->has('email') ? 'is-invalid' : '' }}">
                        <i class="bi bi-envelope"></i>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="username" required autofocus>
                    </div>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="login-field">
                    <label for="password">Password</label>
                    <div class="login-input-wrap {{ $errors->has('password') ? 'is-invalid' : '' }}">
                        <i class="bi bi-lock"></i>
                        <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required data-password-input>
                        <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false" data-password-toggle><i class="bi bi-eye"></i></button>
                    </div>
                    @error('password')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <label class="remember-option" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                    <span class="remember-check"><i class="bi bi-check"></i></span>
                    <span>Remember me</span>
                </label>

                <button class="login-submit" type="submit">Sign in <i class="bi bi-arrow-right"></i></button>
            </form>

            <div class="login-security"><i class="bi bi-shield-lock"></i> Your documents are private and secure</div>
        </section>
        <p class="login-footer">A clearer way to understand your documents.</p>
    </main>
</body>
</html>
