<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'programs' => Program::query()->orderBy('date')->limit(2)->get(),
        ]);
    }
}
