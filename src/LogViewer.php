<?php

namespace LaveroAdmin\Admin\LogViewer;

use LaveroAdmin\Admin\Extension;

/**
 * Laravel log file reader, parser, and viewer extension.
 */
class LogViewer extends Extension
{
    use BootExtension;

    /**
     * Maximum bytes read per fetch/tail call to prevent memory exhaustion.
     *
     * @var int
     */
    protected const MAX_READ_BYTES = 2097152;

    /**
     * Maximum bytes scanned during server-side filtered search.
     *
     * @var int
     */
    protected const MAX_SEARCH_BYTES = 4194304;

    /**
     * Allowed page size options.
     *
     * @var array<int, int>
     */
    public const PAGE_SIZES = [20, 50, 100, 200];

    /**
     * The selected log file name.
     *
     * @var string
     */
    public $file = '';

    /**
     * Enable bypass of protected filenames in request URLs.
     *
     * @var bool
     */
    public $bypass_protected_urls = false;

    /**
     * Strings to find in filenames when bypassing protected URLs.
     *
     * @var array<int, string>
     */
    public $bypass_protected_urls_find = [];

    /**
     * Replacement strings for filenames when bypassing protected URLs.
     *
     * @var array<int, string>
     */
    public $bypass_protected_urls_replace = [];

    /**
     * Resolved absolute path of the selected log file.
     *
     * @var string
     */
    protected $filePath = '';

    /**
     * Start and end byte offsets of the current page.
     *
     * @var array{start: int, end: int}
     */
    protected $pageOffset = ['start' => 0, 'end' => 0];

    /**
     * Bootstrap color mapping by log level.
     *
     * @var array<string, string>
     */
    public static $levelColors = [
        'EMERGENCY' => 'danger',
        'ALERT'     => 'danger',
        'CRITICAL'  => 'danger',
        'ERROR'     => 'danger',
        'WARNING'   => 'warning',
        'NOTICE'    => 'info',
        'INFO'      => 'info',
        'DEBUG'     => 'success',
    ];

    /**
     * Create a new LogViewer instance.
     *
     * @param string|null $file Optional log filename relative to storage/logs.
     *
     * @throws \Exception When an explicit filename is invalid or outside storage/logs.
     */
    public function __construct($file = null)
    {
        $this->bypass_protected_urls = (bool) static::config('bypass_protected_urls', false);
        if ($this->bypass_protected_urls) {
            $this->bypass_protected_urls_find    = (array) static::config('bypass_protected_urls_find', ['.']);
            $this->bypass_protected_urls_replace = (array) static::config('bypass_protected_urls_replace', ['[dot]']);
        }

        if ($file === null) {
            $latest = $this->getLastModifiedLog();
            if ($latest === null) {
                $this->file = '';
                $this->filePath = '';

                return;
            }
            $file = $latest;
        }

        $file = (string) $file;
        if ($this->bypass_protected_urls) {
            $file = $this->revert_bypass($file);
        }

        $this->file = $file;

        if ($this->file !== '') {
            $this->getFilePath();
        }
    }

    /**
     * Whether a valid log file is currently loaded.
     *
     * @return bool
     */
    public function hasFile(): bool
    {
        return $this->filePath !== '' && is_file($this->filePath);
    }

    /**
     * Encode a log filename for URLs when protected URL bypass is enabled.
     *
     * @param string $file Raw log filename.
     *
     * @return string
     */
    public function set_bypass($file): string
    {
        if (!$this->bypass_protected_urls || empty($this->bypass_protected_urls_find)) {
            return (string) $file;
        }

        return str_replace($this->bypass_protected_urls_find, $this->bypass_protected_urls_replace, (string) $file);
    }

    /**
     * Decode a bypassed log filename back to its original name.
     *
     * @param string $file Encoded log filename.
     *
     * @return string
     */
    public function revert_bypass($file): string
    {
        if (!$this->bypass_protected_urls || empty($this->bypass_protected_urls_replace)) {
            return (string) $file;
        }

        return str_replace($this->bypass_protected_urls_replace, $this->bypass_protected_urls_find, (string) $file);
    }

