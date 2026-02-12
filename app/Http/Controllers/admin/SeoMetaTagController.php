<?php

namespace App\Http\Controllers\admin;

use App\Models\SeoMetaTag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class SeoMetaTagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $metaTags = SeoMetaTag::all();
        return view('admin.seo_meta_tags.index', compact('metaTags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.seo_meta_tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         $messages = [
            'page_url.required' => 'The page URL is mandatory.',
            'page_url.unique' => 'This page URL already exists. Please choose a different one.',
            'page_url.max' => 'The page URL may not be greater than :max characters.',
            'meta_title.max' => 'The meta title may not be greater than :max characters.',
            'meta_keywords.max' => 'The meta keywords may not be greater than :max characters.',
        ];
        $request->validate([
            'page_url' => 'required|unique:seo_meta_tags,page_url|max:255',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable|max:255',
        ],$messages);

        SeoMetaTag::create($request->all());

        return redirect()->route('admin.seo_meta_tags.index')
                         ->with('success', 'SEO Meta Tag created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SeoMetaTag $seoMetaTag)
    {
        return view('admin.seo_meta_tags.show', compact('seoMetaTag'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SeoMetaTag $seoMetaTag)
    {
        return view('admin.seo_meta_tags.edit', compact('seoMetaTag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SeoMetaTag $seoMetaTag)
    {
         $messages = [
            'page_url.required' => 'The page URL is mandatory.',
            'page_url.unique' => 'This page URL already exists. Please choose a different one.',
            'page_url.max' => 'The page URL may not be greater than :max characters.',
            'meta_title.max' => 'The meta title may not be greater than :max characters.',
            'meta_keywords.max' => 'The meta keywords may not be greater than :max characters.',
        ];
        $request->validate([
            'page_url' => 'required|max:255|unique:seo_meta_tags,page_url,' . $seoMetaTag->id,
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable|max:255',
        ],$messages);

        $seoMetaTag->update($request->all());

        return redirect()->route('admin.seo_meta_tags.index')
                         ->with('success', 'SEO Meta Tag updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SeoMetaTag $seoMetaTag)
    {
        $seoMetaTag->delete();

        return redirect()->route('admin.seo_meta_tags.index')
                         ->with('success', 'SEO Meta Tag deleted successfully.');
    }
}

