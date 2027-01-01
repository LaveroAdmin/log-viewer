<?php

namespace LaveroAdmin\Admin\LogViewer;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use LaveroAdmin\Admin\Facades\Admin;
use LaveroAdmin\Admin\Layout\Content;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * HTTP controller for viewing, searching, tailing, downloading, clearing, and deleting log files.
 */
class LogController extends Controller
{
    /**
     * Display the log viewer page for the selected or latest `.log` file.
     *
     * @param Request     $request Incoming HTTP request.
     * @param string|null $file    Optional log filename parameter.
     *
     * @return Content
     */
    public function index(Request $request, $file = null): Content
    {
        return Admin::content(function (Content $content) use ($file, $request) {
            $viewer = new LogViewer($file);
            $hasFile = $viewer->hasFile();

            $perPage = (int) $request->get('per_page', 20);
            if (!in_array($perPage, LogViewer::PAGE_SIZES, true)) {
                $perPage = 20;
            }

            $filterLevel = strtoupper(trim((string) $request->get('level', '')));
            if ($filterLevel !== '' && !array_key_exists($filterLevel, LogViewer::$levelColors)) {
                $filterLevel = '';
            }

            $searchQuery = trim((string) $request->get('q', ''));
            $isSearch = ($filterLevel !== '' || $searchQuery !== '');
            $searchTruncated = false;

            if ($hasFile) {
                if ($isSearch) {
                    $result = $viewer->search($searchQuery, $filterLevel, $perPage);
                    $logs = $result['logs'];
                    $searchTruncated = $result['truncated'];
                    $prevUrl = false;
                    $nextUrl = false;
                } else {
                    $offset = $request->get('offset', 0);
                    $logs = $viewer->fetch($offset, $perPage);
                    $prevUrl = $viewer->getPrevPageUrl($perPage);
                    $nextUrl = $viewer->getNextPageUrl($perPage);
                }
            } else {
                $logs = [];
                $prevUrl = false;
                $nextUrl = false;
            }

            $fileParam = $hasFile ? $viewer->set_bypass($viewer->file) : '';
            $mtime = $viewer->getFileModifiedAt();

            $content->header(trans('lavero-admin-logs::log-viewer.title'));
            if ($hasFile) {
                $content->description($viewer->file);
            }

            $content->body(view('lavero-admin-logs::logs', [
                'hasFile'         => $hasFile,
                'logs'            => $logs,
                'levelCounts'     => LogViewer::countByLevel($logs),
                'logFilesMeta'    => $viewer->getLogFilesWithMeta(),
                'fileName'        => $viewer->file,
                'fileParam'       => $fileParam,
                'filePath'        => $viewer->getFilePath(),
                'end'             => $viewer->getFilesize(),
                'size'            => LogViewer::bytesToHuman($viewer->getFilesize()),
                'updatedAt'       => $mtime !== null ? date('Y-m-d H:i:s', $mtime) : '',
                'tailPath'        => $hasFile ? route('log-viewer-tail', ['file' => $fileParam]) : '',
                'prevUrl'         => $prevUrl,
                'nextUrl'         => $nextUrl,
                'perPage'         => $perPage,
                'pageSizes'       => LogViewer::PAGE_SIZES,
                'filterLevel'     => $filterLevel,
                'searchQuery'     => $searchQuery,
                'isSearch'        => $isSearch,
                'searchTruncated' => $searchTruncated,
            ]));
        });
    }

    /**
     * Return newly appended log rows starting from the given byte offset.
     *
     * @param Request $request Incoming HTTP request.
     * @param string  $file    Log filename parameter.
     *
     * @return JsonResponse
     */
    public function tail(Request $request, $file): JsonResponse
    {
        $viewer = new LogViewer($file);
        if (!$viewer->hasFile()) {
            abort(404);
        }

        $offset = $request->get('offset', 0);
        [$pos, $logs, $counts] = $viewer->tail($offset);
        $mtime = $viewer->getFileModifiedAt();

        return response()->json([
            'pos'     => $pos,
            'logs'    => $logs,
            'counts'  => $counts,
            'size'    => LogViewer::bytesToHuman($viewer->getFilesize()),
            'updated' => $mtime !== null ? date('Y-m-d H:i:s', $mtime) : '',
        ]);
    }

    /**
     * Download the selected log file.
     *
     * @param string $file Log filename parameter.
     *
     * @return BinaryFileResponse
     */
    public function download($file): BinaryFileResponse
    {
        $viewer = new LogViewer($file);
        if (!$viewer->hasFile()) {
            abort(404);
        }

        $path = $viewer->getFilePath();

        return response()->download($path, basename($path));
    }

    /**
     * Truncate the selected log file.
     *
     * @param string $file Log filename parameter.
     *
     * @return RedirectResponse
     */
    public function clear($file): RedirectResponse
    {
        $viewer = new LogViewer($file);
        if (!$viewer->hasFile()) {
            admin_toastr(trans('lavero-admin-logs::log-viewer.not_found'), 'error');

            return redirect()->route('log-viewer-index');
        }

        $path = $viewer->getFilePath();
        $fileParam = $viewer->set_bypass($viewer->file);

        if (is_writable($path) && @file_put_contents($path, '') !== false) {
            admin_toastr(trans('lavero-admin-logs::log-viewer.cleared'), 'success');
        } else {
            admin_toastr(trans('lavero-admin-logs::log-viewer.clear_failed'), 'error');
        }

        return redirect()->route('log-viewer-file', ['file' => $fileParam]);
    }

    /**
     * Delete the selected log file from storage/logs.
     *
     * @param string $file Log filename parameter.
     *
     * @return RedirectResponse
     */
    public function delete($file): RedirectResponse
    {
        $viewer = new LogViewer($file);
        if (!$viewer->hasFile()) {
            admin_toastr(trans('lavero-admin-logs::log-viewer.not_found'), 'error');

            return redirect()->route('log-viewer-index');
        }

        if ($viewer->deleteFile()) {
            admin_toastr(trans('lavero-admin-logs::log-viewer.deleted'), 'success');
        } else {
            admin_toastr(trans('lavero-admin-logs::log-viewer.delete_failed'), 'error');
        }

        return redirect()->route('log-viewer-index');
    }
}
