<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Daily Win Board — Login</title>

    {{-- Open Graph --}}
    <meta property="og:title" content="Daily Win Board — Commit, Prioritise, and Track Your Wins">
    <meta property="og:description" content="A commitment-first, dopamine-driven daily board. Lock in your one non-negotiable, prioritise ruthlessly, and track your wins.">
    <meta property="og:image" content="https://life.drtakaful.com/images/og.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="https://life.drtakaful.com">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Daily Win Board">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Daily Win Board — Commit, Prioritise, and Track Your Wins">
    <meta name="twitter:description" content="A commitment-first, dopamine-driven daily board. Lock in your one non-negotiable, prioritise ruthlessly, and track your wins.">
    <meta name="twitter:image" content="https://life.drtakaful.com/images/og.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-[#F4F4F0] flex items-center justify-center p-6">
    <div class="card text-center max-w-md w-full" style="box-shadow: 6px 6px 0 #000;">
        <div class="mb-2 text-4xl">🏆</div>
        <h1 class="font-display text-3xl font-black mb-2">Daily Win Board</h1>
        <p class="text-[#6B6B6B] text-[15px] mb-8 leading-relaxed">
            Commitment-first, dopamine-driven.<br>
            One non-negotiable. Four tiers. Real wins.
        </p>
        <a href="{{ route('auth.google') }}" class="btn w-full justify-center text-[15px]">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z" fill="#4285F4"/>
                <path d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z" fill="#34A853"/>
                <path d="M3.964 10.71A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/>
                <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 6.29C4.672 4.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
            </svg>
            Continue with Google
        </a>
    </div>
</body>
</html>
