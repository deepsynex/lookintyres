<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Download a background export. The signed URL names the guard + user it was made for. */
class ExportDownloadController extends Controller
{
    public function __invoke(Request $request, string $file): BinaryFileResponse
    {
        $guard = in_array($request->query('guard'), ['web', 'company'], true) ? $request->query('guard') : 'web';
        abort_unless(auth($guard)->check() && (string) auth($guard)->id() === (string) $request->query('uid'), 403);

        $path = storage_path('app/private/exports/'.basename($file));
        abort_unless(is_file($path), 404, 'This export has expired.');

        return response()->download($path);
    }
}
