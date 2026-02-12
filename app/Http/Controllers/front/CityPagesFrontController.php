<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\City;
use App\Models\CityPages;
use App\Models\ProductModel;

class CityPagesFrontController extends Controller
{
    // public function show($slug = null)
    // {
    //     try {

    //         $cityPage = CityPages::with('cities')->where('slug', $slug)->firstOrFail();
    //         $city = $cityPage->cities->first();

    //         if (!$city) {
    //             return redirect()->route('home')->with('error', 'No city linked to this page.');
    //         }

    //         $cityId = $city->id;

    //         // Format title for SEO
    //         $cityPage->title = preg_replace_callback('/^\s*\w+/', function ($matches) {
    //             return ucfirst(strtolower($matches[0]));
    //         }, $cityPage->title);

    //         $page_heading = "Flowermart || " . ($cityPage->title ?? '');

    //         // Load main category if slug matched to one
    //         $category = Categories::where('slug', $slug)->first();
    //         $catId = $category?->id;

    //         // Get categories with products that match city delivery logic (All Cities or assigned to this city)
    //         $categories = Categories::where('active', 1)
    //             ->whereHas('products', function ($query) use ($cityId) {
    //                 $query->where('product_status', 1)
    //                     ->where('deleted', 0)
    //                     ->where(function ($q) use ($cityId) {
    //                         $q->where('delivery_type', 'all')
    //                           ->orWhere(function ($subQ) use ($cityId) {
    //                               $subQ->where('delivery_type', 'selected')
    //                                   ->whereHas('cities', function ($cQ) use ($cityId) {
    //                                       $cQ->where('id', $cityId); // cities_data PK is id
    //                                   });
    //                           });
    //                     });
    //             })
    //             ->get();

    //         // Get price stats for this city + category (if category available)
    //         $minPrice = 0;
    //         $maxPrice = 8000;

    //         if ($catId) {
    //             $priceStats = ProductModel::where('product_status', 1)
    //                 ->where('deleted', 0)
    //                 ->where(function ($q) use ($cityId) {
    //                     $q->where('delivery_type', 'all')
    //                         ->orWhere(function ($q2) use ($cityId) {
    //                             $q2->where('delivery_type', 'selected')
    //                                 ->whereHas('cities', function ($cq) use ($cityId) {
    //                                     $cq->where('city_id', $cityId);
    //                                 });
    //                         });
    //                 })
    //                 ->whereHas('product_category', function ($q) use ($catId) {
    //                     $q->where('category_id', $catId);
    //                 })
    //                 ->selectRaw('
    //                 MIN(CAST(sale_price AS DECIMAL(10,2))) as min_price,
    //                 MAX(CAST(sale_price AS DECIMAL(10,2))) as max_price
    //             ')
    //                 ->first();

    //             if ($priceStats && $priceStats->min_price !== $priceStats->max_price) {
    //                 $minPrice = $priceStats->min_price;
    //                 $maxPrice = $priceStats->max_price;
    //             }
    //         }

    //         return view('front_end.city_page', compact(
    //             'cityPage',
    //             'page_heading',
    //             'categories',
    //             'catId',
    //             'category',
    //             'minPrice',
    //             'maxPrice',
    //             'city'
    //         ));
    //     } catch (\Exception $e) {
    //         return redirect()->route('home')->with('error', 'City page not found.');
    //     }
    // }


    /**
     * Return list of all city pages with names and URLs.
     */

