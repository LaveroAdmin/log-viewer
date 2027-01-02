<style>
    .lv-root .lv-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) clamp(260px, 24%, 320px);
        grid-template-rows: auto 1fr;
        gap: var(--la-space-4, 16px);
        align-items: start;
    }

    .lv-root .lv-main {
        grid-column: 1;
        grid-row: 1 / span 2;
        min-width: 0;
    }

    .lv-root .lv-main > .card:last-child {
        margin-bottom: 0;
    }

    .lv-root .lv-files-card {
        grid-column: 2;
        grid-row: 1;
        min-width: 0;
        margin-bottom: 0;
    }

    .lv-root .lv-info-card {
        grid-column: 2;
        grid-row: 2;
        min-width: 0;
        margin-bottom: 0;
    }

    .lv-root .lv-files-header {
        padding: 0;
    }

    .lv-root .lv-files-toggle {
        appearance: none;
        border: 0;
        background: transparent;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 0.85rem 1.15rem;
        color: inherit;
        text-align: left;
        cursor: default;
        pointer-events: none;
    }

    .lv-root .lv-files-toggle-main {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        flex: 1 1 auto;
    }

    .lv-root .lv-files-toggle-main .card-title {
        float: none;
        flex-shrink: 0;
    }

    .lv-root .lv-files-toggle-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .lv-root .lv-files-current {
        font-size: 0.78rem;
        font-family: var(--la-font-mono, monospace);
        color: var(--la-text-secondary, var(--text-muted));
        background: var(--la-surface-subtle, rgba(148, 163, 184, 0.12));
        border: 1px solid var(--la-border, var(--border-color));
        border-radius: var(--la-radius-sm, 6px);
        padding: 2px 7px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }

    .lv-root .lv-files-chevron {
        font-size: 0.78rem;
        color: var(--la-text-muted, var(--text-muted));
        transition: transform 0.2s ease;
    }

    .lv-root .lv-files-toggle[aria-expanded="true"] .lv-files-chevron {
        transform: rotate(180deg);
    }

    .lv-root .lv-filter-submit {
        display: contents;
    }

    .lv-root #lv-table td.lv-cell-message {
        white-space: normal;
        min-width: 240px;
    }

    .lv-root .lv-message {
        display: inline-block;
        max-width: 100%;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .lv-root #lv-table > thead > tr:first-child > th:first-child {
        border-top-left-radius: calc(var(--la-radius-lg, 10px) - 1px);
    }

    .lv-root #lv-table > thead > tr:first-child > th:last-child {
        border-top-right-radius: calc(var(--la-radius-lg, 10px) - 1px);
    }

    .lv-root #lv-table > thead > tr:first-child > th {
        border-top: 0;
    }

    .lv-root .lv-trace-box {
        border-radius: 0;
        border-left: 0;
        border-right: 0;
        border-top: 0;
        border-bottom: 1px solid var(--la-console-border, var(--border-color));
        padding: 0;
        white-space: normal;
        max-height: none;
        overflow: hidden;
    }

    .lv-root .lv-trace-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 14px;
        background: rgba(255, 255, 255, 0.04);
        border-bottom: 1px solid rgba(148, 163, 184, 0.18);
        font-family: var(--la-font-sans, inherit);
        font-size: 0.78rem;
        color: #94a3b8;
    }

    .lv-root .lv-trace-title {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        color: #cbd5e1;
    }

    .lv-root .lv-trace-copy-btn {
        appearance: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 26px;
        padding: 0 10px;
        border-radius: var(--la-radius-sm, 6px);
        border: 1px solid rgba(148, 163, 184, 0.3);
        background: rgba(15, 23, 42, 0.7);
        color: #cbd5e1;
        font-family: var(--la-font-sans, inherit);
        font-size: 0.76rem;
        font-weight: 500;
        line-height: 1;
        white-space: nowrap;
        width: auto;
        flex: 0 0 auto;
        cursor: pointer;
        transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
    }

    .lv-root .lv-trace-copy-btn:hover {
        background: rgba(30, 41, 59, 0.95);
        border-color: rgba(190, 242, 100, 0.6);
        color: #f8fafc;
    }

    .lv-root .lv-trace-copy-btn.is-copied {
        border-color: #10b981;
        color: #6ee7b7;
        background: rgba(16, 185, 129, 0.14);
    }

    .lv-root .lv-trace-content {
        padding: 12px 16px;
        max-height: 420px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
        line-height: 1.55;
    }

    .lv-root .lv-trace-toggle {
        height: 32px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0 10px;
        font-size: 0.78rem;
        line-height: 1;
    }

    .lv-root .lv-trace-toggle[aria-expanded="true"] {
        background: var(--la-surface-subtle, rgba(148, 163, 184, 0.14));
        border-color: var(--la-border-strong, var(--border-color));
        color: var(--la-text-strong, var(--text-color));
    }

    .lv-root .lv-frame-vendor {
        opacity: 0.55;
    }

    .lv-root .lv-frame-app {
        color: #bef264;
    }

    .lv-root .lv-frame-meta {
        color: #93c5fd;
        font-weight: 600;
    }

    .lv-root .lv-file-list {
        max-height: 460px;
        overflow-y: auto;
    }

    .lv-root .lv-file-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 10px 14px;
        border-bottom: 1px solid var(--la-border, var(--border-color));
        color: var(--la-text, var(--text-color));
        text-decoration: none;
        transition: background-color 0.14s ease, border-color 0.14s ease;
    }

    .lv-root .lv-file-item:last-child {
        border-bottom: 0;
    }

    .lv-root .lv-file-item:hover {
        background: var(--la-surface-subtle, rgba(0, 0, 0, 0.03));
        color: var(--la-text-strong, var(--text-color));
    }

    .lv-root .lv-file-item.is-active {
        background: var(--la-surface-subtle, rgba(190, 242, 100, 0.12));
        border-left: 3px solid var(--la-primary-active, #bef264);
        padding-left: 11px;
        color: var(--la-text-strong, var(--text-color));
    }

    .lv-root .lv-file-name {
        font-size: 0.85rem;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .lv-root .lv-file-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 2px 8px;
        font-size: 0.74rem;
        color: var(--la-text-muted, var(--text-muted));
    }

    .lv-root .lv-live-dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--la-text-subtle, #94a3b8);
        flex-shrink: 0;
    }

    .lv-root .log-live.is-playing {
        border-color: var(--la-success-soft-border, #10b981);
        color: var(--la-success-soft-text, #10b981);
    }

    .lv-root .log-live.is-playing .lv-live-dot {
        background: #10b981;
        animation: lv-pulse 1.4s ease-in-out infinite;
    }

    .lv-root .lv-level-pill {
        cursor: pointer;
        text-decoration: none;
    }

    .lv-root .lv-level-pill.is-active {
        box-shadow: 0 0 0 2px var(--la-focus-ring, rgba(190, 242, 100, 0.42));
    }

    .lv-root .lv-copy-btn.is-copied {
        color: var(--la-success-soft-text, #10b981);
        border-color: var(--la-success-soft-border, #10b981);
    }

    .lv-root .lv-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 14px;
        border-bottom: 1px solid var(--la-border, var(--border-color));
        font-size: 0.84rem;
    }

    .lv-root .lv-info-row:last-child {
        border-bottom: 0;
    }

    .lv-root .lv-info-label {
        color: var(--la-text-muted, var(--text-muted));
        flex-shrink: 0;
    }

    .lv-root .lv-info-val {
        color: var(--la-text-strong, var(--text-color));
        font-weight: 500;
        text-align: right;
        word-break: break-all;
    }

    @keyframes lv-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }

    @media (max-width: 1199.98px) {
        .lv-root .lv-layout {
            grid-template-columns: minmax(0, 1fr) 250px;
        }
    }

    @media (max-width: 991.98px) {
        .lv-root .lv-layout {
            grid-template-columns: minmax(0, 1fr);
            grid-template-rows: auto;
        }

        .lv-root .lv-files-card {
            grid-column: 1;
            grid-row: 1;
        }

        .lv-root .lv-main {
            grid-column: 1;
            grid-row: 2;
        }

        .lv-root .lv-info-card {
            grid-column: 1;
            grid-row: 3;
        }

        .lv-root .lv-files-header {
            border-bottom: 0;
        }

        .lv-root .lv-files-collapse {
            border-top: 1px solid var(--la-border, var(--border-color));
        }

        .lv-root .lv-files-toggle {
            pointer-events: auto;
            cursor: pointer;
            padding: 0.7rem 0.9rem;
        }

        .lv-root .lv-files-toggle:focus-visible {
            outline: none;
            box-shadow: inset 0 0 0 2px var(--la-focus-ring, rgba(190, 242, 100, 0.42));
            border-radius: var(--bs-card-inner-border-radius, 9px);
        }

        .lv-root .lv-files-toggle-main .card-title {
            font-size: 0.96rem;
            line-height: 1.3;
        }

        .lv-root .lv-file-list {
            max-height: 260px;
        }
    }

    @media (max-width: 767.98px) {
        #app:has(.lv-root) .content-header h1 {
            flex-wrap: wrap;
            row-gap: 0.35rem;
        }

        #app:has(.lv-root) .content-header h1 small {
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .lv-root .la-toolbar {
            gap: 10px;
        }

        .lv-root .lv-filter-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px;
            width: 100%;
        }

        .lv-root .lv-search-input {
            grid-column: 1 / -1;
            grid-row: 1;
            width: 100% !important;
            min-height: 36px;
        }

        .lv-root .lv-level-select {
            grid-column: 1;
            grid-row: 2;
            width: 100% !important;
            min-width: 0;
            min-height: 36px;
        }

        .lv-root .lv-per-page-select {
            grid-column: 2;
            grid-row: 2;
            min-width: 78px;
            min-height: 36px;
        }

        .lv-root .lv-filter-submit {
            grid-column: 1 / -1;
            grid-row: 3;
            display: flex;
            align-items: stretch;
            gap: 8px;
            width: 100%;
        }

        .lv-root .lv-filter-submit .lv-apply-btn {
            flex: 1 1 auto;
            min-height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .lv-root .lv-filter-submit .lv-reset-btn {
            flex: 0 0 auto;
            min-height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .lv-root .lv-toolbar-actions {
            width: 100%;
            padding-top: 10px;
            border-top: 1px solid var(--la-border, var(--border-color));
            justify-content: flex-start;
            gap: 8px;
        }

        .lv-root .lv-toolbar-actions > .btn,
        .lv-root .lv-toolbar-actions > form > .btn {
            min-height: 36px;
            min-width: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .lv-root .lv-toolbar-actions .log-live {
            margin-right: auto;
            padding-left: 12px;
            padding-right: 12px;
        }

        .lv-root .lv-level-bar {
            flex-wrap: nowrap !important;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding: 2px 2px 6px;
            scrollbar-width: thin;
        }

        .lv-root .lv-level-pill {
            flex: 0 0 auto;
            padding: 5px 10px;
        }

        .lv-root .lv-table-wrap {
            overflow-x: visible;
        }

        .lv-root #lv-table {
            display: block;
            width: 100%;
        }

        .lv-root #lv-table > thead {
            display: none;
        }

        .lv-root #lv-table > tbody {
            display: block;
            width: 100%;
            border-top: 0;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 8px;
            padding: 12px 14px;
            border-bottom: 1px solid var(--la-border, var(--border-color));
            background: transparent;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row:last-child {
            border-bottom: 0;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row:hover {
            background-color: var(--bs-table-hover-bg, rgba(190, 242, 100, 0.08));
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row > td {
            display: block;
            padding: 0 !important;
            border: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            white-space: normal !important;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row > td.lv-cell-level {
            order: 1;
            flex: 0 0 auto;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row > td.lv-cell-env {
            order: 2;
            flex: 0 0 auto;
            font-size: 0.8rem;
            color: var(--la-text-secondary, var(--text-muted));
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row > td.lv-cell-time {
            order: 3;
            flex: 0 1 auto;
            margin-left: auto;
            font-size: 0.76rem;
            color: var(--la-text-muted, var(--text-muted));
            white-space: nowrap !important;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row > td.lv-cell-message {
            order: 4;
            flex: 1 0 100%;
            width: 100%;
            min-width: 0;
            margin-top: 2px;
        }

        .lv-root .lv-message {
            display: block;
            width: 100%;
            padding: 7px 10px;
            font-size: 0.78rem;
            line-height: 1.5;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row > td.lv-cell-actions {
            order: 5;
            flex: 1 0 100%;
            width: 100%;
            text-align: left !important;
            padding-top: 2px !important;
        }

        .lv-root #lv-table > tbody > tr.lv-entry-row > td.lv-cell-actions .la-row-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            width: 100%;
        }

        .lv-root .lv-trace-toggle {
            height: 34px;
            padding: 0 12px;
            font-size: 0.8rem;
        }

        .lv-root #lv-table .la-row-btn {
            width: 34px;
            height: 34px;
        }

        .lv-root #lv-table > tbody > tr.lv-trace-row {
            display: block;
            width: 100%;
            border: 0;
        }

        .lv-root #lv-table > tbody > tr.lv-trace-row > td {
            display: block;
            width: 100%;
            padding: 0 !important;
            border: 0 !important;
            white-space: normal !important;
        }

        .lv-root .lv-trace-header {
            padding: 8px 12px;
            gap: 8px;
            flex-wrap: wrap;
        }

        .lv-root .lv-trace-copy-btn {
            height: 30px;
            padding: 0 10px;
        }

        .lv-root .lv-trace-content {
            padding: 10px 12px;
            max-height: 300px;
            font-size: 0.74rem;
            line-height: 1.5;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .lv-root #lv-table > tbody > tr#lv-empty-row {
            display: block;
            width: 100%;
        }

        .lv-root #lv-table > tbody > tr#lv-empty-row > td {
            display: block;
            width: 100%;
            padding: 0 !important;
            border: 0 !important;
            white-space: normal !important;
        }

        .lv-root .lv-pagination-footer {
            padding: 10px 14px;
            gap: 8px;
        }

        .lv-root .lv-pagination-footer .btn {
            min-height: 36px;
            display: inline-flex;
            align-items: center;
        }

        .lv-root .lv-info-row--path {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .lv-root .lv-info-row--path .lv-info-val {
            width: 100%;
            text-align: left;
        }

        .lv-root .lv-info-row--path .la-code {
            display: block;
            width: 100%;
            word-break: break-all;
        }
    }
</style>

<div class="lv-root" id="lv-root"
     data-tail-url="{{ $tailPath }}"
     data-end-offset="{{ (int) $end }}"
     data-filter-level="{{ $filterLevel }}"
     data-filter-query="{{ $searchQuery }}"
     data-label-copied="{{ trans('lavero-admin-logs::log-viewer.copied') }}"
     data-label-copy="{{ trans('lavero-admin-logs::log-viewer.copy') }}"
     data-label-copy-failed="{{ trans('lavero-admin-logs::log-viewer.copy_failed') }}"
     data-label-not-found="{{ trans('lavero-admin-logs::log-viewer.not_found') }}"
     data-label-tail-error="{{ trans('lavero-admin-logs::log-viewer.tail_error') }}"
     data-label-live-on="{{ trans('lavero-admin-logs::log-viewer.live_on') }}"
     data-label-live-off="{{ trans('lavero-admin-logs::log-viewer.live_off') }}">

    @if(!$hasFile && empty($logFilesMeta))
        <div class="card">
            <div class="card-body">
                <div class="la-empty">
                    <div class="la-empty__icon"><i class="icon-exclamation-triangle"></i></div>
                    <div class="la-empty__title">{{ trans('lavero-admin-logs::log-viewer.empty_files') }}</div>
                    <div class="la-empty__desc">{{ trans('lavero-admin-logs::log-viewer.empty_files_desc') }}</div>
                </div>
            </div>
        </div>
    @else
        <div class="lv-layout">
            <div class="lv-main">
                <div class="la-toolbar">
                    <form method="GET" action="{{ route('log-viewer-file', ['file' => $fileParam]) }}" class="la-toolbar-group lv-filter-form" id="lv-filter-form">
                        <select name="level" id="log-level-filter" class="form-select form-select-sm lv-level-select" style="width: auto;">
                            <option value="">{{ trans('lavero-admin-logs::log-viewer.all_levels') }}</option>
                            @foreach(array_keys(\LaveroAdmin\Admin\LogViewer\LogViewer::$levelColors) as $lvl)
                                <option value="{{ $lvl }}" @selected($filterLevel === $lvl)>{{ $lvl }}</option>
                            @endforeach
                        </select>

                        <input type="text"
                               name="q"
                               id="log-search-input"
                               value="{{ $searchQuery }}"
                               class="form-control form-control-sm lv-search-input"
                               style="width: 220px;"
                               placeholder="{{ trans('lavero-admin-logs::log-viewer.filter_logs') }}">

                        <select name="per_page" id="log-per-page" class="form-select form-select-sm la-tabular lv-per-page-select" style="width: auto;" title="{{ trans('lavero-admin-logs::log-viewer.per_page') }}">
                            @foreach($pageSizes as $sizeOption)
                                <option value="{{ $sizeOption }}" @selected($perPage === $sizeOption)>{{ $sizeOption }}</option>
                            @endforeach
                        </select>

                        <div class="lv-filter-submit">
                            <button type="submit" class="btn btn-primary btn-sm lv-apply-btn">
                                <i class="icon-search me-1"></i>{{ trans('lavero-admin-logs::log-viewer.apply') }}
                            </button>

                            @if($isSearch)
                                <a href="{{ route('log-viewer-file', ['file' => $fileParam, 'per_page' => $perPage]) }}" class="btn btn-outline-secondary btn-sm lv-reset-btn">
                                    {{ trans('lavero-admin-logs::log-viewer.reset') }}
                                </a>
                            @endif
                        </div>
                    </form>

                    <div class="la-toolbar-group lv-toolbar-actions">
                        <button type="button" class="btn btn-outline-secondary btn-sm log-refresh" title="{{ trans('lavero-admin-logs::log-viewer.refresh') }}">
                            <i class="icon-sync-alt"></i>
                        </button>

                        @if($hasFile)
                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm log-live d-inline-flex align-items-center gap-2"
                                    title="{{ trans('lavero-admin-logs::log-viewer.live_off') }}">
                                <span class="lv-live-dot" id="live-dot"></span>
                                <span>{{ trans('lavero-admin-logs::log-viewer.live') }}</span>
                            </button>

                            <a href="{{ route('log-viewer-download', ['file' => $fileParam]) }}"
                               class="btn btn-outline-secondary btn-sm no-ajax"
                               title="{{ trans('lavero-admin-logs::log-viewer.download') }}">
                                <i class="icon-download"></i>
                            </a>

                            <form action="{{ route('log-viewer-clear', ['file' => $fileParam]) }}"
                                  method="POST"
                                  class="d-inline"
                                  data-lv-confirm="{{ trans('lavero-admin-logs::log-viewer.clear_confirm') }}"
                                  data-lv-confirm-text="{{ $fileName }}"
                                  data-lv-confirm-btn="{{ trans('lavero-admin-logs::log-viewer.clear') }}"
                                  data-lv-cancel-btn="{{ admin_trans('admin.cancel') }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-outline-warning btn-sm"
                                        title="{{ trans('lavero-admin-logs::log-viewer.clear') }}">
                                    <i class="icon-eraser"></i>
                                </button>
                            </form>

                            <form action="{{ route('log-viewer-delete', ['file' => $fileParam]) }}"
                                  method="POST"
                                  class="d-inline"
                                  data-lv-confirm="{{ trans('lavero-admin-logs::log-viewer.delete_confirm') }}"
                                  data-lv-confirm-text="{{ $fileName }}"
                                  data-lv-confirm-btn="{{ trans('lavero-admin-logs::log-viewer.delete') }}"
                                  data-lv-cancel-btn="{{ admin_trans('admin.cancel') }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm"
                                        title="{{ trans('lavero-admin-logs::log-viewer.delete') }}">
                                    <i class="icon-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                @if(!empty($levelCounts))
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 lv-level-bar">
                        @foreach($levelCounts as $lvl => $cnt)
                            @php
                                $badgeColor = \LaveroAdmin\Admin\LogViewer\LogViewer::$levelColors[$lvl] ?? 'secondary';
                                $isCurrentLevel = ($filterLevel === $lvl);
                                $levelUrl = $isCurrentLevel
                                    ? route('log-viewer-file', array_filter(['file' => $fileParam, 'q' => $searchQuery, 'per_page' => $perPage]))
                                    : route('log-viewer-file', array_filter(['file' => $fileParam, 'level' => $lvl, 'q' => $searchQuery, 'per_page' => $perPage]));
                            @endphp
                            <a href="{{ $levelUrl }}" class="lv-level-pill la-badge la-badge--{{ $badgeColor }} la-tabular {{ $isCurrentLevel ? 'fw-bold is-active' : '' }}">
                                <span class="la-dot la-dot--{{ $badgeColor }}"></span>
                                <span>{{ $lvl }}</span>
                                <span class="opacity-75">{{ $cnt }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($searchTruncated)
                    <div class="alert alert-warning py-2 px-3 mb-3 small">
                        <i class="icon-info-circle me-1"></i>{{ trans('lavero-admin-logs::log-viewer.search_truncated') }}
                    </div>
                @endif

                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive lv-table-wrap">
                            <table class="table table-hover align-middle mb-0" id="lv-table">
                                <thead>
                                    <tr>
                                        <th class="ps-3" style="width: 115px;">{{ trans('lavero-admin-logs::log-viewer.level') }}</th>
                                        <th style="width: 110px;">{{ trans('lavero-admin-logs::log-viewer.env') }}</th>
                                        <th style="width: 165px;">{{ trans('lavero-admin-logs::log-viewer.time') }}</th>
                                        <th>{{ trans('lavero-admin-logs::log-viewer.message') }}</th>
                                        <th class="text-end pe-3" style="width: 140px;">{{ trans('lavero-admin-logs::log-viewer.operations') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="lv-tbody">
                                    @forelse($logs as $index => $log)
                                        @php
                                            $lvl = strtoupper((string) ($log['level'] ?? ''));
                                            $badgeColor = \LaveroAdmin\Admin\LogViewer\LogViewer::$levelColors[$lvl] ?? 'secondary';
                                            $hasTrace = !empty($log['trace']);
                                        @endphp
                                        <tr class="lv-entry-row" data-level="{{ $lvl }}">
                                            <td class="ps-3 lv-cell-level"><span class="badge bg-{{ $badgeColor }}">{{ $lvl }}</span></td>
                                            <td class="lv-cell-env"><strong>{{ $log['env'] }}</strong></td>
                                            <td class="la-tabular text-nowrap lv-cell-time">{{ $log['time'] }}</td>
                                            <td class="lv-cell-message"><code class="la-code lv-message">{{ $log['info'] }}</code></td>
                                            <td class="text-end pe-3 lv-cell-actions">
                                                <div class="la-row-actions">
                                                    @if($hasTrace)
                                                        <button type="button"
                                                                class="btn btn-outline-primary lv-trace-toggle text-nowrap"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#trace-{{ $index }}"
                                                                aria-expanded="false">
                                                            <i class="icon-code"></i><span>{{ trans('lavero-admin-logs::log-viewer.exception') }}</span>
                                                        </button>
                                                    @endif
                                                    <button type="button"
                                                            class="la-row-btn lv-copy-btn"
                                                            data-copy-text="{{ $log['info'] }}"
                                                            title="{{ trans('lavero-admin-logs::log-viewer.copy') }}">
                                                        <i class="icon-copy"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @if($hasTrace)
                                            <tr class="lv-trace-row" data-level="{{ $lvl }}">
                                                <td colspan="5" class="p-0 border-0 lv-cell-trace">
                                                    <div class="collapse la-console lv-trace-box" id="trace-{{ $index }}">
                                                        <div class="lv-trace-header">
                                                            <span class="lv-trace-title">
                                                                <i class="icon-code"></i>{{ trans('lavero-admin-logs::log-viewer.stacktrace') }}
                                                            </span>
                                                            <button type="button"
                                                                    class="lv-trace-copy-btn lv-copy-btn"
                                                                    data-copy-text="{{ $log['trace'] }}">
                                                                <i class="icon-copy"></i><span>{{ trans('lavero-admin-logs::log-viewer.copy') }}</span>
                                                            </button>
                                                        </div>
                                                        <div class="lv-trace-content">{!! \LaveroAdmin\Admin\LogViewer\LogViewer::formatTraceHtml($log['trace']) !!}</div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr id="lv-empty-row">
                                            <td colspan="5" class="border-0">
                                                <div class="la-empty">
                                                    <div class="la-empty__icon"><i class="icon-file-alt"></i></div>
                                                    <div class="la-empty__title">{{ trans('lavero-admin-logs::log-viewer.empty_logs') }}</div>
                                                    <div class="la-empty__desc">{{ trans('lavero-admin-logs::log-viewer.empty_logs_desc') }}</div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($prevUrl || $nextUrl)
                        <div class="card-footer d-flex align-items-center justify-content-between lv-pagination-footer">
                            <div>
                                @if($prevUrl)
                                    <a href="{{ $prevUrl }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="icon-chevron-left me-1"></i>{{ trans('lavero-admin-logs::log-viewer.next') }}
                                    </a>
                                @endif
                            </div>
                            <div>
                                @if($nextUrl)
                                    <a href="{{ $nextUrl }}" class="btn btn-outline-secondary btn-sm">
                                        {{ trans('lavero-admin-logs::log-viewer.prev') }}<i class="icon-chevron-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card lv-files-card">
                <div class="card-header lv-files-header">
                    <button type="button"
                            class="lv-files-toggle"
                            data-bs-toggle="collapse"
                            data-bs-target="#lv-files-collapse"
                            aria-expanded="false"
                            aria-controls="lv-files-collapse">
                        <span class="lv-files-toggle-main">
                            <span class="card-title mb-0">{{ trans('lavero-admin-logs::log-viewer.files') }}</span>
                            @if($hasFile)
                                <span class="lv-files-current d-lg-none" title="{{ $fileName }}">{{ $fileName }}</span>
                            @endif
                        </span>
                        <span class="lv-files-toggle-meta">
                            <span class="badge bg-secondary la-tabular">{{ count($logFilesMeta) }}</span>
                            <i class="icon-chevron-down lv-files-chevron d-lg-none" aria-hidden="true"></i>
                        </span>
                    </button>
                </div>
                <div class="collapse d-lg-block lv-files-collapse" id="lv-files-collapse">
                    <div class="p-2 border-bottom">
                        <input type="text"
                               id="lv-file-search"
                               class="form-control form-control-sm"
                               placeholder="{{ trans('lavero-admin-logs::log-viewer.filter_files') }}">
                    </div>
                    <div class="card-body p-0 lv-file-list" id="lv-file-list">
                        @foreach($logFilesMeta as $item)
                            <a href="{{ route('log-viewer-file', ['file' => $item['param']]) }}"
                               class="lv-file-item {{ $item['name'] === $fileName ? 'is-active' : '' }}"
                               data-file-name="{{ strtolower($item['name']) }}"
                               title="{{ $item['name'] }}">
                                <div class="lv-file-name">
                                    <i class="icon-{{ $item['name'] === $fileName ? 'folder-open' : 'folder' }} me-1 opacity-75"></i>{{ $item['name'] }}
                                </div>
                                <div class="lv-file-meta la-tabular">
                                    <span>{{ $item['size_human'] }}</span>
                                    <span>{{ $item['updated_at'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            @if($hasFile)
                <div class="card lv-info-card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">{{ trans('lavero-admin-logs::log-viewer.info') }}</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="lv-info-row">
                            <span class="lv-info-label">{{ trans('lavero-admin-logs::log-viewer.size') }}</span>
                            <span class="lv-info-val la-tabular" id="lv-file-size">{{ $size }}</span>
                        </div>
                        <div class="lv-info-row">
                            <span class="lv-info-label">{{ trans('lavero-admin-logs::log-viewer.updated') }}</span>
                            <span class="lv-info-val la-tabular" id="lv-file-updated">{{ $updatedAt }}</span>
                        </div>
                        <div class="lv-info-row lv-info-row--path">
                            <span class="lv-info-label">{{ trans('lavero-admin-logs::log-viewer.path') }}</span>
                            <span class="lv-info-val"><code class="la-code">{{ $filePath }}</code></span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>

<script data-exec-on-popstate>
    (function () {
        var root = document.getElementById('lv-root');
        if (!root) {
            return;
        }

        // Clean up any previous live polling timer from an earlier PJAX render.
        if (window._lvPollTimer) {
            clearInterval(window._lvPollTimer);
            window._lvPollTimer = null;
        }

        var tailUrl = root.getAttribute('data-tail-url') || '';
        var pos = parseInt(root.getAttribute('data-end-offset') || '0', 10) || 0;
        var activeLevel = (root.getAttribute('data-filter-level') || '').toUpperCase();
        var activeQuery = (root.getAttribute('data-filter-query') || '').toLowerCase().trim();
        var labelCopied = root.getAttribute('data-label-copied') || 'Copied';
        var labelCopy = root.getAttribute('data-label-copy') || 'Copy';
        var labelNotFound = root.getAttribute('data-label-not-found') || 'Log file not found.';
        var labelTailError = root.getAttribute('data-label-tail-error') || 'Live tail stopped due to an error.';
        var labelLiveOn = root.getAttribute('data-label-live-on') || 'Pause live tail';
        var labelLiveOff = root.getAttribute('data-label-live-off') || 'Start live tail';

        function lvNotify(type, message) {
            if (!message) {
                return;
            }
            if (window.admin && admin.toastr && typeof admin.toastr[type] === 'function') {
                admin.toastr[type](message);
                return;
            }
            var icon = type === 'error' ? 'error' : (type === 'warning' ? 'warning' : 'info');
            if (window.admin && typeof window.admin.alert === 'function') {
                window.admin.alert(message, '', icon);
                return;
            }
            if (window.Swal && typeof window.Swal.fire === 'function') {
                window.Swal.fire({
                    text: message,
                    icon: icon,
                    confirmButtonColor: '#12161f',
                    confirmButtonText: (typeof __ === 'function' && __('confirm')) ? __('confirm') : 'OK'
                });
            }
        }

        function lvConfirm(options, onConfirmed) {
            var title = options.title || '';
            var text = options.text || '';
            var confirmText = options.confirmText || ((typeof __ === 'function' && __('confirm')) ? __('confirm') : 'OK');
            var cancelText = options.cancelText || ((typeof __ === 'function' && __('cancel')) ? __('cancel') : 'Cancel');

            if (window.Swal && typeof window.Swal.fire === 'function') {
                window.Swal.fire({
                    title: title,
                    text: text,
                    icon: options.icon || 'warning',
                    showCancelButton: true,
                    confirmButtonColor: options.confirmColor || '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: confirmText,
                    cancelButtonText: cancelText
                }).then(function (result) {
                    if (result && (result.isConfirmed || result.value)) {
                        onConfirmed();
                    }
                });
                return;
            }

            if (window.admin && typeof window.admin.confirm === 'function') {
                window.admin.confirm(text || title, text ? title : '', onConfirmed);
                return;
            }

            if (window.confirm(text ? (title + '\n' + text) : title)) {
                onConfirmed();
            }
        }

        var liveActive = false;
        var isFetching = false;

        function stopLive() {
            liveActive = false;
            if (window._lvPollTimer) {
                clearInterval(window._lvPollTimer);
                window._lvPollTimer = null;
            }
            var liveBtn = root.querySelector('.log-live');
            if (liveBtn) {
                liveBtn.classList.remove('is-playing');
                liveBtn.setAttribute('title', labelLiveOff);
            }
        }

        function matchesActiveFilter(row) {
            if (!row) {
                return false;
            }
            if (activeLevel) {
                var rowLevel = (row.getAttribute('data-level') || '').toUpperCase();
                if (rowLevel !== activeLevel) {
                    return false;
                }
            }
            if (activeQuery) {
                var text = (row.textContent || '').toLowerCase();
                if (text.indexOf(activeQuery) === -1) {
                    return false;
                }
            }
            return true;
        }

        function pollTail() {
            if (!liveActive || !tailUrl || isFetching || document.hidden) {
                return;
            }
            isFetching = true;

            var sep = tailUrl.indexOf('?') === -1 ? '?' : '&';
            var reqUrl = tailUrl + sep + 'offset=' + encodeURIComponent(pos);

            fetch(reqUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
                .then(function (res) {
                    if (res.status === 404) {
                        stopLive();
                        lvNotify('error', labelNotFound);
                        return null;
                    }
                    if (res.status === 401 || res.status === 403 || res.status === 419) {
                        stopLive();
                        lvNotify('error', labelTailError);
                        return null;
                    }
                    if (!res.ok) {
                        throw new Error('HTTP ' + res.status);
                    }
                    return res.json();
                })
                .then(function (payload) {
                    if (!payload) {
                        return;
                    }
                    if (!liveActive || !document.getElementById('lv-root')) {
                        stopLive();
                        return;
                    }

                    if (typeof payload.pos === 'number') {
                        pos = payload.pos;
                    }
                    if (payload.size) {
                        var sizeEl = document.getElementById('lv-file-size');
                        if (sizeEl) {
                            sizeEl.textContent = payload.size;
                        }
                    }
                    if (payload.updated) {
                        var updatedEl = document.getElementById('lv-file-updated');
                        if (updatedEl) {
                            updatedEl.textContent = payload.updated;
                        }
                    }

                    var logs = Array.isArray(payload.logs) ? payload.logs : [];
                    var tbody = document.getElementById('lv-tbody');
                    if (tbody && logs.length > 0) {
                        var emptyRow = document.getElementById('lv-empty-row');
                        if (emptyRow) {
                            emptyRow.remove();
                        }

                        var fragment = document.createDocumentFragment();
                        var temp = document.createElement('tbody');

                        for (var i = 0; i < logs.length; i++) {
                            temp.innerHTML = logs[i];
                            while (temp.firstChild) {
                                var node = temp.firstChild;
                                if (node.nodeType === 1 && (node.classList.contains('lv-entry-row') || node.classList.contains('lv-trace-row'))) {
                                    if (node.classList.contains('lv-entry-row') && !matchesActiveFilter(node)) {
                                        node.style.display = 'none';
                                    } else if (node.classList.contains('lv-trace-row') && activeQuery) {
                                        var prevRow = fragment.lastElementChild;
                                        if (prevRow && prevRow.style.display === 'none') {
                                            node.style.display = 'none';
                                        }
                                    }
                                }
                                fragment.appendChild(node);
                            }
                        }

                        tbody.insertBefore(fragment, tbody.firstChild);
                    }
                })
                .catch(function () {
                    // Keep polling silently on transient network glitches.
                })
                .finally(function () {
                    isFetching = false;
                });
        }

        function startLive() {
            if (!tailUrl) {
                return;
            }
            stopLive();
            liveActive = true;
            var liveBtn = root.querySelector('.log-live');
            if (liveBtn) {
                liveBtn.classList.add('is-playing');
                liveBtn.setAttribute('title', labelLiveOn);
            }
            pollTail();
            window._lvPollTimer = setInterval(pollTail, 3000);
        }

        // Refresh button
        var refreshBtn = root.querySelector('.log-refresh');
        if (refreshBtn && !refreshBtn.dataset.lvInitialized) {
            refreshBtn.dataset.lvInitialized = '1';
            refreshBtn.addEventListener('click', function () {
                if (window.admin && admin.ajax && typeof admin.ajax.reload === 'function') {
                    admin.ajax.reload();
                } else {
                    window.location.reload();
                }
            });
        }

        // Live tail button
        var liveBtn = root.querySelector('.log-live');
        if (liveBtn && !liveBtn.dataset.lvInitialized) {
            liveBtn.dataset.lvInitialized = '1';
            liveBtn.addEventListener('click', function () {
                if (liveActive) {
                    stopLive();
                } else {
                    startLive();
                }
            });
        }

        // Auto-submit filter form when changing level or per-page
        var filterForm = document.getElementById('lv-filter-form');
        var levelSelect = document.getElementById('log-level-filter');
        var perPageSelect = document.getElementById('log-per-page');
        [levelSelect, perPageSelect].forEach(function (el) {
            if (el && !el.dataset.lvInitialized) {
                el.dataset.lvInitialized = '1';
                el.addEventListener('change', function () {
                    if (filterForm) {
                        filterForm.submit();
                    }
                });
            }
        });

        // Sidebar file search
        var fileSearch = document.getElementById('lv-file-search');
        if (fileSearch && !fileSearch.dataset.lvInitialized) {
            fileSearch.dataset.lvInitialized = '1';
            fileSearch.addEventListener('input', function () {
                var q = (fileSearch.value || '').toLowerCase().trim();
                var items = root.querySelectorAll('#lv-file-list .lv-file-item');
                for (var i = 0; i < items.length; i++) {
                    var name = items[i].getAttribute('data-file-name') || '';
                    items[i].style.display = (!q || name.indexOf(q) !== -1) ? '' : 'none';
                }
            });
        }

        // Bind document-level listeners only once (PJAX-safe)
        if (!window._lvDocumentBound) {
            window._lvDocumentBound = true;

            document.addEventListener('click', function (event) {
                var copyBtn = event.target.closest ? event.target.closest('.lv-copy-btn') : null;
                if (!copyBtn) {
                    return;
                }
                var text = copyBtn.getAttribute('data-copy-text') || '';
                if (!text) {
                    return;
                }

                var currentRoot = document.getElementById('lv-root');
                var currentCopied = (currentRoot && currentRoot.getAttribute('data-label-copied')) || 'Copied';
                var currentCopy = (currentRoot && currentRoot.getAttribute('data-label-copy')) || 'Copy';
                var currentCopyFailed = (currentRoot && currentRoot.getAttribute('data-label-copy-failed')) || 'Failed to copy to clipboard.';

                var onSuccess = function () {
                    var prevTitle = copyBtn.getAttribute('title') || currentCopy;
                    copyBtn.classList.add('is-copied');
                    copyBtn.setAttribute('title', currentCopied);
                    var icon = copyBtn.querySelector('i');
                    if (icon) {
                        icon.className = 'icon-check';
                    }
                    lvNotify('success', currentCopied);
                    setTimeout(function () {
                        copyBtn.classList.remove('is-copied');
                        copyBtn.setAttribute('title', prevTitle);
                        if (icon) {
                            icon.className = 'icon-copy';
                        }
                    }, 1200);
                };

                var onError = function () {
                    lvNotify('error', currentCopyFailed);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(onSuccess).catch(onError);
                } else {
                    var ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try {
                        var copied = document.execCommand('copy');
                        if (copied) {
                            onSuccess();
                        } else {
                            onError();
                        }
                    } catch (e) {
                        onError();
                    }
                    document.body.removeChild(ta);
                }
            });

            document.addEventListener('submit', function (event) {
                var form = event.target;
                if (!form || !form.hasAttribute || !form.hasAttribute('data-lv-confirm')) {
                    return;
                }
                if (form.dataset.lvConfirmed === '1') {
                    delete form.dataset.lvConfirmed;
                    return;
                }
                var title = form.getAttribute('data-lv-confirm') || '';
                if (!title) {
                    return;
                }
                event.preventDefault();
                lvConfirm({
                    title: title,
                    text: form.getAttribute('data-lv-confirm-text') || '',
                    confirmText: form.getAttribute('data-lv-confirm-btn') || '',
                    cancelText: form.getAttribute('data-lv-cancel-btn') || '',
                    icon: form.getAttribute('data-lv-confirm-icon') || 'warning',
                    confirmColor: form.getAttribute('data-lv-confirm-color') || '#dc3545'
                }, function () {
                    if (window._lvPollTimer) {
                        clearInterval(window._lvPollTimer);
                        window._lvPollTimer = null;
                    }
                    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
                        btn.disabled = true;
                    });
                    form.dataset.lvConfirmed = '1';
                    HTMLFormElement.prototype.submit.call(form);
                });
            });

            var cleanupLive = function () {
                if (window._lvPollTimer) {
                    clearInterval(window._lvPollTimer);
                    window._lvPollTimer = null;
                }
            };
            document.addEventListener('pjax:start', cleanupLive);
            document.addEventListener('pjax:beforeReplace', cleanupLive);
        }
    })();
</script>
