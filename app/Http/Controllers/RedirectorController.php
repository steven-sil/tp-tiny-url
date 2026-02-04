<?php

namespace App\Http\Controllers;

use App\Models\Url;

class RedirectorController extends Controller
{
    public function __invoke(Url $url)
    {
        $url->increment('count_clicked');

        return redirect()->away($url->url);
    }
}
