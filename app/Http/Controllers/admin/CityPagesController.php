<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\Validator;
use App\Models\Blog;
use App\Models\City;
use App\Models\News;
use App\Models\CityPages;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\StoreImageTrait;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;

class CityPagesController extends Controller
{
    use StoreImageTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if (!GetUserPermissions('testimonials_view')) {
            abort(404);
        }

        $page_heading = "City Pages";
        $cityPages = CityPages::orderby('id', 'desc')->get();

        return view('admin.city_pages.list', compact('page_heading', 'cityPages'));
    }

    public function create($id = null)
    {
        $cityPage = null;
        $selectedCities = [];
        $slug = '';
        $pageDescription = '';

        if ($id) {
            $cityPage = CityPages::with('cities')->findOrFail($id);
            $selectedCities = $cityPage->cities->pluck('id')->toArray();
            $slug = $cityPage->slug;
            $pageDescription = $cityPage->page_description;
        }

        $cities = City::orderBy('name')->get();

        return view('admin.city_pages.create', [
            'cityPage' => $cityPage,
            'id' => $id,
            'cities' => $cities,
            'selectedCities' => $selectedCities,
            'slug' => $slug,
            'pageDescription' => $pageDescription,
        ]);
    }
    public function store(Request $request)
    {
        $status = 0;
        $message = '';
        $errors = [];

        // Validate input
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('city_pages', 'slug')->ignore($request->id),
            ],
            'cities' => 'required|array|min:1',
            'cities.0' => 'exists:cities_data,id',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'Validation error occurred.',
                'errors' => $validator->errors(),
            ]);
        }

        try {
            // Prepare data
            $data = [
                'title' => $request->title,
                'slug' => Str::slug($request->slug),
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keyword' => $request->meta_keyword,
                'is_active' => $request->active ?? 1,
                'page_description' => $request->page_description ?? '',
                'updated_at' => now(),
            ];

            
            if ($request->id) {
                // Update existing city page
                $cityPage = CityPages::findOrFail($request->id);
                $cityPage->update($data);
            } else {
                // Create new city page
                $data['created_at'] = now();
                $cityPage = CityPages::create($data);
            }

            // Update city relation (sync with one city)
            $cityPage->cities()->sync($request->cities);

            return response()->json([
                'status' => 1,
                'message' => $request->id ? 'City Page updated successfully.' : 'City Page created successfully.',
            ]);
        } catch (\Exception $e) {
            \Log::error('CityPage Store Error: ' . $e->getMessage());

            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong. Please try again later.',
            ]);
        }
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $status = 0;
        $message = '';
        $o_data = [];

        $cityPage = CityPages::find($id);

        if ($cityPage) {
            $cityPage->delete(); // Permanently delete from database

            $status = 1;
            $message = "City Page permanently deleted successfully.";
        } else {
            $message = "City Page not found or already deleted.";
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'o_data' => $o_data
        ]);
    }


    public function change_status(Request $request)
    {
        $status = "0";
        $message = "";
        if (CityPages::where('id', $request->id)->update(['is_active' => $request->status])) {
            $status = "1";
            $msg = "Successfully activated";
            if (!$request->status) {
                $msg = "Successfully deactivated";
            }
            $message = $msg;
        } else {
            $message = "Something went wrong";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }
    
    
}
