<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel POS') }} - Terminal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    @filamentStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --pos-primary: #6366f1;
            --pos-primary-hover: #4f46e5;
            --pos-bg: #f8fafc;
            --pos-panel: #ffffff;
            --pos-text: #0f172a;
            --pos-border: #e2e8f0;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --pos-bg: #020617;
                --pos-panel: #0f172a;
                --pos-text: #f8fafc;
                --pos-border: #1e293b;
            }
        }

        body {
            font-family: 'Outfit', 'Inter', sans-serif;
            background-color: var(--pos-bg);
            color: var(--pos-text);
            transition: all 0.3s ease;
        }

        /* Modern Scrollbar for Retail */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.08);
            border-radius: 20px;
        }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(248, 250, 252, 0.08);
        }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.15);
        }

        .shadow-retail {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
        }
        
        .shadow-retail-premium {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
        }

        .btn-retail-active:active { transform: scale(0.97); }
        
        [x-cloak] { display: none !important; }

        /* Smooth No-Scrollbar for Chips */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="antialiased h-full overflow-hidden">
    <div class="h-full flex flex-col">
        {{ $slot }}
    </div>

    @filamentScripts
    @livewireScripts
    
    <script>
        // Audio Notification Context
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        
        function playBeep(frequency = 440, duration = 0.1, volume = 0.1) {
            if (localStorage.getItem('pos_audio_enabled') === 'false') return;
            
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();

            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(frequency, audioCtx.currentTime);
            
            gainNode.gain.setValueAtTime(volume, audioCtx.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + duration);

            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);

            oscillator.start();
            oscillator.stop(audioCtx.currentTime + duration);
        }

        window.addEventListener('play-beep', event => {
            playBeep(event.detail.frequency || 440, event.detail.duration || 0.1);
        });
        window.addEventListener('sync-audio-setting', event => {
            localStorage.setItem('pos_audio_enabled', event.detail.enabled);
        });

        // Initialize audio setting
        if (localStorage.getItem('pos_audio_enabled') === null) {
            localStorage.setItem('pos_audio_enabled', 'true');
        }
    </script>
</body>
</html>
