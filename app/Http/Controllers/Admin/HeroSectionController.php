<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSectionModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HeroSectionController extends Controller
{
    public function index()
    {
        $heroes = HeroSectionModel::latest()->paginate(10);

        return view('backend.hero.index', compact('heroes'));
    }

    public function create()
    {
        return view('backend.hero.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Create public/hero folder if not exists
        $destinationPath = public_path('hero');

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        // Upload image directly into public/hero
        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

        $image->move($destinationPath, $imageName);

        $validated['image'] = 'hero/' . $imageName;

        HeroSectionModel::create($validated);

        return redirect()
            ->route('hero.index')
            ->with('success', 'Hero section created successfully.');
    }

    public function show(HeroSectionModel $hero)
    {
        return view('backend.hero.show', compact('hero'));
    }

    public function edit(HeroSectionModel $hero)
    {
        return view('backend.hero.edit', compact('hero'));
    }

    public function update(Request $request, HeroSectionModel $hero)
    {
        $validated = $request->validate([
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {

            // Delete old image
            if ($hero->image) {
                $oldImage = public_path($hero->image);

                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            // Create public/hero folder if not exists
            $destinationPath = public_path('hero');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // Upload new image
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

            $image->move($destinationPath, $imageName);

            $validated['image'] = 'hero/' . $imageName;
        }

        $hero->update($validated);

        return redirect()
            ->route('hero.index')
            ->with('success', 'Hero section updated successfully.');
    }

    public function destroy(HeroSectionModel $hero)
    {
        // Delete image from public/hero
        if ($hero->image) {
            $imagePath = public_path($hero->image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $hero->delete();

        return redirect()
            ->route('hero.index')
            ->with('success', 'Hero section deleted successfully.');
    }
}