    /**
     * Resolve and validate the absolute path of the current log file.
     *
     * @return string
     *
     * @throws \Exception When the directory or file is missing, invalid, or outside storage/logs.
     */
    public function getFilePath(): string
    {
        if ($this->file === '') {
            return '';
        }

        if ($this->filePath === '') {
            $logsDir = realpath(storage_path('logs'));
            if ($logsDir === false) {
                throw new \Exception('Logs directory does not exist.');
            }

            $file = str_replace("\0", '', (string) $this->file);
            if ($file === '' || strpos($file, '..') !== false || strpos($file, '/') !== false || strpos($file, '\\') !== false) {
                throw new \Exception('Invalid log file name.');
            }

            $baseName = basename($file);
            if (strtolower(pathinfo($baseName, PATHINFO_EXTENSION)) !== 'log') {
                throw new \Exception('Invalid log file extension.');
            }

            $candidate = $logsDir . DIRECTORY_SEPARATOR . $baseName;
            $realPath = realpath($candidate);
            if ($realPath === false || strpos($realPath, $logsDir . DIRECTORY_SEPARATOR) !== 0 || !is_file($realPath)) {
                throw new \Exception('Log file does not exist.');
            }

            $this->file = $baseName;
            $this->filePath = $realPath;
        }

        return $this->filePath;
    }

    /**
     * Get the size of the current log file in bytes.
     *
     * @return int
     */
    public function getFilesize(): int
    {
        if (!$this->hasFile()) {
            return 0;
        }

        clearstatcache(true, $this->filePath);
        $size = @filesize($this->filePath);

        return $size === false ? 0 : (int) $size;
    }

    /**
     * Get the last modification timestamp of the current log file.
     *
     * @return int|null
     */
    public function getFileModifiedAt(): ?int
    {
        if (!$this->hasFile()) {
            return null;
        }

        clearstatcache(true, $this->filePath);
        $mtime = @filemtime($this->filePath);

        return $mtime === false ? null : (int) $mtime;
    }

    /**
     * Get sorted `.log` filenames from storage/logs.
     *
     * @param int  $count     Maximum number of files to return (0 for unlimited).
     * @param bool $onlyFiles Kept for backward compatibility; only regular `.log` files are returned.
     *
     * @return array<int, string>
     */
    public function getLogFiles($count = 0, $onlyFiles = true): array
    {
        $pattern = storage_path('logs/*.log');
        $files = @glob($pattern);
        if (!is_array($files) || empty($files)) {
            return [];
        }

        $files = array_filter($files, static function (string $path): bool {
            return is_file($path) && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'log';
        });

        if (empty($files)) {
            return [];
        }

        $mtimes = [];
        foreach ($files as $path) {
            $mtimes[$path] = (int) (@filemtime($path) ?: 0);
        }

        arsort($mtimes);
        $names = array_map('basename', array_keys($mtimes));

        if ($count > 0) {
            return array_slice($names, 0, $count);
        }

        return $names;
    }

    /**
     * Get `.log` files along with size and last-modified metadata.
     *
     * @param int $count Maximum number of files to return (0 for unlimited).
     *
     * @return array<int, array{name: string, param: string, size: int, size_human: string, mtime: int, updated_at: string}>
     */
    public function getLogFilesWithMeta(int $count = 0): array
    {
        $logsDir = storage_path('logs');
        $items = [];

        foreach ($this->getLogFiles($count, true) as $name) {
            $fullPath = $logsDir . DIRECTORY_SEPARATOR . $name;
            $size = (int) (@filesize($fullPath) ?: 0);
            $mtime = (int) (@filemtime($fullPath) ?: 0);

            $items[] = [
                'name'       => $name,
                'param'      => $this->set_bypass($name),
                'size'       => $size,
                'size_human' => static::bytesToHuman($size),
                'mtime'      => $mtime,
                'updated_at' => $mtime > 0 ? date('Y-m-d H:i', $mtime) : '',
            ];
        }

        return $items;
    }

    /**
     * Get the most recently modified `.log` filename.
     *
     * @return string|null
     */
    public function getLastModifiedLog(): ?string
    {
        $logs = $this->getLogFiles(1, true);

        return $logs[0] ?? null;
    }

