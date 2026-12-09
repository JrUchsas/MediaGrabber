<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MediaGrabber — Social Video &amp; Audio Downloader</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #0B0D11;
            --bg-surface: #12151B;
            --bg-surface-hover: #171B23;
            --bg-inset: #090B0E;
            --border-subtle: #222732;
            --border-strong: #2F3746;
            --text-primary: #F3F5F8;
            --text-secondary: #A1AAB8;
            --text-muted: #7C8596;
            --accent: #2563EB;
            --accent-hover: #1D4ED8;
            --accent-tint: rgba(37, 99, 235, 0.14);
            --accent-border: rgba(59, 130, 246, 0.6);
            --success: #10B981;
            --success-tint: rgba(16, 185, 129, 0.12);
            --warning: #F59E0B;
            --warning-tint: rgba(245, 158, 11, 0.12);
            --danger: #EF4444;
            --danger-tint: rgba(239, 68, 68, 0.12);
            --radius-lg: 14px;
            --radius-md: 10px;
            --radius-sm: 8px;
            color-scheme: dark;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scrollbar-color: #2F3746 #0B0D11;
            scrollbar-width: thin;
        }

        body {
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-canvas);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        ::selection {
            background: #2563EB;
            color: #FFFFFF;
        }

        :focus-visible {
            outline: 2px solid #3B82F6;
            outline-offset: 2px;
        }

        .mono, .tabular {
            font-variant-numeric: tabular-nums;
        }

        .mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
        }

        .hidden {
            display: none !important;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .animate-spin {
            animation: spin 0.9s linear infinite;
        }

        /* Header */
        .app-header {
            border-bottom: 1px solid var(--border-subtle);
            background: rgba(11, 13, 17, 0.92);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .header-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 0 20px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--accent);
            color: #FFFFFF;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand-title {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: var(--text-primary);
            display: block;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            display: block;
        }

        .header-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--text-secondary);
            padding: 5px 10px;
            border-radius: 999px;
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: var(--success);
            flex-shrink: 0;
        }

        /* Main Container */
        .main-container {
            width: 100%;
            max-width: 820px;
            margin: 0 auto;
            padding: 36px 20px 56px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .hero {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .hero h1 {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: var(--text-primary);
            line-height: 1.15;
        }

        .hero p {
            font-size: 14px;
            color: var(--text-secondary);
            max-width: 52ch;
        }

        .platform-strip {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px;
            margin-top: 4px;
        }

        .platform-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            font-size: 12px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .p-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
        }

        /* Primary Workbench Card */
        .workbench {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.38);
        }

        .form-stack {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .field-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
            gap: 12px;
        }

        .field-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: 0.01em;
        }

        .field-hint {
            font-weight: 400;
            color: var(--text-muted);
        }

        .link-action {
            background: none;
            border: none;
            color: #60A5FA;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 2px 4px;
            border-radius: 4px;
            transition: color 150ms ease;
        }

        .link-action:hover {
            color: #93C5FD;
        }

        .url-row {
            display: flex;
            gap: 10px;
        }

        .input-wrap {
            position: relative;
            flex: 1;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
        }

        .text-input, .select-input {
            width: 100%;
            height: 44px;
            background: var(--bg-inset);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-md);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 14px;
            caret-color: #3B82F6;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        .text-input {
            padding: 0 14px 0 40px;
        }

        .text-input::placeholder {
            color: var(--text-muted);
        }

        .text-input:hover, .select-input:hover {
            border-color: #3E485C;
        }

        .text-input:focus, .select-input:focus {
            outline: none;
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.22);
        }

        .text-input.has-warning {
            border-color: var(--warning);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.18);
        }

        .select-wrap {
            position: relative;
        }

        .select-input {
            padding: 0 36px 0 14px;
            appearance: none;
            cursor: pointer;
        }

        .select-chevron {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
        }

        .btn-secondary {
            height: 44px;
            padding: 0 16px;
            border-radius: var(--radius-md);
            background: #1B2029;
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 150ms ease, border-color 150ms ease;
        }

        .btn-secondary:hover:not(:disabled) {
            background: #232A36;
            border-color: #465066;
        }

        .btn-secondary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Inline Notices & Errors */
        .inline-notice {
            margin-top: 8px;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .inline-notice.is-warning {
            background: var(--warning-tint);
            border: 1px solid rgba(245, 158, 11, 0.35);
            color: #FCD34D;
        }

        .inline-notice.is-error {
            background: var(--danger-tint);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #FCA5A5;
        }

        .error-alert-box {
            border-radius: var(--radius-md);
            background: var(--danger-tint);
            border: 1px solid rgba(239, 68, 68, 0.35);
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #FCA5A5;
            font-size: 13px;
        }

        .error-alert-box strong {
            display: block;
            color: #FECACA;
            font-weight: 600;
        }

        .error-alert-box ul {
            margin-top: 4px;
            padding-left: 16px;
            font-size: 12px;
        }

        /* Preview Card */
        .preview-card {
            background: var(--bg-inset);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-md);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .preview-top {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .thumb-frame {
            width: 216px;
            aspect-ratio: 16 / 9;
            border-radius: var(--radius-sm);
            background: #141923;
            border: 1px solid var(--border-subtle);
            padding: 8px;
            position: relative;
            flex-shrink: 0;
        }

        .thumb-frame img,
        .thumb-frame svg {
            width: 100%;
            height: 100%;
            border-radius: 4px;
            object-fit: cover;
            display: block;
        }

        .duration-badge {
            position: absolute;
            bottom: 14px;
            right: 14px;
            padding: 2px 7px;
            border-radius: 4px;
            background: rgba(9, 11, 14, 0.92);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 600;
        }

        .meta-col {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .meta-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .platform-badge {
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            background: var(--accent-tint);
            color: #93C5FD;
            border: 1px solid var(--accent-border);
        }

        .uploader-text {
            font-size: 12px;
            color: var(--text-secondary);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .media-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .res-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .res-chip {
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            background: var(--bg-surface);
            border: 1px solid var(--border-strong);
            color: var(--text-secondary);
            cursor: pointer;
            font-family: inherit;
            transition: border-color 150ms ease, color 150ms ease, background-color 150ms ease;
        }

        .res-chip:hover {
            border-color: #3B82F6;
            color: var(--text-primary);
        }

        .res-chip.is-selected {
            background: var(--accent-tint);
            border-color: var(--accent-border);
            color: #93C5FD;
        }

        .utilities-bar {
            border-top: 1px solid var(--border-subtle);
            padding-top: 14px;
            display: grid;
            grid-template-columns: 1fr 1.35fr;
            gap: 12px;
        }

        .utility-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            padding: 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            min-width: 0;
        }

        .utility-btn {
            width: 100%;
            min-width: 0;
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: left;
            color: var(--text-primary);
            font-family: inherit;
            cursor: pointer;
            transition: border-color 150ms ease, background-color 150ms ease;
        }

        .utility-btn:hover {
            border-color: var(--border-strong);
            background: var(--bg-surface-hover);
        }

        .utility-sub-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .select-compact {
            height: 34px;
            background: var(--bg-inset);
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 12px;
            padding: 0 8px;
            cursor: pointer;
        }

        .btn-utility-sm {
            height: 34px;
            padding: 0 12px;
            border-radius: 6px;
            background: #1E293B;
            border: 1px solid #334155;
            color: var(--text-primary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 150ms ease;
        }

        .btn-utility-sm:hover {
            background: #283548;
        }

        /* Format Cards & Settings Grid */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .format-option {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border-radius: var(--radius-md);
            background: var(--bg-inset);
            border: 1px solid var(--border-subtle);
            cursor: pointer;
            transition: border-color 150ms ease, background-color 150ms ease;
        }

        .format-option:hover {
            border-color: var(--border-strong);
        }

        .format-option:has(:checked) {
            border-color: var(--accent-border);
            background: var(--accent-tint);
        }

        .format-option input {
            accent-color: var(--accent);
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .format-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            display: block;
        }

        .format-desc {
            font-size: 12px;
            color: var(--text-secondary);
            display: block;
        }

        .id3-note {
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #34D399;
        }

        /* Live Progress Panel */
        .progress-card {
            background: var(--bg-inset);
            border: 1px solid var(--accent-border);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .progress-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }

        .progress-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .status-indicator {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #60A5FA;
            flex-shrink: 0;
        }

        .status-indicator.is-done {
            background: var(--success);
        }

        .status-indicator.is-error {
            background: var(--danger);
        }

        .progress-track {
            height: 8px;
            border-radius: 999px;
            background: #1B2029;
            overflow: hidden;
            border: 1px solid var(--border-subtle);
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: var(--accent);
            transition: width 220ms ease-out, background-color 150ms ease;
        }

        .progress-fill.is-done {
            background: var(--success);
        }

        .progress-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-secondary);
        }

        /* Primary Submit Button */
        .btn-primary {
            width: 100%;
            height: 46px;
            border-radius: var(--radius-md);
            border: none;
            background: var(--accent);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
            transition: background-color 150ms ease, transform 100ms ease, opacity 150ms ease;
        }

        .btn-primary:hover:not(:disabled) {
            background: var(--accent-hover);
        }

        .btn-primary:active:not(:disabled) {
            transform: scale(0.992);
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Recent Downloads Tray */
        .history-panel {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .history-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .history-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .history-title-row h2 {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .count-badge {
            padding: 1px 8px;
            border-radius: 999px;
            background: var(--bg-inset);
            border: 1px solid var(--border-strong);
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .filter-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .filter-tab {
            padding: 5px 11px;
            border-radius: 7px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-inset);
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
        }

        .filter-tab:hover {
            color: var(--text-primary);
            border-color: var(--border-strong);
        }

        .filter-tab.is-active {
            background: var(--accent);
            border-color: var(--accent);
            color: #FFFFFF;
            font-weight: 600;
        }

        .clear-btn {
            background: none;
            border: 1px solid transparent;
            border-radius: 7px;
            padding: 5px 10px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 150ms ease, background-color 150ms ease, border-color 150ms ease;
        }

        .clear-btn:hover {
            color: #FCA5A5;
            background: var(--danger-tint);
            border-color: rgba(239, 68, 68, 0.3);
        }

        .clear-confirm-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .history-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .history-item {
            background: var(--bg-inset);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 12px;
            display: flex;
            gap: 12px;
            transition: border-color 150ms ease;
        }

        .history-item:hover {
            border-color: var(--border-strong);
        }

        .history-thumb {
            width: 108px;
            height: 68px;
            border-radius: 6px;
            background: #141923;
            border: 1px solid var(--border-subtle);
            padding: 4px;
            position: relative;
            flex-shrink: 0;
        }

        .history-thumb img,
        .history-thumb svg {
            width: 100%;
            height: 100%;
            border-radius: 3px;
            object-fit: cover;
            display: block;
        }

        .history-body {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 6px;
        }

        .history-item-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.3;
        }

        .history-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 8px;
            font-size: 11px;
            color: var(--text-muted);
        }

        .quality-pill {
            padding: 1px 6px;
            border-radius: 4px;
            font-weight: 600;
            background: var(--accent-tint);
            color: #93C5FD;
        }

        .quality-pill.is-audio {
            background: var(--success-tint);
            color: #6EE7B7;
        }

        .history-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 12px;
            padding-top: 6px;
            border-top: 1px solid #181C24;
        }

        .hist-action-btn {
            background: none;
            border: none;
            padding: 2px 0;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
            white-space: nowrap;
            transition: color 150ms ease;
        }

        .hist-action-btn.is-primary {
            color: #60A5FA;
        }

        .hist-action-btn:hover {
            color: var(--text-primary);
        }

        .hist-remove-btn {
            margin-left: auto;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 2px;
            display: flex;
            transition: color 150ms ease;
        }

        .hist-remove-btn:hover {
            color: #FCA5A5;
        }

        .empty-state {
            padding: 28px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .empty-state p {
            font-size: 13px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .empty-state span {
            font-size: 12px;
            color: var(--text-muted);
            max-width: 38ch;
        }

        /* Footer */
        .app-footer {
            border-top: 1px solid var(--border-subtle);
            padding: 18px 20px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #171B23;
            border: 1px solid var(--border-strong);
            color: var(--text-primary);
            font-size: 12px;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            gap: 8px;
            transform: translateY(16px);
            opacity: 0;
            pointer-events: none;
            transition: transform 180ms ease, opacity 180ms ease;
            z-index: 70;
        }

        .toast.is-visible {
            transform: translateY(0);
            opacity: 1;
        }

        @media (max-width: 680px) {
            .header-inner {
                height: 50px;
                padding: 0 14px;
            }
            .main-container {
                padding: 16px 14px 36px;
                gap: 16px;
            }
            .hero {
                gap: 6px;
            }
            .hero h1 {
                font-size: 24px;
            }
            .hero p {
                font-size: 13px;
            }
            .platform-tag {
                padding: 3px 8px;
                font-size: 11px;
            }
            .workbench, .history-panel {
                padding: 14px;
            }
            .form-stack {
                gap: 12px;
            }
            .format-option {
                padding: 10px 12px;
            }
            .url-row, .preview-top, .history-head {
                flex-direction: column;
                align-items: stretch;
            }
            .grid-2, .utilities-bar, .history-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }
            .thumb-frame {
                width: 100%;
            }
            .header-meta {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <div class="header-inner">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v12" />
                        <path d="m7 10 5 5 5-5" />
                        <path d="M5 20h14" />
                    </svg>
                </div>
                <div>
                    <span class="brand-title">MediaGrabber</span>
                    <span class="brand-subtitle">Social Video &amp; Audio Downloader</span>
                </div>
            </div>
            <div class="header-meta">
                <span class="status-dot" aria-hidden="true"></span>
                <span>Personal &amp; Archival Utility</span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-container">
        <section class="hero">
            <h1>Download Any Video or Audio</h1>
            <p>Paste any link from YouTube, TikTok, Twitter/X, Instagram, Facebook, or Reddit to preview, customize, and download.</p>
            <div class="platform-strip" aria-label="Supported platforms">
                <span class="platform-tag"><span class="p-dot" style="background:#EF4444"></span>YouTube</span>
                <span class="platform-tag"><span class="p-dot" style="background:#EC4899"></span>TikTok</span>
                <span class="platform-tag"><span class="p-dot" style="background:#38BDF8"></span>Twitter / X</span>
                <span class="platform-tag"><span class="p-dot" style="background:#F472B6"></span>Instagram</span>
                <span class="platform-tag"><span class="p-dot" style="background:#3B82F6"></span>Facebook</span>
                <span class="platform-tag"><span class="p-dot" style="background:#F97316"></span>Reddit</span>
            </div>
        </section>

        <!-- Download Workbench Card -->
        <section class="workbench" aria-label="Downloader workbench">
            @if ($errors->any())
                <div class="error-alert-box" role="alert">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F87171" stroke-width="2" style="flex-shrink:0;margin-top:2px">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <div>
                        <strong>Unable to process download</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form id="downloadForm" action="{{ route('downloader.process') }}" method="POST" target="download_iframe" autocomplete="off" novalidate class="form-stack">
                @csrf
                <input type="hidden" name="download_id" id="download_id" value="">

                <!-- URL Input Field & Fetch Button -->
                <div>
                    <div class="field-header">
                        <label for="url" class="field-label">Media URL</label>
                        <button type="button" id="clearLinkBtn" class="link-action hidden">Change / Clear Link</button>
                    </div>
                    <div class="url-row">
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                </svg>
                            </span>
                            <input
                                type="url"
                                name="url"
                                id="url"
                                required
                                autocomplete="off"
                                value="{{ $errors->any() ? old('url') : '' }}"
                                placeholder="https://www.youtube.com/watch?v=..."
                                class="text-input"
                            >
                        </div>
                        <button type="button" id="fetchInfoBtn" class="btn-secondary">
                            <svg id="fetchIcon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="fetchSpinner" class="animate-spin hidden" width="15" height="15" viewBox="0 0 24 24" fill="none">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"></circle>
                                <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span id="fetchText">Preview Info</span>
                        </button>
                    </div>

                    <div id="urlWarningMsg" class="inline-notice is-warning hidden" role="status">
                        <span>Please paste a link first!</span>
                    </div>
                    <div id="previewErrorMsg" class="inline-notice is-error hidden" role="alert">
                        <span id="previewErrorText"></span>
                    </div>
                </div>

                <!-- Interactive Media Preview Card -->
                <div id="previewCard" class="preview-card hidden">
                    <div class="preview-top">
                        <div id="previewThumbFrame" class="thumb-frame">
                            <svg id="previewThumbFallback" viewBox="0 0 320 180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Media preview frame">
                                <rect width="320" height="180" fill="#131924" />
                                <circle cx="160" cy="90" r="24" fill="#0B0D11" stroke="#3B82F6" stroke-width="2" />
                                <polygon points="154,80 154,100 171,90" fill="#F3F5F8" />
                            </svg>
                            <span id="previewDuration" class="duration-badge tabular">00:00</span>
                        </div>

                        <div class="meta-col">
                            <div class="meta-badges">
                                <span id="previewPlatform" class="platform-badge">Platform</span>
                                <span id="previewUploader" class="uploader-text"></span>
                            </div>
                            <h2 id="previewTitle" class="media-title"></h2>
                            <div>
                                <span style="font-size:11px;color:var(--text-muted);display:block;margin-bottom:6px">Available Video Qualities</span>
                                <div id="previewResolutions" class="res-chips"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Extra Media Utilities -->
                    <div style="border-top:1px solid var(--border-subtle);padding-top:14px;display:flex;flex-direction:column;gap:10px">
                        <span style="font-size:12px;font-weight:600;color:var(--text-secondary)">Extra Media Utilities</span>
                        <div class="utilities-bar" style="border-top:none;padding-top:0">
                        <button type="button" id="downloadThumbnailBtn" class="utility-btn">
                            <div>
                                <span style="font-size:12px;font-weight:600;display:block">HD Thumbnail</span>
                                <span style="font-size:11px;color:var(--text-muted)">Save full resolution image</span>
                            </div>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#60A5FA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3v12" />
                                <path d="m7 10 5 5 5-5" />
                                <path d="M5 20h14" />
                            </svg>
                        </button>

                        <div class="utility-card">
                            <span style="font-size:12px;font-weight:600">Subtitles / Captions</span>
                            <div id="subtitlesAvailableContainer" class="utility-sub-row">
                                <select id="subtitlesLanguageSelect" class="select-compact" style="flex:1" aria-label="Subtitle language">
                                    <option value="">Select language...</option>
                                </select>
                                <select id="subtitlesFormatSelect" class="select-compact" aria-label="Subtitle format">
                                    <option value="srt">.SRT</option>
                                    <option value="vtt">.VTT</option>
                                </select>
                                <button type="button" id="downloadSubtitlesBtn" class="btn-utility-sm">Download</button>
                            </div>
                            <div id="noSubtitlesNotice" class="hidden" style="font-size:12px;color:var(--text-muted)">
                                No subtitles or closed captions found for this media.
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <!-- Format Selection -->
                <div>
                    <div class="field-header">
                        <span class="field-label">Choose Format</span>
                    </div>
                    <div class="grid-2">
                        <label class="format-option">
                            <input type="radio" name="format" value="video" {{ old('format', 'video') === 'video' ? 'checked' : '' }} class="format-radio">
                            <div>
                                <span class="format-title">Video (MP4)</span>
                                <span class="format-desc">High definition video with audio</span>
                            </div>
                        </label>
                        <label class="format-option">
                            <input type="radio" name="format" value="audio" {{ old('format') === 'audio' ? 'checked' : '' }} class="format-radio">
                            <div>
                                <span class="format-title">Audio (MP3)</span>
                                <span class="format-desc">Audio track with cover art &amp; ID3</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Quality + Custom Filename -->
                <div class="grid-2">
                    <div id="videoResolutionSection" class="{{ old('format', 'video') === 'video' ? '' : 'hidden' }}">
                        <div class="field-header">
                            <label for="resolution" class="field-label">Video Resolution</label>
                        </div>
                        <div class="select-wrap">
                            <select name="resolution" id="resolution" class="select-input">
                                <option value="best" {{ old('resolution', 'best') === 'best' ? 'selected' : '' }}>Best Available Quality (Recommended)</option>
                                <option value="1080" {{ old('resolution') === '1080' ? 'selected' : '' }}>1080p (Full HD - 1920x1080)</option>
                                <option value="720" {{ old('resolution') === '720' ? 'selected' : '' }}>720p (HD - 1280x720)</option>
                                <option value="480" {{ old('resolution') === '480' ? 'selected' : '' }}>480p (Standard - 854x480)</option>
                                <option value="360" {{ old('resolution') === '360' ? 'selected' : '' }}>360p (Low Quality - 640x360)</option>
                            </select>
                            <span class="select-chevron" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                    </div>

                    <div id="audioBitrateSection" class="{{ old('format') === 'audio' ? '' : 'hidden' }}">
                        <div class="field-header">
                            <label for="bitrate" class="field-label">Audio Bitrate</label>
                        </div>
                        <div class="select-wrap">
                            <select name="bitrate" id="bitrate" class="select-input">
                                <option value="best" {{ old('bitrate', 'best') === 'best' ? 'selected' : '' }}>Best Available Quality (Recommended)</option>
                                <option value="320k" {{ old('bitrate') === '320k' ? 'selected' : '' }}>320 kbps (Extreme Quality)</option>
                                <option value="256k" {{ old('bitrate') === '256k' ? 'selected' : '' }}>256 kbps (Very High Quality)</option>
                                <option value="192k" {{ old('bitrate') === '192k' ? 'selected' : '' }}>192 kbps (High Quality)</option>
                                <option value="128k" {{ old('bitrate') === '128k' ? 'selected' : '' }}>128 kbps (Standard Quality)</option>
                                <option value="64k" {{ old('bitrate') === '64k' ? 'selected' : '' }}>64 kbps (Low Bitrate / Small Size)</option>
                            </select>
                            <span class="select-chevron" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </div>
                        <div class="id3-note">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                            <span>Includes embedded HD Cover Art &amp; ID3 metadata (Artist, Title, Album)</span>
                        </div>
                    </div>

                    <div>
                        <div class="field-header">
                            <label for="custom_filename" class="field-label">Custom Filename <span class="field-hint">(optional)</span></label>
                        </div>
                        <input
                            type="text"
                            name="custom_filename"
                            id="custom_filename"
                            autocomplete="off"
                            value="{{ $errors->any() ? old('custom_filename') : '' }}"
                            placeholder="Leave blank to keep original title"
                            class="text-input"
                            style="padding-left:14px"
                        >
                    </div>
                </div>

                <!-- Live Real-Time Download Progress Card -->
                <div id="liveProgressContainer" class="progress-card hidden" aria-live="polite">
                    <div class="progress-head">
                        <span class="progress-status">
                            <span id="progressDot" class="status-indicator" aria-hidden="true"></span>
                            <span id="liveProgressStatus">Connecting to media server...</span>
                        </span>
                        <span id="liveProgressPercent" class="mono tabular" style="color:#60A5FA;font-weight:600">0%</span>
                    </div>
                    <div class="progress-track">
                        <div id="liveProgressBar" class="progress-fill" style="width:5%"></div>
                    </div>
                    <div class="progress-meta tabular">
                        <span id="liveProgressSpeed">Speed: Calculating...</span>
                        <span class="mono" style="color:var(--text-muted)">FFmpeg + yt-dlp</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn" class="btn-primary">
                    <svg id="btnIcon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v12" />
                        <path d="m7 10 5 5 5-5" />
                        <path d="M5 20h14" />
                    </svg>
                    <svg id="btnSpinner" class="animate-spin hidden" width="17" height="17" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-opacity="0.25"></circle>
                        <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span id="btnText">Start Download</span>
                </button>
            </form>

            <!-- Hidden Utility Forms for direct POST downloads -->
            <iframe name="download_iframe" id="download_iframe" class="hidden" style="display:none;width:0;height:0;"></iframe>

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
        </section>

        <!-- Recent Downloads History Tray -->
        <section id="historySection" class="history-panel" aria-label="Recent downloads">
            <div class="history-head">
                <div class="history-title-row">
                    <h2>Recent Downloads</h2>
                    <span id="historyCountBadge" class="count-badge tabular">0</span>
                </div>

                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                    <div id="historyFilterTabs" class="filter-tabs hidden">
                        <button type="button" onclick="setHistoryFilter('all')" id="filterTabAll" class="filter-tab is-active">
                            All (<span id="countFilterAll">0</span>)
                        </button>
                        <button type="button" onclick="setHistoryFilter('video')" id="filterTabVideo" class="filter-tab">
                            Videos (<span id="countFilterVideo">0</span>)
                        </button>
                        <button type="button" onclick="setHistoryFilter('audio')" id="filterTabAudio" class="filter-tab">
                            Audios (<span id="countFilterAudio">0</span>)
                        </button>
                    </div>
                    <button type="button" id="clearHistoryBtn" class="clear-btn hidden">Clear All</button>
                    <div id="clearConfirmGroup" class="clear-confirm-group hidden">
                        <button type="button" id="confirmClearHistoryBtn" class="clear-btn" style="color:#FCA5A5;border-color:rgba(239,68,68,.35);background:var(--danger-tint)">Confirm Clear</button>
                        <button type="button" id="cancelClearHistoryBtn" class="clear-btn">Cancel</button>
                    </div>
                </div>
            </div>

            <div id="historyEmptyState" class="empty-state">
                <p>No recent downloads yet</p>
                <span>Media you download will be saved here in your browser for instant one-click access.</span>
            </div>

            <div id="historyListContainer" class="history-grid hidden"></div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <p>&copy; {{ date('Y') }} MediaGrabber. All rights reserved. For personal &amp; archival use only.</p>
    </footer>

    <!-- Toast Notification -->
    <div id="toastNotification" class="toast" role="status" aria-live="polite">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.4">
            <path d="M20 6 9 17l-5-5" />
        </svg>
        <span id="toastMessage">URL copied to clipboard!</span>
    </div>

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
        const previewThumbFrame = document.getElementById('previewThumbFrame');
        const previewThumbFallback = document.getElementById('previewThumbFallback');
        let previewThumbnailUrl = '';
        const previewDuration = document.getElementById('previewDuration');
        const previewPlatform = document.getElementById('previewPlatform');
        const previewUploader = document.getElementById('previewUploader');
        const previewTitle = document.getElementById('previewTitle');
        const previewResolutions = document.getElementById('previewResolutions');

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
        const resolutionSelect = document.getElementById('resolution');

        const liveProgressContainer = document.getElementById('liveProgressContainer');
        const liveProgressStatus = document.getElementById('liveProgressStatus');
        const liveProgressPercent = document.getElementById('liveProgressPercent');
        const liveProgressBar = document.getElementById('liveProgressBar');
        const liveProgressSpeed = document.getElementById('liveProgressSpeed');
        const progressDot = document.getElementById('progressDot');

        let progressInterval = null;
        let currentMediaMetadata = null;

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
        toggleQualitySections();

        function setPreviewThumbnail(src) {
            const existing = document.getElementById('previewThumbnail');
            if (existing) existing.remove();
            previewThumbnailUrl = (src && src.trim() !== '') ? src.trim() : '';

            if (previewThumbnailUrl !== '') {
                const img = document.createElement('img');
                img.id = 'previewThumbnail';
                img.alt = 'Media Thumbnail';
                img.src = previewThumbnailUrl;
                img.onerror = () => {
                    img.remove();
                    previewThumbFallback.classList.remove('hidden');
                };
                previewThumbFallback.classList.add('hidden');
                previewThumbFrame.insertBefore(img, previewThumbFallback);
            } else {
                previewThumbFallback.classList.remove('hidden');
            }
        }

        async function fetchMediaInfo() {
            const url = urlInput.value.trim();
            if (!url) {
                urlWarningMsg.classList.remove('hidden');
                urlInput.classList.add('has-warning');
                urlInput.focus();
                return;
            }

            urlWarningMsg.classList.add('hidden');
            previewErrorMsg.classList.add('hidden');
            previewErrorText.textContent = '';
            urlInput.classList.remove('has-warning');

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

                    setPreviewThumbnail(data.thumbnail || '');
                    previewDuration.textContent = data.duration || '';
                    previewPlatform.textContent = data.platform || 'Media';
                    previewUploader.textContent = data.uploader || '';
                    previewTitle.textContent = data.title || '';

                    previewResolutions.innerHTML = '';
                    if (data.resolutions && data.resolutions.length > 0) {
                        data.resolutions.forEach(res => {
                            const height = typeof res === 'object' && res !== null ? res.height : res;
                            const badge = document.createElement('button');
                            badge.type = 'button';
                            badge.className = 'res-chip';
                            badge.textContent = `${height}p`;
                            badge.addEventListener('click', () => {
                                previewResolutions.querySelectorAll('.res-chip').forEach(c => c.classList.remove('is-selected'));
                                badge.classList.add('is-selected');
                                const videoRadio = document.querySelector('.format-radio[value="video"]');
                                if (videoRadio) {
                                    videoRadio.checked = true;
                                    toggleQualitySections();
                                }
                                if (['1080', '720', '480', '360'].includes(String(height))) {
                                    resolutionSelect.value = String(height);
                                }
                            });
                            previewResolutions.appendChild(badge);
                        });
                    } else {
                        previewResolutions.innerHTML = '<span style="font-size:12px;color:var(--text-muted)">Auto stream quality</span>';
                    }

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

                        const preferred = data.subtitles.find(s => s.code.startsWith('en')) || data.subtitles[0];
                        if (preferred) {
                            subtitlesLanguageSelect.value = preferred.code;
                        }
                    } else {
                        subtitlesAvailableContainer.classList.add('hidden');
                        noSubtitlesNotice.classList.remove('hidden');
                    }

                    previewCard.classList.remove('hidden');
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

        urlInput.addEventListener('input', () => {
            urlWarningMsg.classList.add('hidden');
            previewErrorMsg.classList.add('hidden');
            urlInput.classList.remove('has-warning');
            if (previewCard.classList.contains('hidden')) {
                fetchInfoBtn.classList.remove('hidden');
                clearLinkBtn.classList.add('hidden');
            }
        });

        clearLinkBtn.addEventListener('click', () => {
            urlInput.value = '';
            urlInput.focus();
            urlWarningMsg.classList.add('hidden');
            previewErrorMsg.classList.add('hidden');
            urlInput.classList.remove('has-warning');
            setPreviewThumbnail('');
            previewCard.classList.add('hidden');
            clearLinkBtn.classList.add('hidden');
            fetchInfoBtn.classList.remove('hidden');
            stopProgressTracking();
            liveProgressContainer.classList.add('hidden');
        });

        downloadThumbnailBtn.addEventListener('click', () => {
            const url = urlInput.value.trim();
            if (!url) return;

            thumbUrlInput.value = url;
            thumbFilenameInput.value = customFilenameInput.value.trim();
            thumbnailDownloadForm.submit();
        });

        downloadSubtitlesBtn.addEventListener('click', () => {
            const url = urlInput.value.trim();
            const lang = subtitlesLanguageSelect.value;
            const format = subtitlesFormatSelect.value;

            if (!url || !lang) {
                previewErrorText.textContent = 'Please select a subtitle language track first.';
                previewErrorMsg.classList.remove('hidden');
                subtitlesLanguageSelect.focus();
                return;
            }

            subUrlInput.value = url;
            subLangInput.value = lang;
            subFormatInput.value = format;
            subFilenameInput.value = customFilenameInput.value.trim();
            subtitlesDownloadForm.submit();
        });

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
            return { name };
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
            liveProgressBar.className = 'progress-fill';
            liveProgressBar.style.width = '5%';
            liveProgressPercent.textContent = '5%';
            liveProgressStatus.textContent = 'Connecting to media server...';
            liveProgressSpeed.textContent = 'Speed: Calculating...';
            progressDot.className = 'status-indicator';

            progressInterval = setInterval(async () => {
                if (!progressInterval || isPolling) return;
                isPolling = true;
                pollCount++;

                if (pollCount > 90) {
                    stopProgressTracking();
                    liveProgressStatus.textContent = 'Download timed out. Please try again.';
                    progressDot.className = 'status-indicator is-error';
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
                            liveProgressBar.className = 'progress-fill is-done';
                            liveProgressPercent.textContent = '100%';
                            liveProgressStatus.textContent = 'Complete! Saving file to your device...';
                            if (data.speed && !data.speed.includes('Completed')) {
                                liveProgressSpeed.textContent = `Speed: ${data.speed}`;
                            }
                            progressDot.className = 'status-indicator is-done';

                            if (data.file_url) {
                                const dlLink = document.createElement('a');
                                dlLink.href = data.file_url;
                                dlLink.style.display = 'none';
                                document.body.appendChild(dlLink);
                                dlLink.click();
                                setTimeout(() => dlLink.remove(), 2000);
                            }

                            try {
                                const finalUrl = downloadMeta.url || urlInput.value.trim();
                                const finalFormat = downloadMeta.format || document.querySelector('.format-radio:checked')?.value || 'video';
                                const finalResolution = downloadMeta.resolution || document.getElementById('resolution').value;
                                const finalBitrate = downloadMeta.bitrate || document.getElementById('bitrate').value;
                                const qualityLabel = finalFormat === 'audio'
                                    ? (finalBitrate === 'best' ? '320kbps MP3' : `${finalBitrate} MP3`)
                                    : (finalResolution === 'best' ? '1080p MP4' : `${finalResolution}p MP4`);

                                const finalTitle = data.title || downloadMeta.title || downloadMeta.customFilename || previewTitle.textContent.trim() || 'Downloaded Media';
                                const finalThumb = getEffectiveThumbnail(finalUrl, data.thumbnail || downloadMeta.thumbnail || previewThumbnailUrl || '');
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
                            progressDot.className = 'status-indicator is-error';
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
            btnIcon.classList.remove('hidden');
            btnSpinner.classList.add('hidden');
            btnText.textContent = 'Start Download';
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const url = urlInput.value.trim();
            if (!url) {
                urlWarningMsg.classList.remove('hidden');
                urlInput.classList.add('has-warning');
                urlInput.focus();
                return;
            }

            previewErrorMsg.classList.add('hidden');
            const downloadId = 'dl_' + Date.now() + '_' + Math.random().toString(36).substring(2, 9);
            downloadIdInput.value = downloadId;

            submitBtn.disabled = true;
            btnIcon.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnText.textContent = 'Processing & Downloading...';

            const selectedFormat = document.querySelector('.format-radio:checked')?.value || 'video';
            const resolution = document.getElementById('resolution').value;
            const bitrate = document.getElementById('bitrate').value;
            const customFilename = customFilenameInput.value.trim();

            const platformInfo = getPlatformDetails(url, currentMediaMetadata?.platform || previewPlatform.textContent.trim());
            const thumbnail = getEffectiveThumbnail(url, currentMediaMetadata?.thumbnail || previewThumbnailUrl || '');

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
                    previewErrorText.textContent = result.message || 'Unable to start download.';
                    previewErrorMsg.classList.remove('hidden');
                    stopProgressTracking();
                    liveProgressContainer.classList.add('hidden');
                    resetSubmitBtn();
                }
            } catch (err) {
                console.error('Failed to start download:', err);
                previewErrorText.textContent = 'Unable to start download. Please try again.';
                previewErrorMsg.classList.remove('hidden');
                stopProgressTracking();
                liveProgressContainer.classList.add('hidden');
                resetSubmitBtn();
            }
        });

        window.addEventListener('pageshow', () => {
            @if (!$errors->any())
                form.reset();
                if (urlInput) urlInput.value = '';
                if (customFilenameInput) customFilenameInput.value = '';
                setPreviewThumbnail('');
                previewCard.classList.add('hidden');
                clearLinkBtn.classList.add('hidden');
                fetchInfoBtn.classList.remove('hidden');
                liveProgressContainer.classList.add('hidden');
                stopProgressTracking();
                resetSubmitBtn();
            @endif
        });

        // Recent Downloads History System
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

        function setHistoryFilter(filter) {
            currentHistoryFilter = filter;
            const tabs = {
                all: document.getElementById('filterTabAll'),
                video: document.getElementById('filterTabVideo'),
                audio: document.getElementById('filterTabAudio')
            };

            Object.entries(tabs).forEach(([key, btn]) => {
                if (!btn) return;
                btn.classList.toggle('is-active', key === filter);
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
            toast.classList.add('is-visible');

            setTimeout(() => {
                toast.classList.remove('is-visible');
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
            urlInput.classList.remove('has-warning');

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
            const clearConfirmGroup = document.getElementById('clearConfirmGroup');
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
                clearConfirmGroup.classList.add('hidden');
                if (filterTabs) filterTabs.classList.add('hidden');
                emptyState.classList.remove('hidden');
                listContainer.classList.add('hidden');
                listContainer.innerHTML = '';
                return;
            }

            countBadge.textContent = countAll;
            if (clearConfirmGroup.classList.contains('hidden')) {
                clearBtn.classList.remove('hidden');
            }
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
                <article class="history-item">
                    <div class="history-thumb">
                        ${thumbUrl ? `
                            <img src="${escapeHtml(thumbUrl)}" alt="${escapeHtml(item.title)}" onerror="this.style.display='none';this.nextElementSibling.style.display='block';">
                            <svg style="display:none" viewBox="0 0 120 76" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect width="120" height="76" fill="#131924" />
                                <text x="10" y="20" fill="#9CA3AF" font-size="9" font-family="Public Sans, sans-serif" font-weight="600">${escapeHtml(platformData.name)}</text>
                            </svg>
                        ` : `
                            <svg viewBox="0 0 120 76" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect width="120" height="76" fill="#131924" />
                                <circle cx="96" cy="18" r="24" fill="${item.format === 'audio' ? '#10B981' : '#3B82F6'}" fill-opacity="0.18" />
                                <text x="10" y="20" fill="#9CA3AF" font-size="9" font-family="Public Sans, sans-serif" font-weight="600">${escapeHtml(platformData.name)}</text>
                            </svg>
                        `}
                    </div>

                    <div class="history-body">
                        <div>
                            <h3 class="history-item-title" title="${escapeHtml(item.title)}">
                                ${escapeHtml(item.title)}
                            </h3>
                            <div class="history-meta tabular" style="margin-top:4px">
                                <span class="quality-pill ${item.format === 'audio' ? 'is-audio' : ''}">
                                    ${escapeHtml(item.quality || (item.format === 'audio' ? 'Audio' : 'Video'))}
                                </span>
                                ${item.duration ? `<span>${escapeHtml(item.duration)}</span>` : ''}
                                <span>${timeAgo(item.timestamp)}</span>
                            </div>
                        </div>

                        <div class="history-actions">
                            <button type="button" onclick="loadHistoryItem('${escapeJs(item.id)}')" class="hist-action-btn is-primary">
                                Download Again
                            </button>
                            <button type="button" onclick="copyHistoryUrl('${escapeJs(item.url)}')" class="hist-action-btn">
                                Copy URL
                            </button>
                            <button type="button" onclick="removeFromHistory('${escapeJs(item.id)}')" class="hist-remove-btn" title="Remove from history" aria-label="Remove from history">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 6h18" />
                                    <path d="M8 6V4h8v2" />
                                    <path d="M19 6l-1 14H6L5 6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
                `;
            }).join('');
        }

        const clearHistoryBtn = document.getElementById('clearHistoryBtn');
        const clearConfirmGroup = document.getElementById('clearConfirmGroup');
        clearHistoryBtn?.addEventListener('click', () => {
            clearHistoryBtn.classList.add('hidden');
            clearConfirmGroup.classList.remove('hidden');
        });
        document.getElementById('cancelClearHistoryBtn')?.addEventListener('click', () => {
            clearConfirmGroup.classList.add('hidden');
            clearHistoryBtn.classList.remove('hidden');
        });
        document.getElementById('confirmClearHistoryBtn')?.addEventListener('click', () => {
            localStorage.removeItem(HISTORY_STORAGE_KEY);
            clearConfirmGroup.classList.add('hidden');
            renderHistory();
            showToast('Download history cleared');
        });

        renderHistory();
    </script>
</body>
</html>
