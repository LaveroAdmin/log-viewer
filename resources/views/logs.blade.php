<div class="row">
    <div class="col-md-10">
        <div class="card card-primary">
            <div class="card-header with-border d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-primary btn-sm log-refresh"><i class="icon-refresh"></i> {{ trans('admin.refresh') }}</button>
                <button type="button" class="btn btn-outline-secondary btn-sm log-live"><i id="live-indicator" class="icon-play"></i> </button>
                <select id="log-level-filter" class="form-select form-select-sm" style="width: auto;">
                    <option value="">ALL LEVELS</option>
                    @foreach(array_keys(\LaveroAdmin\Admin\LogViewer\LogViewer::$levelColors) as $lvl)
                        <option value="{{ $lvl }}">{{ $lvl }}</option>
                    @endforeach
                </select>
                <input type="text" id="log-search-input" class="form-control form-control-sm" style="width: 190px;" placeholder="Filter logs...">
                @if($fileName)
                    <a href="{{ route('log-viewer-download', ['file' => str_replace($bypass_protected_urls_find, $bypass_protected_urls_replace, $fileName)]) }}" class="btn btn-outline-secondary btn-sm no-ajax" title="Download">
                        <i class="icon-download"></i>
                    </a>
                    <form action="{{ route('log-viewer-clear', ['file' => str_replace($bypass_protected_urls_find, $bypass_protected_urls_replace, $fileName)]) }}" method="POST" class="d-inline" onsubmit="return confirm('Clear this log file?');">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Clear log"><i class="icon-trash"></i></button>
                    </form>
                @endif
                <div class="ms-auto">
                    <div class="btn-group">
                        @if ($prevUrl)
                        <a href="{{ $prevUrl }}" class="btn btn-outline-secondary btn-sm"><i class="icon-chevron-left"></i></a>
                        @endif
                        @if ($nextUrl)
                        <a href="{{ $nextUrl }}" class="btn btn-outline-secondary btn-sm"><i class="icon-chevron-right"></i></a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body no-padding">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>{{ trans('lavero-admin-logs::log-viewer.level') }}</th>
                                <th>{{ trans('lavero-admin-logs::log-viewer.env') }}</th>
                                <th>{{ trans('lavero-admin-logs::log-viewer.time') }}</th>
                                <th>{{ trans('lavero-admin-logs::log-viewer.message') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>

                        @foreach($logs as $index => $log)
                            <tr>
                                <td><span class="badge bg-{{\LaveroAdmin\Admin\LogViewer\LogViewer::$levelColors[$log['level']]}}">{{ $log['level'] }}</span></td>
                                <td><strong>{{ $log['env'] }}</strong></td>
                                <td style="width:150px;">{{ $log['time'] }}</td>
                                <td><code style="word-break: break-all;">{{ $log['info'] }}</code></td>
                                <td>
                                    @if(!empty($log['trace']))
                                    <a class="btn btn-primary btn-xs" style="position:absolute;right:20px;" data-bs-toggle="collapse" data-bs-target="#trace-{{$index}}"><i class="icon-info"></i>&nbsp;{{ trans('lavero-admin-logs::log-viewer.exception') }}&nbsp;</a>
                                    @endif
                                </td>
                            </tr>
                            @if (!empty($log['trace']))
                            <tr>
                                <td colspan="5" class="p-0 border-0"><div class="collapse la-console rounded-0 border-start-0 border-end-0" id="trace-{{$index}}">{{ $log['trace'] }}</div></td>
                            </tr>
                            @endif
                        @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-2">

        <div class="card card-solid">
            <div class="card-header with-border">
                <h3 class="card-title">{{ trans('lavero-admin-logs::log-viewer.files') }}</h3>
            </div>
            <div class="card-body no-padding">
                <ul class="nav nav-pills flex-column">
                    @foreach($logFiles as $logFile)
                        <li @if($logFile == $fileName)class="active"@endif>
                            <a href="{{ route('log-viewer-file', ['file' => str_replace($bypass_protected_urls_find,$bypass_protected_urls_replace,$logFile)]) }}"><i class="icon-{{ ($logFile == $fileName) ? 'folder-open' : 'folder' }}"></i>{{ $logFile }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="card card-solid mt-4">
            <div class="card-header with-border">
                <h3 class="card-title">{{ trans('admin.info') ?? 'Info' }}</h3>
            </div>
            <div class="card-body no-padding">
                <ul class="nav nav-pills nav-stacked">
                    <li style="margin: 10px;">
                        <a>{{ trans('lavero-admin-logs::log-viewer.size') }}: {{ $size }}</a>
                    </li>
                    <li style="margin: 10px;">
                        <a>{{ trans('lavero-admin-logs::log-viewer.updated') }}: {{ date('Y-m-d H:i:s', filectime($filePath)) }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<script data-exec-on-popstate>

    (function () {

        document.querySelector('.log-refresh').addEventListener('click', function() {
            admin.ajax.reload();
        });

        var pos = {{ $end }};

        function changePos(offset){
            pos = offset;
        }

        function fetch() {
            var url = '{{ $tailPath }}';
            var data = { offset: pos };
            admin.ajax.get(url, data, function (response) {
                var payload = (response && response.data) ? response.data : {};
                var logs = Array.isArray(payload.logs) ? payload.logs : [];
                var tbody = document.querySelector('.table tbody');
                if (tbody) {
                    for (var i = 0; i < logs.length; i++) {
                        tbody.insertAdjacentHTML('afterbegin', logs[i]);
                    }
                }
                if (typeof payload.pos !== 'undefined') {
                    changePos(payload.pos);
                }
            });
        }

        function clickDisableLive(event) {
            if (!event.target || event.target.getAttribute('id') !== 'live-indicator') {
                disableLive();
            }
        }

        function disableLive() {
            window.logViewerState = 'pause';
            document.removeEventListener('click', window._logViewerDisableLive || clickDisableLive);
            var indicator = document.querySelector('#live-indicator');
            if (indicator) {
                indicator.classList.add('icon-play');
                indicator.classList.remove('icon-pause');
            }
            if (window.refreshTimeout) {
                clearTimeout(window.refreshTimeout);
            }
        }

        window._logViewerDisableLive = clickDisableLive;

        var liveBtn = document.querySelector('.log-live');
        if (liveBtn && !liveBtn.dataset.lvInitialized) {
            liveBtn.dataset.lvInitialized = '1';
            liveBtn.addEventListener('click', function () {
                var indicator = document.querySelector('#live-indicator');
                if (typeof window.logViewerState === 'undefined' || window.logViewerState === 'pause') {
                    if (indicator) {
                        indicator.classList.add('icon-pause');
                        indicator.classList.remove('icon-play');
                    }

                    window.logViewerState = 'play';
                    setTimeout(function () {
                        document.removeEventListener('click', clickDisableLive);
                        document.addEventListener('click', clickDisableLive);
                    }, 10);
                } else {
                    window.logViewerState = 'pause';
                    disableLive();
                    return;
                }

                if (window.refreshTimeout) {
                    clearTimeout(window.refreshTimeout);
                }
                window.refreshTimeout = setTimeout(function () {
                    admin.ajax.reload();
                }, 5000);
            });
        }

        if (window.logViewerState === 'play') {
            var indicator = document.querySelector('#live-indicator');
            if (indicator) {
                indicator.classList.remove('icon-play');
                indicator.classList.add('icon-pause');
            }

            if (window.refreshTimeout) {
                clearTimeout(window.refreshTimeout);
            }
            window.refreshTimeout = setTimeout(function () {
                admin.ajax.reload();
            }, 5000);
        }
        var levelSelect = document.getElementById('log-level-filter');
        var searchInput = document.getElementById('log-search-input');
        function applyLogFilters() {
            var lvl = (levelSelect ? levelSelect.value : '').toUpperCase();
            var q = (searchInput ? searchInput.value : '').toLowerCase().trim();
            var rows = document.querySelectorAll('.table tbody tr');
            for (var i = 0; i < rows.length; i++) {
                var row = rows[i];
                if (row.querySelector('.collapse')) continue;
                var badge = row.querySelector('.badge');
                var rowLvl = badge ? badge.textContent.trim().toUpperCase() : '';
                var text = row.textContent.toLowerCase();
                var matchLvl = !lvl || rowLvl === lvl;
                var matchQ = !q || text.indexOf(q) !== -1;
                var show = matchLvl && matchQ;
                row.style.display = show ? '' : 'none';
                var next = rows[i + 1];
                if (next && next.querySelector('.collapse')) {
                    next.style.display = show ? '' : 'none';
                }
            }
        }
        if (levelSelect) levelSelect.addEventListener('change', applyLogFilters);
        if (searchInput) searchInput.addEventListener('input', applyLogFilters);
    })();

</script>