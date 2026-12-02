<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Contact;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * 
     */
    public function enquiryIndex()
    {
        $enquiry = Enquiry::latest()->get();
        return view('backend.enquiry.index', compact('enquiry'));
    }
    public function enquiryDestroy($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiry.index')
            ->with('success', 'Enquiry deleted successfully.');
    }
    // public function projectIndex(){
    //     $enquiry = Enquiry::latest()->get();
    //     return view('backend.enquiry.index');
    // }
    public function careerIndex()
    {
        $career = Career::latest()->get();
        return view('backend.career.index', compact('career'));
    }
    public function careerDestroy($id)
    {
        $career = Career::findOrFail($id);
        $career->delete();

        return redirect()
            ->route('admin.career.index')
            ->with('success', 'Career application deleted successfully.');
    }
    public function contactIndex()
    {
        $contacts = Contact::latest()->get();
        return view('backend.contact.index', compact('contacts'));
    }
    public function contactDestroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()
            ->route('admin.contact.index')
            ->with('success', 'Contact submission deleted successfully.');
    }
    public function sliderIndex()
    {
        $sliders = Slider::latest()->get();
        return view('backend.slider.index', compact('sliders'));
    }

    public function index()
    {
        return view('backend.slider.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function sliderCreate()
    {
        return view('backend.slider.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sliderStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' =>'required',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $directory = public_path('sliders');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $image = $request->file('image');
        $imageName = Str::uuid() . '.' . $image->extension();

        $image->move($directory, $imageName);

        $slider = new Slider();
        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->status = $request->status;
        $slider->image = 'sliders/' . $imageName;
        $slider->save();

        return redirect()
            ->route('admin.slider.index')
            ->with('success', 'Slider added successfully!');
    }



    // Edit slider
    public function sliderEdit($id)
    {
        $slider = Slider::findOrFail($id);

        return view('backend.slider.edit', compact('slider'));
    }

    // Update slider
    public function sliderUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $slider = Slider::findOrFail($id);

        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->status = $request->status;

        if ($request->hasFile('image')) {
            $directory = public_path('sliders');

            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $oldImage = $slider->image;
            $image = $request->file('image');
            $imageName = Str::uuid() . '.' . $image->extension();

            $image->move($directory, $imageName);

            $slider->image = 'sliders/' . $imageName;

            // Delete old image
            if ($oldImage) {
                $oldImagePath = $directory . DIRECTORY_SEPARATOR
                    . basename($oldImage);

                if (File::isFile($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }
        }

        $slider->save();

        return redirect()->route('admin.slider.index')
            ->with('success', 'Slider updated successfully!');
    }

    // Delete slider
    public function sliderDelete($id)
    {
        $slider = Slider::findOrFail($id);

        if ($slider->image) {
            $imagePath = public_path(
                'sliders/' . basename($slider->image)
            );

            if (File::isFile($imagePath)) {
                File::delete($imagePath);
            }
        }

        $slider->delete();

        return redirect()->back()
            ->with('success', 'Slider deleted successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
