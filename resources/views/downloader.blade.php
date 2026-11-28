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
            <form id="downloadForm" action="{{ route('downloader.process') }}" method="POST" target="download_iframe" autocomplete="off" class="space-y-6 relative">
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
                                autocomplete="off"
                                value="{{ $errors->any() ? old('url') : '' }}"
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
                    <!-- Preview Error Message -->
                    <div id="previewErrorMsg" class="hidden mt-2 rounded-xl bg-red-500/10 border border-red-500/30 px-3.5 py-2.5 text-xs text-red-300 flex items-start gap-2">
                        <svg class="w-4 h-4 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span id="previewErrorText" class="break-words"></span>
                    </div>
                </div>

                <!-- Interactive Media Preview Card (Feature 1 & Feature 4 Utilities) -->
                <div id="previewCard" class="hidden rounded-2xl bg-slate-950/90 border border-indigo-500/30 p-5 space-y-4 transition-all animate-fade-in shadow-xl">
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

                    <!-- Feature 4: Extra Media Utilities Bar (Thumbnail & Subtitles) -->
                    <div class="pt-3 border-t border-slate-800/80 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-indigo-400 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                </svg>
                                Extra Media Utilities
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- HD Thumbnail Downloader Button -->
                            <button
                                type="button"
                                id="downloadThumbnailBtn"
                                class="p-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700/80 text-left flex items-center justify-between group transition-all cursor-pointer shadow-sm"
                            >
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center shrink-0 border border-indigo-500/20 group-hover:scale-105 transition-transform">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-white block">HD Thumbnail</span>
                                        <span class="text-[11px] text-slate-400">Save full resolution image</span>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                            </button>

                            <!-- Subtitles Downloader Panel -->
                            <div class="p-3 rounded-xl bg-slate-900 border border-slate-700/80 space-y-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 rounded-lg bg-violet-500/10 text-violet-400 flex items-center justify-center shrink-0 border border-violet-500/20">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-xs font-bold text-white">Subtitles / Captions</span>
                                    </div>
                                </div>

                                <div id="subtitlesAvailableContainer" class="space-y-2">
                                    <div class="flex gap-2">
                                        <select
                                            id="subtitlesLanguageSelect"
                                            class="flex-1 px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-500 cursor-pointer"
                                        >
                                            <option value="">Select language...</option>
                                        </select>
                                        <select
                                            id="subtitlesFormatSelect"
                                            class="w-20 px-2 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-500 cursor-pointer font-medium"
                                        >
                                            <option value="srt">.SRT</option>
                                            <option value="vtt">.VTT</option>
                                        </select>
                                    </div>
                                    <button
                                        type="button"
                                        id="downloadSubtitlesBtn"
                                        class="w-full py-1.5 px-3 rounded-lg bg-violet-600 hover:bg-violet-500 text-white font-semibold text-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer shadow"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                        <span>Download Subtitles</span>
                                    </button>
                                </div>

                                <div id="noSubtitlesNotice" class="hidden text-[11px] text-slate-500 italic py-1">
                                    No subtitles or closed captions found for this media.
                                </div>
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
                            autocomplete="off"
                            value="{{ $errors->any() ? old('custom_filename') : '' }}"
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
                    <div class="mt-2.5 flex items-center gap-1.5 text-xs text-emerald-400 font-medium">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Includes embedded HD Cover Art &amp; ID3 metadata (Artist, Title, Album)</span>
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

            <!-- Hidden Utility Forms for direct POST downloads -->
            <iframe name="download_iframe" id="download_iframe" class="hidden" style="display:none; width:0; height:0;"></iframe>

            <form id="thumbnailDownloadForm" action="{{ route('downloader.thumbnail') }}" method="POST" target="download_iframe" class="hidden">
                @csrf
                <input type="hidden" name="url" id="thumbUrlInput" value="">
                <input type="hidden" name="custom_filename" id="thumbFilenameInput" value="">
            </form>

            <form id="subtitlesDownloadForm" action="{{ route('downloader.subtitles') }}" method="POST" target="download_iframe" class="hidden">
                @csrf
                <input type="hidden" name="url" id="subUrlInput" value="">
                <input type="hidden" name="lang" id="subLangInput" value="">
                <input type="hidden" name="format" id="subFormatInput" value="">
                <input type="hidden" name="custom_filename" id="subFilenameInput" value="">
            </form>
        </div>

        <!-- Feature 8: Recent Downloads History Tray -->
        <div id="historySection" class="mt-8 bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-2xl p-5 sm:p-6 shadow-2xl transition-all">
            <div class="flex items-center justify-between pb-4 border-b border-slate-800/80 mb-4">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-white tracking-wide">Recent Downloads</h3>
                            <span id="historyCountBadge" class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-slate-800 text-slate-400 border border-slate-700">0</span>
                        </div>
                        <p class="text-xs text-slate-400">Quickly re-download or manage your recently saved media</p>
                    </div>
                </div>
                <button type="button" id="clearHistoryBtn" class="hidden text-xs text-slate-400 hover:text-red-400 transition-colors flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg hover:bg-red-500/10 border border-transparent hover:border-red-500/20 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    <span>Clear All</span>
                </button>
            </div>

            <!-- Filter Tabs (Feature 8) -->
            <div id="historyFilterTabs" class="hidden flex items-center gap-2 mb-4">
                <button type="button" onclick="setHistoryFilter('all')" id="filterTabAll" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-600 text-white shadow-sm transition-all flex items-center gap-1.5 cursor-pointer">
                    <span>All</span> (<span id="countFilterAll">0</span>)
                </button>
                <button type="button" onclick="setHistoryFilter('video')" id="filterTabVideo" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60 transition-all flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span>Videos</span> (<span id="countFilterVideo">0</span>)
                </button>
                <button type="button" onclick="setHistoryFilter('audio')" id="filterTabAudio" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60 transition-all flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                    </svg>
                    <span>Audios</span> (<span id="countFilterAudio">0</span>)
                </button>
            </div>

            <!-- Empty State -->
            <div id="historyEmptyState" class="py-8 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-800/80 border border-slate-700 flex items-center justify-center mx-auto text-slate-500 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-300">No recent downloads yet</p>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Media you download will be saved here in your browser for instant one-click access.</p>
            </div>

            <!-- Grid of recent items -->
            <div id="historyListContainer" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Populated dynamically via JS -->
            </div>
        </div>
    </main>

    <!-- Toast Notification -->
    <div id="toastNotification" class="fixed bottom-6 right-6 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none z-50 flex items-center gap-2 bg-slate-900 border border-slate-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-2xl">
        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span id="toastMessage">URL copied to clipboard!</span>
    </div>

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
        const customFilenameInput = document.getElementById('custom_filename');

        const urlInput = document.getElementById('url');
        const urlWarningMsg = document.getElementById('urlWarningMsg');
        const previewErrorMsg = document.getElementById('previewErrorMsg');
        const previewErrorText = document.getElementById('previewErrorText');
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

        // Extra Media Utilities Elements (Feature 4)
        const downloadThumbnailBtn = document.getElementById('downloadThumbnailBtn');
        const subtitlesLanguageSelect = document.getElementById('subtitlesLanguageSelect');
        const subtitlesFormatSelect = document.getElementById('subtitlesFormatSelect');
        const downloadSubtitlesBtn = document.getElementById('downloadSubtitlesBtn');
        const subtitlesAvailableContainer = document.getElementById('subtitlesAvailableContainer');
        const noSubtitlesNotice = document.getElementById('noSubtitlesNotice');

        const thumbnailDownloadForm = document.getElementById('thumbnailDownloadForm');
        const thumbUrlInput = document.getElementById('thumbUrlInput');
        const thumbFilenameInput = document.getElementById('thumbFilenameInput');

        const subtitlesDownloadForm = document.getElementById('subtitlesDownloadForm');
        const subUrlInput = document.getElementById('subUrlInput');
        const subLangInput = document.getElementById('subLangInput');
        const subFormatInput = document.getElementById('subFormatInput');
        const subFilenameInput = document.getElementById('subFilenameInput');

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
        let currentMediaMetadata = null;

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
            previewErrorMsg.classList.add('hidden');
            previewErrorText.textContent = '';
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
                    currentMediaMetadata = { ...data, url: url };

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

                    // Populate Subtitles (Feature 4)
                    subtitlesLanguageSelect.innerHTML = '<option value="">Select language...</option>';
                    if (data.subtitles && data.subtitles.length > 0) {
                        subtitlesAvailableContainer.classList.remove('hidden');
                        noSubtitlesNotice.classList.add('hidden');

                        data.subtitles.forEach(track => {
                            const opt = document.createElement('option');
                            opt.value = track.code;
                            opt.textContent = track.name;
                            subtitlesLanguageSelect.appendChild(opt);
                        });

                        // Select English or first available if present
                        const preferred = data.subtitles.find(s => s.code.startsWith('en')) || data.subtitles[0];
                        if (preferred) {
                            subtitlesLanguageSelect.value = preferred.code;
                        }
                    } else {
                        subtitlesAvailableContainer.classList.add('hidden');
                        noSubtitlesNotice.classList.remove('hidden');
                    }

                    // Show Preview Card
                    previewCard.classList.remove('hidden');

                    // Hide "Preview Info" button and show "Change / Clear Link"
                    fetchInfoBtn.classList.add('hidden');
                    clearLinkBtn.classList.remove('hidden');
                } else {
                    previewErrorText.textContent = result?.message || 'Unable to preview media from this link.';
                    previewErrorMsg.classList.remove('hidden');
                }
            } catch (err) {
                console.error('Failed to preview media info:', err);
                previewErrorText.textContent = 'Unable to preview media info. Please try again.';
                previewErrorMsg.classList.remove('hidden');
            } finally {
                fetchInfoBtn.disabled = false;
                fetchIcon.classList.remove('hidden');
                fetchSpinner.classList.add('hidden');
                fetchText.textContent = 'Preview Info';
            }
        }

        fetchInfoBtn.addEventListener('click', fetchMediaInfo);

        // If user types or pastes, clear warning message
        urlInput.addEventListener('input', () => {
            urlWarningMsg.classList.add('hidden');
            previewErrorMsg.classList.add('hidden');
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

        // HD Thumbnail One-Click Download (Feature 4)
        downloadThumbnailBtn.addEventListener('click', () => {
            const url = urlInput.value.trim();
            if (!url) return;

            thumbUrlInput.value = url;
            thumbFilenameInput.value = customFilenameInput.value.trim();
            thumbnailDownloadForm.submit();
        });

        // Subtitles Download (Feature 4)
        downloadSubtitlesBtn.addEventListener('click', () => {
            const url = urlInput.value.trim();
            const lang = subtitlesLanguageSelect.value;
            const format = subtitlesFormatSelect.value;

            if (!url || !lang) {
                alert('Please select a subtitle language track first.');
                return;
            }

            subUrlInput.value = url;
            subLangInput.value = lang;
            subFormatInput.value = format;
            subFilenameInput.value = customFilenameInput.value.trim();
            subtitlesDownloadForm.submit();
        });

        // Real-Time Progress Tracker (Feature 2)
        let isPolling = false;
        let currentMaxPercent = 5;

        function stopProgressTracking() {
            if (progressInterval) {
                clearInterval(progressInterval);
                progressInterval = null;
            }
            isPolling = false;
            currentMaxPercent = 5;
        }

        function extractYouTubeId(url) {
            try {
                const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
                const match = url.match(regExp);
                return (match && match[2].length === 11) ? match[2] : null;
            } catch {
                return null;
            }
        }

        function getPlatformDetails(url, platformName = '') {
            let name = platformName;
            if (!name || name === 'Media') {
                try {
                    const u = new URL(url);
                    const host = u.hostname.toLowerCase();
                    if (host.includes('youtube.com') || host.includes('youtu.be')) name = 'YouTube';
                    else if (host.includes('tiktok.com')) name = 'TikTok';
                    else if (host.includes('facebook.com') || host.includes('fb.watch')) name = 'Facebook';
                    else if (host.includes('instagram.com')) name = 'Instagram';
                    else if (host.includes('twitter.com') || host.includes('x.com')) name = 'Twitter / X';
                    else if (host.includes('reddit.com')) name = 'Reddit';
                    else if (host.includes('vimeo.com')) name = 'Vimeo';
                    else if (host.includes('soundcloud.com')) name = 'SoundCloud';
                    else name = 'Media';
                } catch {
                    name = 'Media';
                }
            }

            const styles = {
                'YouTube': { badgeClass: 'bg-red-500/20 text-red-400 border-red-500/30', dot: 'bg-red-500' },
                'TikTok': { badgeClass: 'bg-pink-500/20 text-pink-400 border-pink-500/30', dot: 'bg-pink-500' },
                'Instagram': { badgeClass: 'bg-purple-500/20 text-purple-400 border-purple-500/30', dot: 'bg-purple-500' },
                'Twitter / X': { badgeClass: 'bg-sky-500/20 text-sky-400 border-sky-500/30', dot: 'bg-sky-500' },
                'Twitter': { badgeClass: 'bg-sky-500/20 text-sky-400 border-sky-500/30', dot: 'bg-sky-500' },
                'Facebook': { badgeClass: 'bg-blue-500/20 text-blue-400 border-blue-500/30', dot: 'bg-blue-500' },
                'Reddit': { badgeClass: 'bg-orange-500/20 text-orange-400 border-orange-500/30', dot: 'bg-orange-500' },
                'Vimeo': { badgeClass: 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30', dot: 'bg-cyan-500' },
                'SoundCloud': { badgeClass: 'bg-amber-500/20 text-amber-400 border-amber-500/30', dot: 'bg-amber-500' }
            };

            const matched = styles[name] || { badgeClass: 'bg-indigo-500/20 text-indigo-400 border-indigo-500/30', dot: 'bg-indigo-500' };

            return {
                name: name,
                badgeClass: matched.badgeClass,
                dot: matched.dot
            };
        }

        function getEffectiveThumbnail(url, explicitThumb = '') {
            if (explicitThumb && explicitThumb.trim() !== '') {
                return explicitThumb;
            }
            const ytId = extractYouTubeId(url);
            if (ytId) {
                return `https://i.ytimg.com/vi/${ytId}/hqdefault.jpg`;
            }
            return '';
        }

        function startProgressTracking(downloadId, downloadMeta = {}) {
            stopProgressTracking();
            currentMaxPercent = 5;
            let pollCount = 0;

            liveProgressContainer.classList.remove('hidden');
            liveProgressBar.style.width = '5%';
            liveProgressPercent.textContent = '5%';
            liveProgressStatus.textContent = 'Connecting to media server...';
            liveProgressSpeed.textContent = 'Speed: Calculating...';

            progressDot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-indigo-500';
            progressPulseDot.className = 'animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75';

            progressInterval = setInterval(async () => {
                if (!progressInterval || isPolling) return;
                isPolling = true;
                pollCount++;

                if (pollCount > 90) {
                    stopProgressTracking();
                    liveProgressStatus.textContent = 'Download timed out. Please try again.';
                    progressDot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500';
                    progressPulseDot.className = 'hidden';
                    resetSubmitBtn();
                    return;
                }

                try {
                    const res = await fetch(`/progress/${downloadId}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (data && data.success) {
                        if (!progressInterval) return;

                        const rawPercent = data.percent || 0;
                        currentMaxPercent = Math.max(currentMaxPercent, rawPercent);

                        liveProgressBar.style.width = `${currentMaxPercent}%`;
                        liveProgressPercent.textContent = `${currentMaxPercent}%`;
                        liveProgressStatus.textContent = data.text || 'Processing download...';
                        
                        if (data.speed) {
                            liveProgressSpeed.textContent = `Speed: ${data.speed}`;
                        }

                        if (data.stage === 'completed' || currentMaxPercent >= 100) {
                            stopProgressTracking();

                            liveProgressBar.style.width = '100%';
                            liveProgressPercent.textContent = '100%';
                            liveProgressStatus.textContent = 'Complete! Saving file to your device...';
                            if (data.speed && !data.speed.includes('Completed')) {
                                liveProgressSpeed.textContent = `Speed: ${data.speed}`;
                            }
                            progressDot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500';
                            progressPulseDot.className = 'hidden';

                            // Trigger direct file download
                            if (data.file_url) {
                                const dlLink = document.createElement('a');
                                dlLink.href = data.file_url;
                                dlLink.style.display = 'none';
                                document.body.appendChild(dlLink);
                                dlLink.click();
                                setTimeout(() => dlLink.remove(), 2000);
                            }

                            // Save to Recent Downloads History (Feature 8)
                            try {
                                const finalUrl = downloadMeta.url || urlInput.value.trim();
                                const finalFormat = downloadMeta.format || document.querySelector('.format-radio:checked')?.value || 'video';
                                const finalResolution = downloadMeta.resolution || document.getElementById('resolution').value;
                                const finalBitrate = downloadMeta.bitrate || document.getElementById('bitrate').value;
                                const qualityLabel = finalFormat === 'audio' 
                                    ? (finalBitrate === 'best' ? '320kbps MP3' : `${finalBitrate} MP3`)
                                    : (finalResolution === 'best' ? '1080p MP4' : `${finalResolution}p MP4`);

                                const finalTitle = data.title || downloadMeta.title || downloadMeta.customFilename || previewTitle.textContent.trim() || 'Downloaded Media';
                                const finalThumb = getEffectiveThumbnail(finalUrl, data.thumbnail || downloadMeta.thumbnail || previewThumbnail.src || '');
                                const platformInfo = getPlatformDetails(finalUrl, data.platform || downloadMeta.platform || previewPlatform.textContent.trim());
                                const finalDuration = data.duration || downloadMeta.duration || previewDuration.textContent.trim() || '';
                                const finalUploader = data.uploader || downloadMeta.uploader || previewUploader.textContent.trim() || '';

                                const historyItem = {
                                    id: 'hist_' + Date.now() + '_' + Math.random().toString(36).substring(2, 7),
                                    url: finalUrl,
                                    title: finalTitle,
                                    thumbnail: finalThumb,
                                    uploader: finalUploader,
                                    platform: platformInfo.name,
                                    duration: finalDuration,
                                    format: finalFormat,
                                    resolution: finalResolution,
                                    bitrate: finalBitrate,
                                    quality: qualityLabel,
                                    timestamp: Date.now()
                                };

                                if (finalUrl) {
                                    addToHistory(historyItem);
                                }
                            } catch (histErr) {
                                console.warn('Failed to record download history:', histErr);
                            }

                            setTimeout(() => {
                                resetSubmitBtn();
                            }, 3000);
                        } else if (data.stage === 'error') {
                            stopProgressTracking();
                            liveProgressStatus.textContent = data.text || 'Download error occurred.';
                            progressDot.className = 'relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500';
                            progressPulseDot.className = 'hidden';
                            resetSubmitBtn();
                        }
                    }
                } catch (e) {
                    console.error('Progress poll error:', e);
                } finally {
                    isPolling = false;
                }
            }, 1000);
        }

        function resetSubmitBtn() {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-75', 'cursor-not-allowed', 'pointer-events-none');
            btnIcon.classList.remove('hidden');
            btnSpinner.classList.add('hidden');
            btnText.textContent = 'Start Download';
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const url = urlInput.value.trim();
            if (!url) {
                urlWarningMsg.classList.remove('hidden');
                urlInput.classList.add('ring-2', 'ring-amber-500', 'border-amber-500');
                urlInput.focus();
                return;
            }

            const downloadId = 'dl_' + Date.now() + '_' + Math.random().toString(36).substring(2, 9);
            downloadIdInput.value = downloadId;

            submitBtn.classList.add('opacity-75', 'cursor-not-allowed', 'pointer-events-none');
            btnIcon.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnText.textContent = 'Processing & Downloading...';

            const selectedFormat = document.querySelector('.format-radio:checked')?.value || 'video';
            const resolution = document.getElementById('resolution').value;
            const bitrate = document.getElementById('bitrate').value;
            const customFilename = customFilenameInput.value.trim();

            const platformInfo = getPlatformDetails(url, currentMediaMetadata?.platform || previewPlatform.textContent.trim());
            const thumbnail = getEffectiveThumbnail(url, currentMediaMetadata?.thumbnail || previewThumbnail.src);

            const downloadMeta = {
                url: url,
                format: selectedFormat,
                resolution: resolution,
                bitrate: bitrate,
                customFilename: customFilename,
                title: currentMediaMetadata?.title || previewTitle.textContent.trim() || '',
                thumbnail: thumbnail,
                uploader: currentMediaMetadata?.uploader || previewUploader.textContent.trim() || '',
                platform: platformInfo.name,
                duration: currentMediaMetadata?.duration || previewDuration.textContent.trim() || ''
            };

            startProgressTracking(downloadId, downloadMeta);

            try {
                const response = await fetch("{{ route('downloader.process') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify({
                        url: url,
                        format: selectedFormat,
                        resolution: resolution,
                        bitrate: bitrate,
                        custom_filename: customFilename,
                        download_id: downloadId
                    })
                });

                const result = await response.json();
                if (!result.success) {
                    alert(result.message || 'Unable to start download.');
                    stopProgressTracking();
                    resetSubmitBtn();
                }
            } catch (err) {
                console.error('Failed to start download:', err);
            }
        });

        // Ensure form inputs and previews reset cleanly on browser refresh
        window.addEventListener('pageshow', (event) => {
            @if (!$errors->any())
                form.reset();
                if (urlInput) urlInput.value = '';
                if (customFilenameInput) customFilenameInput.value = '';
                previewCard.classList.add('hidden');
                clearLinkBtn.classList.add('hidden');
                fetchInfoBtn.classList.remove('hidden');
                liveProgressContainer.classList.add('hidden');
                stopProgressTracking();
                resetSubmitBtn();
            @endif
        });

        // ==========================================
        // Feature 8: Recent Downloads History System
        // ==========================================
        const HISTORY_STORAGE_KEY = 'mediagrabber_recent_downloads';
        let currentHistoryFilter = 'all';

        function getHistory() {
            try {
                const raw = localStorage.getItem(HISTORY_STORAGE_KEY);
                return raw ? JSON.parse(raw) : [];
            } catch {
                return [];
            }
        }

        function saveHistory(items) {
            try {
                localStorage.setItem(HISTORY_STORAGE_KEY, JSON.stringify(items.slice(0, 20)));
            } catch (e) {
                console.warn('Failed to save download history:', e);
            }
        }

        function addToHistory(item) {
            let items = getHistory();
            // Separate entry for video and audio by filtering on BOTH url AND format
            items = items.filter(i => !(i.url === item.url && i.format === item.format));
            items.unshift(item);
            saveHistory(items);
            renderHistory();
        }

        function removeFromHistory(id) {
            let items = getHistory();
            items = items.filter(i => i.id !== id);
            saveHistory(items);
            renderHistory();
            showToast('Item removed from history');
        }

        function clearAllHistory() {
            if (confirm('Are you sure you want to clear your download history?')) {
                localStorage.removeItem(HISTORY_STORAGE_KEY);
                renderHistory();
                showToast('Download history cleared');
            }
        }

        function setHistoryFilter(filter) {
            currentHistoryFilter = filter;
            
            const tabs = {
                all: document.getElementById('filterTabAll'),
                video: document.getElementById('filterTabVideo'),
                audio: document.getElementById('filterTabAudio')
            };

            Object.entries(tabs).forEach(([key, btn]) => {
                if (!btn) return;
                if (key === filter) {
                    btn.className = 'px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-600 text-white shadow-sm transition-all flex items-center gap-1.5 cursor-pointer';
                } else {
                    btn.className = 'px-3 py-1.5 text-xs font-medium rounded-lg bg-slate-800 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60 transition-all flex items-center gap-1.5 cursor-pointer';
                }
            });

            renderHistory();
        }

        function timeAgo(timestamp) {
            const seconds = Math.floor((Date.now() - timestamp) / 1000);
            if (seconds < 60) return 'Just now';
            const minutes = Math.floor(seconds / 60);
            if (minutes < 60) return `${minutes}m ago`;
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return `${hours}h ago`;
            const days = Math.floor(hours / 24);
            return `${days}d ago`;
        }

        function showToast(msg) {
            const toast = document.getElementById('toastNotification');
            const toastMsg = document.getElementById('toastMessage');
            if (!toast || !toastMsg) return;

            toastMsg.textContent = msg;
            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 2500);
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function escapeJs(str) {
            if (!str) return '';
            return String(str)
                .replace(/\\/g, '\\\\')
                .replace(/'/g, "\\'")
                .replace(/"/g, '\\"');
        }

        function loadHistoryItem(id) {
            const items = getHistory();
            const item = items.find(i => i.id === id);
            if (!item) return;

            urlInput.value = item.url;
            urlWarningMsg.classList.add('hidden');
            urlInput.classList.remove('ring-2', 'ring-amber-500', 'border-amber-500');

            const formatRadio = document.querySelector(`.format-radio[value="${item.format}"]`);
            if (formatRadio) {
                formatRadio.checked = true;
                toggleQualitySections();
            }

            if (item.format === 'video' && item.resolution) {
                document.getElementById('resolution').value = item.resolution;
            } else if (item.format === 'audio' && item.bitrate) {
                document.getElementById('bitrate').value = item.bitrate;
            }

            fetchMediaInfo();
            window.scrollTo({ top: 0, behavior: 'smooth' });
            showToast('Loaded into downloader');
        }

        function copyHistoryUrl(url) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    showToast('URL copied to clipboard!');
                }).catch(() => {
                    fallbackCopyText(url);
                });
            } else {
                fallbackCopyText(url);
            }
        }

        function fallbackCopyText(text) {
            const input = document.createElement('input');
            input.value = text;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            input.remove();
            showToast('URL copied to clipboard!');
        }

        function renderHistory() {
            const allItems = getHistory();
            const countBadge = document.getElementById('historyCountBadge');
            const clearBtn = document.getElementById('clearHistoryBtn');
            const emptyState = document.getElementById('historyEmptyState');
            const listContainer = document.getElementById('historyListContainer');
            const filterTabs = document.getElementById('historyFilterTabs');

            const countAll = allItems.length;
            const countVideo = allItems.filter(i => i.format === 'video').length;
            const countAudio = allItems.filter(i => i.format === 'audio').length;

            if (document.getElementById('countFilterAll')) document.getElementById('countFilterAll').textContent = countAll;
            if (document.getElementById('countFilterVideo')) document.getElementById('countFilterVideo').textContent = countVideo;
            if (document.getElementById('countFilterAudio')) document.getElementById('countFilterAudio').textContent = countAudio;

            if (!allItems || allItems.length === 0) {
                countBadge.textContent = '0';
                clearBtn.classList.add('hidden');
                if (filterTabs) filterTabs.classList.add('hidden');
                emptyState.classList.remove('hidden');
                listContainer.classList.add('hidden');
                listContainer.innerHTML = '';
                return;
            }

            countBadge.textContent = countAll;
            clearBtn.classList.remove('hidden');
            if (filterTabs) filterTabs.classList.remove('hidden');

            const items = currentHistoryFilter === 'all' 
                ? allItems 
                : allItems.filter(i => i.format === currentHistoryFilter);

            if (items.length === 0) {
                emptyState.classList.remove('hidden');
                listContainer.classList.add('hidden');
                listContainer.innerHTML = '';
                return;
            }

            emptyState.classList.add('hidden');
            listContainer.classList.remove('hidden');

            listContainer.innerHTML = items.map(item => {
                const platformData = getPlatformDetails(item.url, item.platform);
                const thumbUrl = getEffectiveThumbnail(item.url, item.thumbnail);

                return `
                <div class="group relative flex flex-col sm:flex-row gap-3.5 p-3.5 bg-slate-950/60 hover:bg-slate-950/90 border border-slate-800/90 hover:border-slate-700 rounded-xl transition-all duration-200 shadow-sm">
                    <!-- Thumbnail preview rectangle -->
                    <div class="relative sm:w-36 h-28 sm:h-20 shrink-0 bg-slate-900 rounded-lg overflow-hidden border border-slate-800 flex items-center justify-center">
                        ${thumbUrl ? `
                            <img src="${thumbUrl}" alt="${escapeHtml(item.title)}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=300&auto=format&fit=crop&q=60';">
                        ` : `
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-slate-900 to-slate-800 text-slate-500">
                                <svg class="w-7 h-7 text-indigo-400/80 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                </svg>
                                <span class="text-[10px] font-semibold text-slate-400">${escapeHtml(platformData.name)}</span>
                            </div>
                        `}

                        <!-- Platform Badge on thumbnail top-left -->
                        <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider ${platformData.badgeClass} border backdrop-blur-md flex items-center gap-1 shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full ${platformData.dot}"></span>
                            ${escapeHtml(platformData.name)}
                        </span>

                        <!-- Duration badge on thumbnail bottom-right -->
                        ${item.duration ? `
                            <span class="absolute bottom-1.5 right-1.5 px-1.5 py-0.5 rounded text-[10px] font-mono bg-black/85 backdrop-blur-sm text-white font-medium shadow-sm">
                                ${escapeHtml(item.duration)}
                            </span>
                        ` : ''}
                    </div>

                    <!-- Content & Actions -->
                    <div class="flex-1 flex flex-col justify-between min-w-0">
                        <div>
                            <h4 class="text-xs font-bold text-slate-200 line-clamp-2 group-hover:text-indigo-300 transition-colors" title="${escapeHtml(item.title)}">
                                ${escapeHtml(item.title)}
                            </h4>
                            <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold ${item.format === 'audio' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20'}">
                                    ${escapeHtml(item.quality || (item.format === 'audio' ? 'Audio' : 'Video'))}
                                </span>
                                <span class="text-[11px] text-slate-500">
                                    ${timeAgo(item.timestamp)}
                                </span>
                            </div>
                        </div>

                        <!-- Action buttons -->
                        <div class="flex items-center gap-2 mt-2 pt-2 border-t border-slate-900 flex-wrap">
                            <button type="button" onclick="loadHistoryItem('${item.id}')" class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-400 hover:text-indigo-300 transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Download Again</span>
                            </button>

                            <button type="button" onclick="copyHistoryUrl('${escapeJs(item.url)}')" class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400 hover:text-slate-200 transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <span>Copy URL</span>
                            </button>

                            <button type="button" onclick="removeFromHistory('${item.id}')" class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 hover:text-red-400 transition-colors ml-auto cursor-pointer" title="Remove from history">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                `;
            }).join('');
        }

        // Initialize history tray
        document.getElementById('clearHistoryBtn')?.addEventListener('click', clearAllHistory);
        renderHistory();
    </script>
</body>
</html>
