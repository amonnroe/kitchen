<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'KIT/CHEN - Autentikasi') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {
                            gold: '#9A5B13',
                            dark: '#0A0A0A'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FAFAFA; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 antialiased">
    <?= $this->renderSection('content') ?>
    <script>
        lucide.createIcons();
        function togglePassword(inputId, btnEl) {
            const input = document.getElementById(inputId);
            const iconEl = btnEl.querySelector('i');
            if (!input || !iconEl) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            iconEl.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
            lucide.createIcons();
        }
    </script>
</body>
</html>
