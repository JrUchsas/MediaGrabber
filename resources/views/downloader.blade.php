<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <main class="max-w-3xl w-full mx-auto px-4 sm:px-6 py-10 sm:py-12">
        <div class="text-center space-y-3 mb-8 sm:mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                Download Any Video or Audio
            </h1>
            <p class="text-slate-400 text-sm sm:text-base max-w-lg mx-auto">
                Paste any link from YouTube, TikTok, Twitter/X, Instagram, Facebook, or Reddit to preview, customize, and download.
            </p>
            
            <!-- Supported Platform Tags -->
            <div class="flex flex-wrap items-center justify-center gap-2 pt-2 text-xs font-medium text-slate-400">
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
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl shadow-black/60 relative overflow-hidden space-y-6">
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-violet-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Error Alert -->
            @if ($errors->any())
                <div class="rounded-2xl bg-red-500/10 border border-red-500/30 p-4 flex items-start space-x-3 text-red-300 text-sm">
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
                <input type="hidden" name="download_id" id="download_id" value="">

                <!-- URL Input Field & Fetch Button Container -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="url" class="block text-xs font-bold uppercase tracking-wider text-slate-300">
                            Media URL
                        </label>
                        <!-- Change link button when preview is active -->
                        <button type="button" id="clearLinkBtn" class="hidden text-xs text-indigo-400 hover:text-indigo-300 font-semibold cursor-pointer transition-all">
                            Change / Clear Link
                        </button>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <div class="relative flex-1">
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
                        <button
                            type="button"
                            id="fetchInfoBtn"
                            class="px-5 py-3.5 rounded-2xl bg-slate-800 hover:bg-slate-700 border border-slate-700 font-semibold text-slate-200 text-sm transition-all flex items-center justify-center space-x-2 shrink-0 cursor-pointer"
                        >
                            <svg id="fetchIcon" class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg id="fetchSpinner" class="animate-spin h-4 w-4 text-indigo-400 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span id="fetchText">Preview Info</span>
                        </button>
                    </div>
                    <!-- Empty URL Warning Message -->
                    <p id="urlWarningMsg" class="hidden text-xs text-amber-400 font-semibold mt-2 flex items-center gap-1.5 animate-pulse">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <span>Please paste a link first!</span>
                    </p>
                </div>

                <!-- Interactive Media Preview Card -->
                <div id="previewCard" class="hidden rounded-2xl bg-slate-950/90 border border-indigo-500/30 p-4 transition-all animate-fade-in shadow-xl">
                    <div class="flex flex-col sm:flex-row gap-4 items-start">
                        <!-- Thumbnail with Duration Overlay -->
                        <div class="relative rounded-xl overflow-hidden bg-slate-900 shrink-0 w-full sm:w-48 aspect-video border border-slate-800">
                            <img id="previewThumbnail" src="" alt="Media Thumbnail" class="w-full h-full object-cover">
                            <span id="previewDuration" class="absolute bottom-2 right-2 text-[11px] font-bold px-2 py-0.5 rounded-md bg-black/80 text-white backdrop-blur-sm">
                                00:00
                            </span>
                        </div>
                        <!-- Metadata Info -->
                        <div class="flex-1 min-w-0 space-y-2">
                            <div class="flex items-center gap-2">
                                <span id="previewPlatform" class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                    Platform
                                </span>
                                <span id="previewUploader" class="text-xs text-slate-400 truncate"></span>
                            </div>
                            <h3 id="previewTitle" class="text-sm font-bold text-white leading-snug line-clamp-2"></h3>
                            <!-- Available Resolutions Badges -->
                            <div class="pt-1">
                                <span class="text-[11px] text-slate-400 block mb-1 font-medium">Available Video Qualities:</span>
                                <div id="previewResolutions" class="flex flex-wrap gap-1.5"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Filename Input -->
                <div>
                    <label for="custom_filename" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                        Custom Filename <span class="text-slate-500 font-normal lowercase">(optional - leave blank to keep original title)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="custom_filename"
                            id="custom_filename"
                            value="{{ old('custom_filename') }}"
                            placeholder="e.g. My Favorite Track, Highlight Reel..."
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
                                <span class="text-xs text-slate-400">High quality audio only (MP3)</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Video Resolution Dropdown -->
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

                <!-- Audio Bitrate Dropdown -->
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
                            <option value="best" {{ old('bitrate', 'best') === 'best' ? 'selected' : '' }}>Best Available Quality (Recommended)</option>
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

                <!-- Live Real-Time Download Progress Card (Feature 2) -->
                <div id="liveProgressContainer" class="hidden rounded-2xl bg-slate-950/90 border border-indigo-500/40 p-5 space-y-3 shadow-2xl transition-all animate-fade-in">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="relative flex h-2.5 w-2.5">
                                <span id="progressPulseDot" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                <span id="progressDot" class="relative inline-flex rounded-full h-2.5 w-2.5 bg-indigo-500"></span>
                            </span>
                            <span id="liveProgressStatus" class="text-xs font-bold uppercase tracking-wider text-slate-200">
                                Connecting to stream...
                            </span>
                        </div>
                        <span id="liveProgressPercent" class="text-sm font-extrabold text-indigo-400">
                            0%
                        </span>
                    </div>

                    <!-- Progress Bar Track -->
                    <div class="w-full bg-slate-900 rounded-full h-3.5 p-0.5 overflow-hidden border border-slate-800 shadow-inner">
                        <div id="liveProgressBar" class="bg-gradient-to-r from-indigo-500 via-indigo-600 to-violet-500 h-full rounded-full transition-all duration-300 ease-out shadow-lg" style="width: 5%"></div>
                    </div>

                    <!-- Live Stats Details (Speed) -->
                    <div class="flex items-center justify-between text-xs text-slate-400 pt-1">
                        <div class="flex items-center space-x-1.5">
                            <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <span id="liveProgressSpeed">Speed: Calculating...</span>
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

    <!-- Interactive Scripts -->
    <script>
        const form = document.getElementById('downloadForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnIcon = document.getElementById('btnIcon');
        const btnSpinner = document.getElementById('btnSpinner');
        const downloadIdInput = document.getElementById('download_id');

        const urlInput = document.getElementById('url');
        const urlWarningMsg = document.getElementById('urlWarningMsg');
        const fetchInfoBtn = document.getElementById('fetchInfoBtn');
        const clearLinkBtn = document.getElementById('clearLinkBtn');
        const fetchIcon = document.getElementById('fetchIcon');
        const fetchSpinner = document.getElementById('fetchSpinner');
        const fetchText = document.getElementById('fetchText');

        const previewCard = document.getElementById('previewCard');
        const previewThumbnail = document.getElementById('previewThumbnail');
        const previewDuration = document.getElementById('previewDuration');
        const previewPlatform = document.getElementById('previewPlatform');
        const previewUploader = document.getElementById('previewUploader');
        const previewTitle = document.getElementById('previewTitle');
        const previewResolutions = document.getElementById('previewResolutions');

        const formatRadios = document.querySelectorAll('.format-radio');
        const videoSection = document.getElementById('videoResolutionSection');
        const audioSection = document.getElementById('audioBitrateSection');

        // Progress elements
        const liveProgressContainer = document.getElementById('liveProgressContainer');
        const liveProgressStatus = document.getElementById('liveProgressStatus');
        const liveProgressPercent = document.getElementById('liveProgressPercent');
        const liveProgressBar = document.getElementById('liveProgressBar');
        const liveProgressSpeed = document.getElementById('liveProgressSpeed');
        const progressDot = document.getElementById('progressDot');
        const progressPulseDot = document.getElementById('progressPulseDot');

        let progressInterval = null;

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

        // Initialize quality section
        toggleQualitySections();

        // AJAX Metadata Preview Fetcher
        async function fetchMediaInfo() {
            const url = urlInput.value.trim();
            if (!url) {
                urlWarningMsg.classList.remove('hidden');
                urlInput.classList.add('ring-2', 'ring-amber-500', 'border-amber-500');
                urlInput.focus();
                return;
            }

            // Clear warning
            urlWarningMsg.classList.add('hidden');
            urlInput.classList.remove('ring-2', 'ring-amber-500', 'border-amber-500');

            fetchInfoBtn.disabled = true;
            fetchIcon.classList.add('hidden');
            fetchSpinner.classList.remove('hidden');
            fetchText.textContent = 'Fetching...';

            try {
                const response = await fetch("{{ route('downloader.info') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify({ url: url })
                });

                const result = await response.json();

                if (result.success && result.data) {
                    const data = result.data;

                    previewThumbnail.src = data.thumbnail || '';
                    previewDuration.textContent = data.duration || '';
                    previewPlatform.textContent = data.platform || 'Media';
                    previewUploader.textContent = data.uploader || '';
                    previewTitle.textContent = data.title || '';

                    // Populate resolution badges
                    previewResolutions.innerHTML = '';
                    if (data.resolutions && data.resolutions.length > 0) {
                        data.resolutions.forEach(res => {
                            const height = typeof res === 'object' && res !== null ? res.height : res;
                            const badge = document.createElement('span');
                            badge.className = 'px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20';
                            badge.textContent = `${height}p`;
                            previewResolutions.appendChild(badge);
                        });
                    } else {
                        previewResolutions.innerHTML = '<span class="text-xs text-slate-500">Auto stream quality</span>';
                    }

                    // Show Preview Card
                    previewCard.classList.remove('hidden');

                    // Hide "Preview Info" button and show "Change / Clear Link"
                    fetchInfoBtn.classList.add('hidden');
                    clearLinkBtn.classList.remove('hidden');
                }
            } catch (err) {
                console.error('Failed to preview media info:', err);
            } finally {
                fetchInfoBtn.disabled = false;
                fetchIcon.classList.remove('hidden');
                fetchSpinner.classList.add('hidden');
                fetchText.textContent = 'Preview Info';
            }
        }

        fetchInfoBtn.addEventListener('click', fetchMediaInfo);

        // Auto fetch preview on paste
        urlInput.addEventListener('paste', () => {
            setTimeout(fetchMediaInfo, 100);
        });

        // If user types, clear warning message
        urlInput.addEventListener('input', () => {
            urlWarningMsg.classList.add('hidden');
            urlInput.classList.remove('ring-2', 'ring-amber-500', 'border-amber-500');
            if (previewCard.classList.contains('hidden')) {
                fetchInfoBtn.classList.remove('hidden');
                clearLinkBtn.classList.add('hidden');
            }
        });

        // Change / Clear Link handler
        clearLinkBtn.addEventListener('click', () => {
            urlInput.value = '';
            urlInput.focus();
            urlWarningMsg.classList.add('hidden');
            urlInput.classList.remove('ring-2', 'ring-amber-500', 'border-amber-500');
            previewCard.classList.add('hidden');
            clearLinkBtn.classList.add('hidden');
            fetchInfoBtn.classList.remove('hidden');
            stopProgressTracking();
            liveProgressContainer.classList.add('hidden');
        });

        // Real-Time Progress Tracker (Feature 2)
        function startProgressTracking(downloadId) {
            liveProgressContainer.classList.remove('hidden');
            liveProgressBar.style.width = '10%';
            liveProgressPercent.textContent = '10%';
            liveProgressStatus.textContent = 'Initializing stream extractor...';
            liveProgressSpeed.textContent = 'Speed: Calculating...';

            progressDot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-indigo-500';
            progressPulseDot.className = 'animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75';

            if (progressInterval) clearInterval(progressInterval);

            progressInterval = setInterval(async () => {
                try {
                    const res = await fetch(`/progress/${downloadId}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (data && data.success) {
                        const percent = data.percent || 0;
                        liveProgressBar.style.width = `${Math.max(5, percent)}%`;
                        liveProgressPercent.textContent = `${percent}%`;
                        liveProgressStatus.textContent = data.text || 'Processing download...';
                        
                        if (data.speed) {
                            liveProgressSpeed.textContent = `Speed: ${data.speed}`;
                        }

                        if (data.stage === 'completed' || percent >= 100) {
                            liveProgressBar.style.width = '100%';
                            liveProgressPercent.textContent = '100%';
                            liveProgressStatus.textContent = 'Complete! Saving file to your device...';
                            if (data.speed && !data.speed.includes('Completed')) {
                                liveProgressSpeed.textContent = `Speed: ${data.speed}`;
                            }
                            progressDot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500';
                            progressPulseDot.className = 'hidden';
                            stopProgressTracking();

                            setTimeout(() => {
                                submitBtn.disabled = false;
                                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                                btnIcon.classList.remove('hidden');
                                btnSpinner.classList.add('hidden');
                                btnText.textContent = 'Start Download';
                            }, 3000);
                        } else if (data.stage === 'error') {
                            liveProgressStatus.textContent = 'Download error occurred.';
                            progressDot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500';
                            progressPulseDot.className = 'hidden';
                            stopProgressTracking();
                            resetSubmitBtn();
                        }
                    }
                } catch (e) {
                    console.error('Progress poll error:', e);
                }
            }, 400);
        }

        function stopProgressTracking() {
            if (progressInterval) {
                clearInterval(progressInterval);
                progressInterval = null;
            }
        }

        function resetSubmitBtn() {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
            btnIcon.classList.remove('hidden');
            btnSpinner.classList.add('hidden');
            btnText.textContent = 'Start Download';
        }

        form.addEventListener('submit', () => {
            const downloadId = 'dl_' + Date.now() + '_' + Math.random().toString(36).substring(2, 9);
            downloadIdInput.value = downloadId;

            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            btnIcon.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnText.textContent = 'Processing & Downloading...';

            startProgressTracking(downloadId);

            // Safety fallback timeout
            setTimeout(() => {
                resetSubmitBtn();
            }, 90000);
        });
    </script>
</body>
</html>
