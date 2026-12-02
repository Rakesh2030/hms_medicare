<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();
        return view('backend.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('backend.clients.create');
    }

    // Store new client
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $directory = public_path('uploads/clients');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $image = $request->file('image');

            $imageName = uniqid() . '_' . time() . '.' .
                $image->getClientOriginalExtension();

            $image->move($directory, $imageName);

            $data['image'] = 'uploads/clients/' . $imageName;
        }

        Client::create($data);

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client added successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $client = Client::findOrFail($id);

        return view('backend.clients.edit', compact('client'));
    }

    // Update client
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $directory = public_path('uploads/clients');

            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $image = $request->file('image');

            $imageName = uniqid() . '_' . time() . '.' .
                $image->getClientOriginalExtension();

            $image->move($directory, $imageName);

            // Delete previous image if it exists
            if ($client->image) {
                $oldImage = public_path($client->image);

                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            $data['image'] = 'uploads/clients/' . $imageName;
        }

        $client->update($data);

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client updated successfully!');
    }

    // Delete client
    public function destroy($id)
    {
        $client = Client::findOrFail($id);

        if ($client->image) {
            $imagePath = public_path($client->image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client deleted successfully!');
    }
}
