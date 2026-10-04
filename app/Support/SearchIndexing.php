<?php

namespace App\Support;

use Illuminate\Http\Request;

final class SearchIndexing
{
    public static function allowed(Request $request): bool
    {
        // Never let an environment setting enable indexing on a preview host.
        return in_array(strtolower(rtrim($request->getHost(), '.')), [
            'cloudcarehost.com',
            'www.cloudcarehost.com',
        ], true);
    }
}
