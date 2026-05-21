<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDeals - Car Dealership Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Lexend Deca', sans-serif;
            --color-primary: #165DFF;
            --color-primary-hover: #0E4BD9;
            --color-foreground: #080C1A;
            --color-secondary: #6A7686;
            --color-muted: #EFF2F7;
            --color-border: #F3F4F3;
            --color-card-grey: #F1F3F6;
            --color-success: #30B22D;
            --color-error: #ED6B60;
            --color-warning: #FED71F;
        }
        * { font-family: 'Lexend Deca', sans-serif; }
        .toast-enter { animation: slideUpFade 0.4s ease forwards; }
        @keyframes slideUpFade {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-white min-h-screen flex">
    @yield('content')

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
