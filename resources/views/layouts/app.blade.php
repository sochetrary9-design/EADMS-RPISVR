<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Administrative Document Management System - RPITSSVR') }}</title>
    <!-- ប្រើ Tailwind CSS តាមរយៈ CDN សម្រាប់ភាពរហ័សក្នុងថ្ងៃនេះ -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; }
    </style>
    <style id="global-font-scaling">
        :root { --ts: 1; }
        body, p, span, div, a, input, select, textarea, label, button, table, th, td, h1, h2, h3, h4, h5, h6 {
            font-size: calc(15px * var(--ts)) !important;
            transition: font-size 0.2s ease-out, line-height 0.2s ease-out;
        }
    </style>
    
    <script>
        window.updateTextScale = function(val) {
            document.documentElement.style.setProperty('--ts', val / 100);
        };
        (function() {
            const saved = localStorage.getItem('customTextSize');
            if (saved) {
                window.updateTextScale(saved);
            }
        })();
    </script>
</head>
<body class="bg-[#E3F2FD] min-h-screen">
    <!-- Navbar -->
    <nav class="bg-primary text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-2xl font-bold tracking-wider">🏛️ RPITSSVR - EDMS</span>
                <span class="text-xs bg-[#015e46] px-2 py-1 rounded">{{ __('Electronic Administrative Document Management System') }}</span>
            </div>
            <div>
                <span class="text-sm">{{ __('Hello, Administrative Officer!') }}</span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-6 bg-[#E3F2FD]">
        <!-- បង្ហាញសារជោគជ័យ ឬបរាជ័យ (Alert Messages) -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>