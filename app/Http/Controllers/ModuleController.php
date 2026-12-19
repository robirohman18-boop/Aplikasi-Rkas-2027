<?php

namespace App\Http\Controllers;

/** Halaman penampung untuk menu yang modulnya dikerjakan di tahap berikutnya. */
class ModuleController extends Controller
{
    public function soon(string $slug)
    {
        $item = collect(config('menu'))
            ->flatMap(fn ($m) => $m['children'] ?? [[...$m, 'slug' => $m['slug'] ?? null]])
            ->firstWhere('slug', $slug);

        abort_unless($item, 404);

        return view('pages.soon', ['item' => $item]);
    }
}
