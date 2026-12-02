<?php

namespace App\Http\Controllers;

use App\Models\HeroImage;
use App\Models\ReferenceProject;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'heroImage' => HeroImage::active()->first(),
            'projects' => ReferenceProject::active()->ordered()->get(),
        ]);
    }
}
