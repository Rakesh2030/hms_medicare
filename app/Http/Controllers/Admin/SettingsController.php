<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
// use Faker\Core\File;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $settings = Setting::first();
        return view('backend.settings.index', compact('settings'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = new Setting();
        }

        $data = $request->validate([
            'logo_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'name'       => 'required|string|max:255',
            'title'      => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:settings,email,' . ($setting->id ?? 'NULL'),
            'mobile'     => 'required|string|max:20',
            'whatsapp'   => 'nullable|string|max:20',
            'address'    => 'nullable|string|max:255',
            'facebook'   => 'nullable|string|max:255',
            'instagram'  => 'nullable|string|max:255',
            'twitter'    => 'nullable|string|max:255',
            'youtube'    => 'nullable|string|max:255',
            'linkedin'   => 'nullable|string|max:255',
            'google_map' => 'nullable|string|max:255',
        ]);
        if ($request->hasFile('logo_image')) {

            if (!empty($setting->logo_image)) {
                $oldImage = public_path($setting->logo_image);

                if (File::exists($oldImage)) {
                    File::delete($oldImage);
                }
            }

            $image = $request->file('logo_image');

            $imageName = uniqid() . '_' . time() . '.' .
                $image->getClientOriginalExtension();

            $image->move(public_path('uploads/settings'), $imageName);

            $data['logo_image'] = 'uploads/settings/' . $imageName;
        } else {
            unset($data['logo_image']);
        }

        $setting->fill($data);
        $setting->save();

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Settings updated successfully!');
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