    /**
     * Get the previous (older entries) page URL.
     *
     * @param int $perPage Entries per page.
     *
     * @return string|false
     */
    public function getPrevPageUrl(int $perPage = 20)
    {
        if (!$this->hasFile() || $this->pageOffset['end'] >= $this->getFilesize() - 1) {
            return false;
        }

        $params = [
            'file'   => $this->set_bypass($this->file),
            'offset' => $this->pageOffset['end'],
        ];
        if ($perPage !== 20) {
            $params['per_page'] = $perPage;
        }

        return route('log-viewer-file', $params);
    }

    /**
     * Get the next (newer entries) page URL.
     *
     * @param int $perPage Entries per page.
     *
     * @return string|false
     */
    public function getNextPageUrl(int $perPage = 20)
    {
        if (!$this->hasFile() || $this->pageOffset['start'] <= 0) {
            return false;
        }

        $params = [
            'file'   => $this->set_bypass($this->file),
            'offset' => -$this->pageOffset['start'],
        ];
        if ($perPage !== 20) {
            $params['per_page'] = $perPage;
        }

        return route('log-viewer-file', $params);
    }

    /**
     * Fetch a page of log entries starting from the given byte offset.
     *
     * @param int|string|null $seek   Byte offset (positive reads forward, negative/zero reads backward).
     * @param int             $lines  Number of log entries to return.
     * @param int             $buffer Chunk read size in bytes.
     *
     * @return array<int, array<string, string>>
     *
     * @see http://www.geekality.net/2011/05/28/php-tail-tackling-large-files/
     */
    public function fetch($seek = 0, int $lines = 20, int $buffer = 4096): array
    {
        if (!$this->hasFile()) {
            $this->pageOffset = ['start' => 0, 'end' => 0];

            return [];
        }

        $fileSize = $this->getFilesize();
        if ($fileSize === 0) {
            $this->pageOffset = ['start' => 0, 'end' => 0];

            return [];
        }

        $lines = max(1, min(200, $lines));
        $seek = (int) $seek;

        $f = @fopen($this->filePath, 'rb');
        if ($f === false) {
            $this->pageOffset = ['start' => 0, 'end' => 0];

            return [];
        }

        if ($seek !== 0) {
            $target = min(abs($seek), max(0, $fileSize - 1));
            fseek($f, $target);
        } else {
            fseek($f, 0, SEEK_END);
        }

        $currentPos = ftell($f);
        if ($currentPos > 0) {
            fseek($f, -1, SEEK_CUR);
            if (fread($f, 1) !== "\n") {
                $lines -= 1;
            }
        }

        $bytesRead = 0;
        $output = '';

        if ($seek > 0) {
            $this->pageOffset['start'] = (int) ftell($f);

            while (!feof($f) && $lines >= 0 && $bytesRead < self::MAX_READ_BYTES) {
                $chunk = fread($f, $buffer);
                if ($chunk === false || $chunk === '') {
                    break;
                }
                $bytesRead += strlen($chunk);
                $output .= $chunk;
                $lines -= substr_count($chunk, "\n[20");
            }

            $this->pageOffset['end'] = (int) ftell($f);

            while ($lines++ < 0) {
                $pos = strrpos($output, "\n[20");
                if ($pos === false) {
                    break;
                }
                $strpos = $pos + 1;
                $tailLen = strlen($output) - $strpos;
                $output = substr($output, 0, $strpos);
                $this->pageOffset['end'] -= $tailLen;
            }
        } else {
            $this->pageOffset['end'] = (int) ftell($f);

            while (ftell($f) > 0 && $lines >= 0 && $bytesRead < self::MAX_READ_BYTES) {
                $offset = min((int) ftell($f), $buffer);
                fseek($f, -$offset, SEEK_CUR);
                $chunk = fread($f, $offset);
                if ($chunk === false || $chunk === '') {
                    break;
                }
                $chunkLen = strlen($chunk);
                $bytesRead += $chunkLen;
                $output = $chunk . $output;
                fseek($f, -$chunkLen, SEEK_CUR);
                $lines -= substr_count($chunk, "\n[20");
            }

            $this->pageOffset['start'] = (int) ftell($f);

            while ($lines++ < 0) {
                $pos = strpos($output, "\n[20");
                if ($pos === false) {
                    break;
                }
                $strpos = $pos + 1;
                $output = substr($output, $strpos);
                $this->pageOffset['start'] += $strpos;
            }
        }

        fclose($f);

        return $this->parseLog($output);
    }

