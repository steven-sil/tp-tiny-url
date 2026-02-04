<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateUrlRequest;
use App\Http\Requests\DeleteUrlRequest;
use App\Http\Requests\EditUrlRequest;
use App\Http\Requests\UpdateUrlRequest;
use App\Models\Url;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    public function create()
    {
        return view('url.create');
    }

    public function store(CreateUrlRequest $request)
    {
        auth()->user()->urls()->create([
            'url'  => $request->validated('url'),
            'slug' => Str::ulid(),
        ]);

        return redirect()->route('dashboard');
    }

    public function edit(EditUrlRequest $request, Url $url)
    {
        return view('url.edit', ['url' => $url]);
    }

    public function update(UpdateUrlRequest $request, Url $url)
    {
        $url->update([
            'url'  => $request->validated('url'),
            'slug' => Str::ulid(),
        ]);

        return redirect()->route('dashboard');
    }

    public function destroy(DeleteUrlRequest $request, Url $url)
    {
        $url->delete();

        return redirect()->route('dashboard');
    }
}
