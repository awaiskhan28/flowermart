<?php

namespace App\Providers;

use App\Models\Categories;
use App\Models\CityPages;
use App\Models\ContactUsSetting;
use App\Models\MainCategories;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
         View::composer('*', function ($view) {
           $mainCategories=MainCategories::with(['categories','categories.children'])->where('active',1)->get();
            $browseCategory=Categories::whereNotNull('parent_id')->where('active',1)->where('main_category_id',4)->where('deleted',0)->limit(6)->get();
            $contactus=ContactUsSetting::first();

        $view->with([
            'mainCategories'=> $mainCategories,
            'browseCategory'=>$browseCategory,
            'contactus'=>$contactus,
            'listCityPages' => $this->listCityPages(),
        ]);
    });
        \Debugbar::disable();
            Paginator::useBootstrap(); // For Bootstrap 4

    }

    public function listCityPages()
    {
        try {
            $pages = CityPages::select('title', 'slug')->get();

            $result = $pages->map(function ($page) {
                $title = $page->title;
                // Capitalize the first word only
                $title = preg_replace_callback('/^\s*\w+/', function($matches) {
                    return ucfirst(strtolower($matches[0]));
                }, $title);
                return [
                    'title' => $title,
                    'url' => url('/' . $page->slug),
                ];
            });

            return $result;
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch city pages.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
