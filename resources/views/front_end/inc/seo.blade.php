@php
if(!isset($seo)){
$info=request()->path(); 
$seo=App\Models\SeoMetaTag::where('page_url',$info)->first();
}
$description=$seo?->meta_description;
$keyword=$seo?->meta_keywords??$seo?->meta_keyword;
$title=$seo?->meta_title;
@endphp
<title>{{$title}}</title>
<meta name="description" content="{{$description}}">
<meta name="keywords" content="{{$keyword}}">
    <!-- title -->
