<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.programs.index', [
            'programs' => Program::query()->orderByDesc('date')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new Program]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $images = collect($validated['images'] ?? [])
            ->map(fn ($image): string => $image->store('programs', 'public'))
            ->all();
        unset($validated['images'], $validated['remove_images']);
        $validated['images'] = $images;

        Program::create($validated);

        return redirect()->route('admin.programs.index')->with('status', 'Programm on loodud.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $images = $program->images ?? [];
        $removeImages = array_intersect($validated['remove_images'] ?? [], $images);

        foreach ($removeImages as $image) {
            Storage::disk('public')->delete($image);
        }

        $images = array_values(array_diff($images, $removeImages));
        $newImages = collect($validated['images'] ?? [])
            ->map(fn ($image): string => $image->store('programs', 'public'))
            ->all();

        unset($validated['images'], $validated['remove_images']);
        $validated['images'] = [...$images, ...$newImages];
        $program->update($validated);

        return redirect()->route('admin.programs.index')->with('status', 'Programm on uuendatud.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        foreach ($program->images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }

        $program->delete();

        return redirect()->route('admin.programs.index')->with('status', 'Programm on kustutatud.');
    }

    /** @return array<string, array<int, string>> */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:10000'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['string', 'max:255'],
            'date' => ['required', 'date'],
            'duration' => ['required', 'string', 'max:100'],
            'age_restriction' => ['required', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ];
    }
}
