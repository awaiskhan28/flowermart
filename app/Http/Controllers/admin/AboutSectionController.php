<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\AboutSection;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Traits\StoreImageTrait;

class AboutSectionController extends Controller
{
        use StoreImageTrait;

    public function edit()
    {
        $home = AboutSection::first();
        return view('admin.about_section.edit', compact('home'));
    }

    public function update(Request $request)
    {
        $home = AboutSection::first() ?? new AboutSection;
// dd($request->all());
        // Validate
        $request->validate([
            'about_title' => 'nullable|string|max:255',
            'about_highlight' => 'nullable|string|max:255',
            'about_description' => 'nullable|string',
            'button_text' => 'nullable|string',
            'button_link' => 'nullable|string',
            'experience_years' => 'nullable|string|max:10',
            'about_img1' => 'nullable|image|mimes:jpg,jpeg,png,gif',
            'about_img2' => 'nullable|image|mimes:jpg,jpeg,png,gif',
            'about_img3' => 'nullable|image|mimes:jpg,jpeg,png,gif',
            'counter_1' => 'nullable|string|max:20',
            'counter_2' => 'nullable|string|max:20',
            'counter_3' => 'nullable|string|max:20',
            'counter_4' => 'nullable|string|max:20',
        ]);

        // About text
        $home->about_title = $request->about_title;
        $home->about_highlight = $request->about_highlight;
        $home->about_description = $request->about_description;
        $home->experience_years = $request->experience_years;
        $home->button_link = $request->button_link;
        $home->button_text = $request->button_text;


        // Image uploads
        for ($i = 1; $i <= 3; $i++) {
            $fileInput = 'about_img' . $i;
            if ($request->hasFile($fileInput)) {
               $file_name = $this->verifyAndStoreImage($request,"$fileInput",config("global.user_image_upload_dir"));
                $home->{$fileInput} = $file_name;
            }
        }

        // Counters
        for ($i = 1; $i <= 4; $i++) {
            $home["counter_{$i}"] = $request->input("counter_{$i}");
        }

        $home->save();

        return redirect()->back()->with('success', 'Home section updated successfully!');
    }
}