    /**
     * Search log entries from the end of the file matching query and/or level.
     *
     * @param string $query    Case-insensitive substring query.
     * @param string $level    Optional log level filter (e.g. `ERROR`).
     * @param int    $limit    Maximum matching entries to return.
     * @param int    $maxBytes Maximum bytes to scan from EOF (defaults to MAX_SEARCH_BYTES).
     *
     * @return array{logs: array<int, array<string, string>>, truncated: bool, scanned_bytes: int}
     */
    public function search(string $query = '', string $level = '', int $limit = 50, int $maxBytes = 0): array
    {
        if (!$this->hasFile()) {
            return ['logs' => [], 'truncated' => false, 'scanned_bytes' => 0];
        }

        $fileSize = $this->getFilesize();
        if ($fileSize === 0) {
            return ['logs' => [], 'truncated' => false, 'scanned_bytes' => 0];
        }

        $limit = max(1, min(200, $limit));
        $maxBytes = $maxBytes > 0 ? $maxBytes : self::MAX_SEARCH_BYTES;
        $needle = mb_strtolower(trim($query));
        $levelFilter = strtoupper(trim($level));

        $f = @fopen($this->filePath, 'rb');
        if ($f === false) {
            return ['logs' => [], 'truncated' => false, 'scanned_bytes' => 0];
        }

        $readSize = min($fileSize, $maxBytes);
        $truncated = $fileSize > $maxBytes;
        $startPos = $fileSize - $readSize;

        fseek($f, $startPos);
        $output = '';
        $remaining = $readSize;

        while ($remaining > 0 && !feof($f)) {
            $chunk = fread($f, min(65536, $remaining));
            if ($chunk === false || $chunk === '') {
                break;
            }
            $output .= $chunk;
            $remaining -= strlen($chunk);
        }

        fclose($f);

        $this->pageOffset = ['start' => $startPos, 'end' => $fileSize];

        $entries = $this->parseLog($output);
        $matched = [];

        foreach ($entries as $entry) {
            if ($levelFilter !== '' && strtoupper($entry['level']) !== $levelFilter) {
                continue;
            }

            if ($needle !== '') {
                $haystack = mb_strtolower(
                    $entry['time'] . ' ' . $entry['env'] . ' ' . $entry['level'] . ' ' . $entry['info'] . ' ' . $entry['trace']
                );
                if (mb_strpos($haystack, $needle) === false) {
                    continue;
                }
            }

            $matched[] = $entry;
            if (count($matched) >= $limit) {
                break;
            }
        }

        return [
            'logs'          => $matched,
            'truncated'     => $truncated,
            'scanned_bytes' => strlen($output),
        ];
    }

    /**
     * Read newly appended log entries starting from the given byte offset.
     *
     * @param int|string|null $seek Byte offset returned by the previous tail call.
     *
     * @return array{0: int, 1: array<int, string>, 2: array<string, int>}
     */
    public function tail($seek): array
    {
        if (!$this->hasFile()) {
            return [0, [], []];
        }

        $fileSize = $this->getFilesize();
        if ($fileSize === 0) {
            return [0, [], []];
        }

        $seek = (int) $seek;
        if ($seek > $fileSize) {
            // File was rotated or truncated since the last poll.
            $seek = 0;
        }

        $f = @fopen($this->filePath, 'rb');
        if ($f === false) {
            return [$seek, [], []];
        }

        if ($seek <= 0) {
            $start = max(0, $fileSize - self::MAX_READ_BYTES);
            fseek($f, $start);
        } else {
            fseek($f, $seek);
        }

        $output = '';
        $bytesRead = 0;

        while (!feof($f) && $bytesRead < self::MAX_READ_BYTES) {
            $chunk = fread($f, 4096);
            if ($chunk === false || $chunk === '') {
                break;
            }
            $bytesRead += strlen($chunk);
            $output .= $chunk;
        }

        $pos = (int) ftell($f);
        fclose($f);

        if (trim($output) === '') {
            return [$pos, [], []];
        }

        $parsed = $this->parseLog($output);
        $rows = [];
        foreach ($parsed as $log) {
            $rows[] = $this->renderTableRow($log);
        }

        return [$pos, $rows, static::countByLevel($parsed)];
    }