    public function show($slug = null)
    {
        try {
            $cityPage = CityPages::where('slug', $slug)->firstOrFail();
            $cities = $cityPage->cities;
            $cityId = $cities->pluck('id')->first(); // Use the first associated city

            $cityPage->title = preg_replace_callback('/^\s*\w+/', function ($matches) {
                return ucfirst(strtolower($matches[0]));
            }, $cityPage->title);

            // Format title for SEO

            $page_heading = "Flowermart || " . ($cityPage->title ?? '');

            // Load category if slug matches one
            $category = Categories::where('slug', $slug)->first();
            $catId = $category?->id;

            // $categories = Categories::where('active', 1)
            //     ->whereHas('products', function ($query) use ($cityId) {
            //         $query->where('product_status', 1)
            //             ->where('deleted', 0)
            //             ->where(function ($q) use ($cityId) {
            //                 $q->where('delivery_type', 'all')
            //                     ->orWhere(function ($subQ) use ($cityId) {
            //                         $subQ->where('delivery_type', 'selected')
            //                             ->whereHas('cities', function ($cityQuery) use ($cityId) {
            //                                 $cityQuery->where('city_id', $cityId);
            //                             });
            //                     });
            //             });
            //     }, '>=', 1)
            //     ->get();
            // Get categories with products that match city delivery logic
            $categories = Categories::where('active', 1)
                ->whereHas('products', function ($query) use ($cityId) {
                    $query->where('product_status', 1)
                        ->where('deleted', 0)
                        ->where(function ($q) use ($cityId) {
                            $q->where('delivery_type', 'all')
                                ->orWhere(function ($subQ) use ($cityId) {
                                    $subQ->where('delivery_type', 'selected')
                                        ->whereHas('cities', function ($cityQuery) use ($cityId) {
                                            $cityQuery->where('city_id', $cityId);
                                        });
                                });
                        });
                })
                ->get();
                

            // Calculate price range for this city
            $minPrice = 0;
            $maxPrice = 8000;

            // Get all products for this city to calculate price range
            $priceQuery = ProductModel::where('product_status', 1)
                ->where('deleted', 0)
                ->where(function ($query) use ($cityId) {
                    $query->where('delivery_type', 'all')
                        ->orWhere(function ($q) use ($cityId) {
                            $q->where('delivery_type', 'selected')
                                ->whereHas('cities', function ($cityQuery) use ($cityId) {
                                    $cityQuery->where('city_id', $cityId);
                                });
                        });
                })
                ->whereHas('product_category.category', function ($q) {
                    $q->where('active', 1)->where('deleted', 0);
                });

            // if ($catId) {
            //     $priceStats = ProductModel::where('product_status', 1)
            //         ->where('deleted', 0)
            //         ->where(function ($query) use ($cityId) {
            //             $query->where('delivery_type', 'all')
            //                 ->orWhere(function ($q) use ($cityId) {
            //                     $q->where('delivery_type', 'selected')
            //                         ->whereHas('cities', function ($cityQuery) use ($cityId) {
            //                             $cityQuery->where('city_id', $cityId);
            //                         });
            //                 });
            //         })
            //         ->whereHas('product_category.category', function ($q) {
            //             $q->where('active', 1)->where('deleted', 0);
            //         })
            //         ->whereHas('product_category', function ($q) use ($catId) {
            //             $q->where('category_id', $catId);
            //         })
            //         ->selectRaw('
            //         MIN(CAST(sale_price AS DECIMAL(10,2))) as min_price,
            //         MAX(CAST(sale_price AS DECIMAL(10,2))) as max_price
            //     ')
            //         ->first();

            //     if ($priceStats) {
            //         $minPrice = $priceStats->min_price == $priceStats->max_price ? 0 : $priceStats->min_price;
            //         $maxPrice = $priceStats->max_price;
            //     }
            // }


            if ($catId) {
                $priceQuery->whereHas('product_category', function ($q) use ($catId) {
                    $q->where('category_id', $catId);
                });
            }

            $priceStats = $priceQuery->selectRaw('
                MIN(CAST(sale_price AS DECIMAL(10,2))) as min_price,
                MAX(CAST(sale_price AS DECIMAL(10,2))) as max_price
            ')->first();

            if ($priceStats && $priceStats->min_price !== null && $priceStats->max_price !== null) {
                $minPrice = $priceStats->min_price == $priceStats->max_price ? 0 : $priceStats->min_price;
                $maxPrice = $priceStats->max_price;
            }

            return view('front_end.city_page', compact(
                'cityPage',
                'page_heading',
                'categories',
                'catId',
                'category',
                'minPrice',
                'maxPrice',
                'cityId'
            ));
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'City page not found.');
        }
    }

    public function listCityPages()
    {
        try {
            $pages = CityPages::select('title', 'slug')->get();

            $result = $pages->map(function ($page) {
                return [
                    'title' => $page->title,
                    'url' => url('city_pages/' . $page->slug),
                ];
            });

            return response()->json([
                'status' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch city pages.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
