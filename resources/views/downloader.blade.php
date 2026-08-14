<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universal Social Media Downloader</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col justify-between antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Header / Navbar -->
    <header class="border-b border-slate-800/80 bg-slate-900/60 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 via-indigo-600 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-500/25">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                </div>
                <div>
                    <span class="text-lg font-bold tracking-tight text-white block leading-tight">MediaGrabber</span>
                    <span class="text-xs text-slate-400">Social Video &amp; Audio Downloader</span>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Fast &amp; Free
            </span>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-3xl w-full mx-auto px-4 sm:px-6 py-12">
        <div class="text-center space-y-3 mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                Download Any Video or Audio
            </h1>
            <p class="text-slate-400 text-sm sm:text-base max-w-lg mx-auto">
                Paste any link from YouTube, TikTok, Twitter/X, Instagram, Facebook, or Reddit to download in customized quality.
            </p>
            
            <!-- Supported Platform Tags -->
            <div class="flex flex-wrap items-center justify-center gap-2 pt-3 text-xs font-medium text-slate-400">
                <span class="px-3 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span> YouTube
                </span>
                <span class="px-3 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-pink-500"></span> TikTok
                </span>
                <span class="px-3 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span> Twitter / X
                </span>
                <span class="px-3 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-purple-500"></span> Instagram
                </span>
                <span class="px-3 py-1 rounded-lg bg-slate-900 border border-slate-800 text-slate-300 flex items-center gap-1.5 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span> Facebook
                </span>
            </div>
        </div>

        <!-- Download Card -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl shadow-black/60 relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-violet-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Error Alert -->
            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-red-500/10 border border-red-500/30 p-4 flex items-start space-x-3 text-red-300 text-sm">
                    <svg class="w-5 h-5 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="flex-1">
                        <strong class="font-semibold block text-red-200">Unable to process download</strong>
                        <ul class="list-disc list-inside mt-1 space-y-0.5 text-xs text-red-300/90">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form id="downloadForm" action="{{ route('downloader.process') }}" method="POST" class="space-y-6 relative">
                @csrf

                <!-- URL Input Field -->
                <div>
                    <label for="url" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                        Media URL
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                            </svg>
                        </div>
                        <input
                            type="url"
                            name="url"
                            id="url"
                            required
                            value="{{ old('url') }}"
                            placeholder="https://www.youtube.com/watch?v=..."
                            class="w-full pl-11 pr-4 py-3.5 bg-slate-950/80 border border-slate-700/80 rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm transition-all shadow-inner"
                        >
                    </div>
                </div>

                <!-- Format Selection -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                        Choose Format
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- MP4 Option -->
                        <label class="relative flex items-center p-4 rounded-2xl border border-slate-800 bg-slate-950/60 cursor-pointer hover:border-slate-700 transition-all has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-950/30 has-[:checked]:ring-1 has-[:checked]:ring-indigo-500/50">
                            <input type="radio" name="format" value="video" {{ old('format', 'video') === 'video' ? 'checked' : '' }} class="format-radio w-4 h-4 text-indigo-600 bg-slate-900 border-slate-700 focus:ring-indigo-500 focus:ring-offset-slate-950">
                            <div class="ml-3 flex flex-col">
                                <span class="text-sm font-semibold text-white">Video (MP4)</span>
                                <span class="text-xs text-slate-400">High definition video with audio</span>
                            </div>
                        </label>

                        <!-- MP3 Option -->
                        <label class="relative flex items-center p-4 rounded-2xl border border-slate-800 bg-slate-950/60 cursor-pointer hover:border-slate-700 transition-all has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-950/30 has-[:checked]:ring-1 has-[:checked]:ring-indigo-500/50">
                            <input type="radio" name="format" value="audio" {{ old('format') === 'audio' ? 'checked' : '' }} class="format-radio w-4 h-4 text-indigo-600 bg-slate-900 border-slate-700 focus:ring-indigo-500 focus:ring-offset-slate-950">
                            <div class="ml-3 flex flex-col">
                                <span class="text-sm font-semibold text-white">Audio (MP3)</span>
                                <span class="text-xs text-slate-400">High bitrate audio extraction</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Video Resolution Dropdown (Visible when Video format is selected) -->
                <div id="videoResolutionSection" class="{{ old('format', 'video') === 'video' ? '' : 'hidden' }}">
                    <label for="resolution" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                        Video Resolution
                    </label>
                    <div class="relative">
                        <select
                            name="resolution"
                            id="resolution"
                            class="w-full pl-4 pr-10 py-3.5 bg-slate-950/80 border border-slate-700/80 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm appearance-none transition-all cursor-pointer"
                        >
                            <option value="best" {{ old('resolution', 'best') === 'best' ? 'selected' : '' }}>Best Available Quality (Recommended)</option>
                            <option value="1080" {{ old('resolution') === '1080' ? 'selected' : '' }}>1080p (Full HD - 1920x1080)</option>
                            <option value="720" {{ old('resolution') === '720' ? 'selected' : '' }}>720p (HD - 1280x720)</option>
                            <option value="480" {{ old('resolution') === '480' ? 'selected' : '' }}>480p (Standard - 854x480)</option>
                            <option value="360" {{ old('resolution') === '360' ? 'selected' : '' }}>360p (Low Quality - 640x360)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Audio Bitrate Dropdown (Visible when Audio format is selected) -->
                <div id="audioBitrateSection" class="{{ old('format') === 'audio' ? '' : 'hidden' }}">
                    <label for="bitrate" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                        Audio Bitrate
                    </label>
                    <div class="relative">
                        <select
                            name="bitrate"
                            id="bitrate"
                            class="w-full pl-4 pr-10 py-3.5 bg-slate-950/80 border border-slate-700/80 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm appearance-none transition-all cursor-pointer"
                        >
                            <option value="best" {{ old('bitrate', 'best') === 'best' ? 'selected' : '' }}>Best Quality / Original (Recommended)</option>
                            <option value="320k" {{ old('bitrate') === '320k' ? 'selected' : '' }}>320 kbps (Extreme Quality)</option>
                            <option value="256k" {{ old('bitrate') === '256k' ? 'selected' : '' }}>256 kbps (Very High Quality)</option>
                            <option value="192k" {{ old('bitrate') === '192k' ? 'selected' : '' }}>192 kbps (High Quality)</option>
                            <option value="128k" {{ old('bitrate') === '128k' ? 'selected' : '' }}>128 kbps (Standard Quality)</option>
                            <option value="64k" {{ old('bitrate') === '64k' ? 'selected' : '' }}>64 kbps (Low Bitrate / Small Size)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    id="submitBtn"
                    class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-indigo-500 via-indigo-600 to-violet-600 hover:from-indigo-600 hover:to-violet-700 font-bold text-white text-sm shadow-xl shadow-indigo-600/25 transition-all transform active:scale-[0.99] flex items-center justify-center space-x-2 cursor-pointer"
                >
                    <svg id="btnIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <!-- Loading Spinner -->
                    <svg id="btnSpinner" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span id="btnText">Start Download</span>
                </button>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 py-6 text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} MediaGrabber. All rights reserved. For personal &amp; archival use only.</p>
    </footer>

    <!-- Form & Dropdown Toggle Script -->
    <script>
        const form = document.getElementById('downloadForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnIcon = document.getElementById('btnIcon');
        const btnSpinner = document.getElementById('btnSpinner');

        const formatRadios = document.querySelectorAll('.format-radio');
        const videoSection = document.getElementById('videoResolutionSection');
        const audioSection = document.getElementById('audioBitrateSection');

        function toggleQualitySections() {
            const selectedFormat = document.querySelector('.format-radio:checked')?.value;
            if (selectedFormat === 'audio') {
                videoSection.classList.add('hidden');
                audioSection.classList.remove('hidden');
            } else {
                videoSection.classList.remove('hidden');
                audioSection.classList.add('hidden');
            }
        }

        formatRadios.forEach(radio => {
            radio.addEventListener('change', toggleQualitySections);
        });

        // Initialize on load
        toggleQualitySections();

        form.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            btnIcon.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnText.textContent = 'Processing & Downloading...';

            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                btnIcon.classList.remove('hidden');
                btnSpinner.classList.add('hidden');
                btnText.textContent = 'Start Download';
            }, 12000);
        });
    </script>
</body>
</html>