    /**
     * Delete the currently loaded log file.
     *
     * @return bool
     */
    public function deleteFile(): bool
    {
        if (!$this->hasFile()) {
            return false;
        }

        return @unlink($this->filePath);
    }

    /**
     * Count entries grouped by uppercase log level.
     *
     * @param array<int, array<string, string>> $logs Parsed log entries.
     *
     * @return array<string, int>
     */
    public static function countByLevel(array $logs): array
    {
        $counts = [];
        foreach ($logs as $log) {
            $level = strtoupper((string) ($log['level'] ?? ''));
            if ($level === '') {
                continue;
            }
            $counts[$level] = ($counts[$level] ?? 0) + 1;
        }

        return $counts;
    }

    /**
     * Format byte size into a human-readable string.
     *
     * @param int $bytes Size in bytes.
     *
     * @return string
     */
    public static function bytesToHuman(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $value = max(0, (float) $bytes);
        $lastIndex = count($units) - 1;

        for ($i = 0; $value >= 1024 && $i < $lastIndex; $i++) {
            $value /= 1024;
        }

        return round($value, 2) . ' ' . $units[$i];
    }

    /**
     * Safely format an exception/stack trace for display inside `.la-console`.
     *
     * @param string $trace Raw trace string (already redacted).
     *
     * @return string Escaped HTML markup.
     */
    public static function formatTraceHtml(string $trace): string
    {
        if ($trace === '') {
            return '';
        }

        $lines = preg_split("/\r\n|\r|\n/", $trace) ?: [];
        $html = [];

        foreach ($lines as $line) {
            $escaped = e($line);
            if (preg_match('/^#\d+\s/', $line)) {
                $isVendor = (strpos($line, '/vendor/') !== false || strpos($line, '\\vendor\\') !== false);
                $class = $isVendor ? 'lv-frame lv-frame-vendor' : 'lv-frame lv-frame-app';
                $html[] = '<span class="' . $class . '">' . $escaped . '</span>';
            } elseif (strpos($line, '{\"exception\"') === 0 || strpos($line, '{"exception"') === 0 || strpos($line, '[stacktrace]') === 0) {
                $html[] = '<span class="lv-frame-meta">' . $escaped . '</span>';
            } else {
                $html[] = $escaped;
            }
        }

        return implode("\n", $html);
    }

    /**
     * Render a single HTML table row for tail responses.
     *
     * @param array<string, string> $log Parsed log entry.
     *
     * @return string
     */
    protected function renderTableRow(array $log): string
    {
        $level = strtoupper((string) ($log['level'] ?? ''));
        $env = (string) ($log['env'] ?? '');
        $time = (string) ($log['time'] ?? '');
        $info = (string) ($log['info'] ?? '');
        $traceText = (string) ($log['trace'] ?? '');

        $color = self::$levelColors[$level] ?? 'secondary';
        $index = 'tail-' . bin2hex(random_bytes(4));

        $exceptionLabel = e(trans('lavero-admin-logs::log-viewer.exception'));
        $stacktraceLabel = e(trans('lavero-admin-logs::log-viewer.stacktrace'));
        $copyLabel = e(trans('lavero-admin-logs::log-viewer.copy'));

        $actions = '<button type="button" class="la-row-btn lv-copy-btn" data-copy-text="' . e($info) . '" title="' . $copyLabel . '"><i class="icon-copy"></i></button>';
        $trace = '';

        if ($traceText !== '') {
            $formattedTrace = static::formatTraceHtml($traceText);
            $actions = '<button type="button" class="btn btn-outline-primary lv-trace-toggle text-nowrap" data-bs-toggle="collapse" data-bs-target="#trace-' . $index . '" aria-expanded="false"><i class="icon-code"></i><span>' . $exceptionLabel . '</span></button>' . $actions;
            $trace = '<tr class="lv-trace-row" data-level="' . e($level) . '">'
                . '<td colspan="5" class="p-0 border-0 lv-cell-trace">'
                . '<div class="collapse la-console lv-trace-box" id="trace-' . $index . '">'
                . '<div class="lv-trace-header">'
                . '<span class="lv-trace-title"><i class="icon-code"></i>' . $stacktraceLabel . '</span>'
                . '<button type="button" class="lv-trace-copy-btn lv-copy-btn" data-copy-text="' . e($traceText) . '"><i class="icon-copy"></i><span>' . $copyLabel . '</span></button>'
                . '</div>'
                . '<div class="lv-trace-content">' . $formattedTrace . '</div>'
                . '</div></td></tr>';
        }

        $escapedLevel = e($level);
        $escapedEnv = e($env);
        $escapedTime = e($time);
        $escapedInfo = e($info);

        return '<tr class="lv-entry-row la-row-highlight" data-level="' . $escapedLevel . '">'
            . '<td class="ps-3 lv-cell-level"><span class="badge bg-' . $color . '">' . $escapedLevel . '</span></td>'
            . '<td class="lv-cell-env"><strong>' . $escapedEnv . '</strong></td>'
            . '<td class="la-tabular text-nowrap lv-cell-time">' . $escapedTime . '</td>'
            . '<td class="lv-cell-message"><code class="la-code lv-message">' . $escapedInfo . '</code></td>'
            . '<td class="text-end pe-3 lv-cell-actions"><div class="la-row-actions">' . $actions . '</div></td>'
            . '</tr>'
            . $trace;
    }

