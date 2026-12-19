<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter');
        $query = Program::query()->orderBy('date');

        if ($filter === 'free') {
            $query->where('price', 0);
        } elseif ($filter === 'paid') {
            $query->where('price', '>', 0);
        } elseif ($filter === 'adult') {
            $query->where('age_restriction', 'like', '%18%');
        } elseif ($filter === 'family') {
            $query->where('age_restriction', 'not like', '%18%');
        }

        return view('programs.index', [
            'programs' => $query->paginate(12)->withQueryString(),
            'filter' => in_array($filter, ['free', 'paid', 'adult', 'family'], true) ? $filter : 'all',
        ]);
    }

    public function featured(): View|RedirectResponse
    {
        $program = Program::query()->orderBy('date')->first();

        if ($program === null) {
            return view('programs.featured-empty');
        }

        return redirect()->route('programs.show', $program);
    }

    public function show(Program $program): View
    {
        return view('programs.show', compact('program'));
    }
}
