<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Project Showcase') }} - @yield('title', 'Home')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles -->
    <style>
        :root {
            --color-primary-light: #d0efef;
            --color-primary-medium: #aee3e0;
            --color-primary-dark: #5da9b0;
            --color-accent: #2c6a74;
        }

        .bg-primary-light { background-color: var(--color-primary-light); }
        .bg-primary-medium { background-color: var(--color-primary-medium); }
        .bg-primary-dark { background-color: var(--color-primary-dark); }
        .bg-accent { background-color: var(--color-accent); }

        .text-primary-light { color: var(--color-primary-light); }
        .text-primary-medium { color: var(--color-primary-medium); }
        .text-primary-dark { color: var(--color-primary-dark); }
        .text-accent { color: var(--color-accent); }

        .border-primary-light { border-color: var(--color-primary-light); }
        .border-primary-medium { border-color: var(--color-primary-medium); }
        .border-primary-dark { border-color: var(--color-primary-dark); }
        .border-accent { border-color: var(--color-accent); }

        /* Modern animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        .animate-gradient {
            background-size: 200% 200%;
            animation: gradientShift 3s ease infinite;
        }

        /* Modern card effects */
        .modern-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.1),
                0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modern-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.15),
                0 8px 16px rgba(0, 0, 0, 0.1);
        }

        /* Beautiful modern texture */
        .modern-texture {
            background:
                radial-gradient(circle at 25% 25%, rgba(208, 239, 239, 0.4) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(174, 227, 224, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(93, 169, 176, 0.2) 0%, transparent 50%),
                linear-gradient(135deg, rgba(44, 186, 116, 0.1) 0%, transparent 50%),
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 10px,
                    rgba(208, 239, 239, 0.03) 10px,
                    rgba(208, 239, 239, 0.03) 20px
                ),
                repeating-linear-gradient(
                    -45deg,
                    transparent,
                    transparent 10px,
                    rgba(174, 227, 224, 0.03) 10px,
                    rgba(174, 227, 224, 0.03) 20px
                );
            background-size: 100% 100%, 100% 100%, 100% 100%, 100% 100%, 40px 40px, 40px 40px;
            background-position: 0 0, 0 0, 0 0, 0 0, 0 0, 20px 20px;
        }

        /* Gradient backgrounds */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .accent-gradient {
            background: linear-gradient(135deg, var(--color-accent), var(--color-primary-dark));
        }

        .primary-gradient {
            background: linear-gradient(135deg, var(--color-primary-light), var(--color-primary-medium));
        }

        /* Modern floating elements */
        .floating-element {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            opacity: 0.6;
        }

        .float-1 {
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(208, 239, 239, 0.6) 0%, transparent 70%);
            top: 10%;
            left: 5%;
            animation: float 8s ease-in-out infinite;
        }

        .float-2 {
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(44, 186, 116, 0.5) 0%, transparent 70%);
            top: 20%;
            right: 10%;
            animation: float 10s ease-in-out infinite reverse;
        }

        .float-3 {
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, rgba(93, 169, 176, 0.4) 0%, transparent 70%);
            bottom: 30%;
            left: 15%;
            animation: float 12s ease-in-out infinite;
        }

        .float-4 {
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(174, 227, 224, 0.5) 0%, transparent 70%);
            bottom: 15%;
            right: 5%;
            animation: float 9s ease-in-out infinite reverse;
        }

        /* Modern button styles */
        .modern-btn {
            background: linear-gradient(135deg, var(--color-accent), var(--color-primary-dark));
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .modern-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(44, 186, 116, 0.3);
        }

        .modern-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .modern-btn:hover::before {
            left: 100%;
        }

        .secondary-btn {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid var(--color-primary-dark);
            color: var(--color-primary-dark);
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .secondary-btn:hover {
            background: var(--color-primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(93, 169, 176, 0.3);
        }

        /* Modern text effects */
        .gradient-text {
            background: linear-gradient(135deg, var(--color-primary-dark), var(--color-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .glow-text {
            text-shadow: 0 0 20px rgba(44, 186, 116, 0.5);
        }

        /* Modern layout */
        .modern-grid {
            display: grid;
            grid-template-rows: auto 1fr auto;
            height: 100vh;
            gap: 2rem;
        }

        /* Modern navigation */
        .modern-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Modern stats */
        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        /* Line clamp utility */
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="font-sans antialiased">
    
    <!-- Page Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>
{{--  --}}

</body>
</html>