    /**
     * Parse raw Laravel/Monolog text into structured entries (newest first).
     *
     * @param string $raw Raw log text.
     *
     * @return array<int, array{time: string, env: string, level: string, info: string, trace: string}>
     */
    protected function parseLog(string $raw): array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return [];
        }

        $pattern = '/^\[(\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}(?:\.\d+)?)\]\s+([\w\-.]+)\.([A-Za-z]+):\s*/m';
        $matches = preg_split($pattern, $raw, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (!is_array($matches) || count($matches) < 5) {
            return [];
        }

        // Discard any partial text before the first complete log header.
        array_shift($matches);

        $parsed = [];
        foreach (array_chunk($matches, 4) as $chunk) {
            if (count($chunk) < 4) {
                continue;
            }

            $time = (string) $chunk[0];
            $env = (string) $chunk[1];
            $level = strtoupper((string) $chunk[2]);
            $body = trim((string) $chunk[3]);

            $info = $body;
            $trace = '';

            $exceptionMatch = null;
            if (preg_match('/\{[^{}\n]*"exception"\s*:/', $body, $exceptionMatch, PREG_OFFSET_CAPTURE)) {
                $exceptionPos = (int) $exceptionMatch[0][1];
                $info = trim(substr($body, 0, $exceptionPos));
                $trace = trim(substr($body, $exceptionPos));
            } elseif (($newlinePos = strpos($body, "\n")) !== false) {
                $info = trim(substr($body, 0, $newlinePos));
                $trace = trim(substr($body, $newlinePos + 1));
            }

            $parsed[] = [
                'time'  => $time,
                'env'   => $env,
                'level' => $level,
                'info'  => $this->redactSensitive($info),
                'trace' => $this->redactSensitive($trace),
            ];
        }

        // Preserve exact chronological order within the same second while showing newest first.
        return array_reverse($parsed);
    }

    /**
     * Mask sensitive credentials, tokens, and secrets in log lines.
     *
     * @param string $text Raw log message or trace.
     *
     * @return string
     */
    protected function redactSensitive(string $text): string
    {
        if ($text === '') {
            return '';
        }

        if (class_exists(\LaveroAdmin\Admin\Support\SensitiveDataRedactor::class)) {
            $text = \LaveroAdmin\Admin\Support\SensitiveDataRedactor::redactString($text);
        }

        $patterns = [
            '/(Bearer\s+)[A-Za-z0-9\-\._~\+\/]+=*/i' => '$1[REDACTED]',
            '/([\"\']?(?:password|passwd|secret|token|api_key|apikey|access_token|refresh_token|authorization|cookie)[\"\']?\s*[:=]\s*[\"\']?)([^\"\'\s,\}\]]+)/i' => '$1[REDACTED]',
        ];

        return (string) preg_replace(array_keys($patterns), array_values($patterns), $text);
    }
}
