<?php
namespace App\Providers;
use App\Address;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        View::composer(['front.partials.ecomheader','front.partials.ecomfooter'], function ($view){
            $view->with( [
                'category'=>Category::with('subCategory')->where('active',1)->get(),
                'pages'=>Page::where('status',1)->get(),
                'address'=>Address::first(),
//                'service'=>DB::table("services")->where('publication_status',1)->pluck("service_name","slug"),
//                'about'=>About::select('short_desc')->where('id',1)->first(),
//                'blog'=>Blog::select('image','fb_name','twt_name','youtube_name')->where('id',1)->first()
            ]) ;
        });


        Schema::defaultStringLength('191');
    }
}
