<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    // Show all projects
    public function index()
    {
        $projects = Project::latest()->get();

        return view('backend.project.index', compact('projects'));
    }

    // Show create form
    public function create()
    {
        return view('backend.project.create');
    }

    // Store project
    public function store(Request $request)
    {
        $data = $request->validate([
            'project_name' => 'required|string|max:255',
            'category'     => 'required|string|max:255',
            'client'       => 'required|string|max:255',
            // 'budget'       => 'required|numeric|min:0',
            'start_date'   => 'nullable|date',
            'status'       => 'required|in:Pending,In Progress,Completed',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $directory = public_path('uploads/project');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $file = $request->file('image');
            $imageName = uniqid() . '_' . time() . '.' .
                $file->getClientOriginalExtension();

            $file->move($directory, $imageName);

            $data['image'] = 'uploads/project/' . $imageName;
        }

        Project::create($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $project = Project::findOrFail($id);

        return view('backend.project.edit', compact('project'));
    }

    // Update project
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $data = $request->validate([
            'project_name' => 'required|string|max:255',
            'category'     => 'required|string|max:255',
            'client'       => 'required|string|max:255',
            // 'budget'       => 'required|numeric|min:0',
            'start_date'   => 'nullable|date',
            'status'       => 'required|in:Pending,In Progress,Completed',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $directory = public_path('uploads/project');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $file = $request->file('image');
            $imageName = uniqid() . '_' . time() . '.' .
                $file->getClientOriginalExtension();

            $file->move($directory, $imageName);

            // Remove old image only when a replacement is uploaded
            if ($project->image) {
                $oldImage = public_path($project->image);

                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            $data['image'] = 'uploads/project/' . $imageName;
        }

        $project->update($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully!');
    }

    // Delete project
    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        if ($project->image) {
            $imagePath = public_path($project->image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }
}
