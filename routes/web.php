<?php

if(version_compare(PHP_VERSION, '7.2.0', '>=')) {
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
}

Route::get('/phpinfo', function() {
    phpinfo();
});


Route::get('/', 'Front\FrontController@index')->name('index');
Route::get('/about', 'Front\FrontController@about')->name('about');
Route::get('/faq', 'Front\FrontController@faq')->name('faq');
Route::get('/page-details/{id}/{slug}', 'Front\FrontController@pageDetails')->name('page.details');

Route::group(['middleware' => 'guest'], function (){
    Route::get('/member-form', 'Front\FrontController@register');
});



Route::group(['namespace' => 'Front' ], function () {
    Route::resource('member-register', 'UserController');
});


Route::get('user-profile','UserDetailsController@user_profile')->name('user_profile');
Route::get('edit-profile/{row}','UserDetailsController@user_profile_edit')->name('user_profile.edit');
Auth::routes();
Route::get('/home', 'HomeController@index')->name('home');
Route::get('/password', 'PasswordController@index')->name('password.show');
Route::post('/password', 'PasswordController@create')->name('password.create');

Route::group(['prefix' => 'admin'], function () {

    Route::get('/home', 'AdminController@index')->name('admin.home');
    Route::get('/login', 'Admin\LoginController@showLoginForm')->name('admin.login');
    Route::post('/login', 'Admin\LoginController@login');
    Route::post('/logout', 'Admin\LoginController@logout')->name('admin.logout');
    Route::get('/register', 'Admin\RegisterController@showRegistrationForm')->name('admin.register');
    Route::post('/register', 'Admin\RegisterController@register');
    Route::get('/password/reset', 'Admin\ForgotPasswordController@showLinkRequestForm')->name('admin.password.request');
    Route::post('/password/email', 'Admin\ForgotPasswordController@sendResetLinkEmail')->name('admin.password.email');
    Route::get('/password/reset/{token}', 'Admin\ResetPasswordController@showResetForm')->name('admin.password.reset');
    Route::post('/password/reset', 'Admin\ResetPasswordController@reset')->name('admin.password.update');

    Route::get('get_toaster_notification', [
        'uses' => 'AdminController@get_toaster_notification',
        'as' => 'get_toaster_notification',
    ]);
});

Route::group(['middleware' => 'auth:admin','prefix'=>'super-admin', 'namespace'=>'SuperAdmin'], function (){

    Route::resource('roles','RoleController');
    Route::resource('admins','AdminController');
    Route::resource('pages','PageController');
    Route::resource('product-request','ProductRequestController');
    Route::get('/order-approved-record','UserRecordController@orderProcessingRecord')->name('order.approved.record');
    Route::get('/order-sell-record','UserRecordController@orderSellRecord')->name('order.sell.record');

    Route::get('/check','CheckController@index')->name('check');
    Route::get('/product/check','CheckController@productRequestList')->name('product.check');
    Route::get('/service/check','CheckController@serviceRequestList')->name('service.check');
    Route::get('/courier/check','CheckController@courierRequestList')->name('courier.check');
    Route::get('/nego/check','CheckController@negoRequestList')->name('nego.check');
    Route::get('/nego/check','SuperAdmin/UserRecordController@negoRequestList')->name('nego.check');

    Route::resource('servicecategory','ServiceCategoryController');
    Route::resource('servicerequest','ServiceRequestController');
    Route::get('courier-list','CourierRequestController@courierList')->name('courier-list');
    Route::get('/courier-show/{id}','CourierRequestController@show')->name('courierbd.show');
    Route::get('/negotiation-list','NegotiationRequestController@negotiationList')->name('negotiation-list');
    Route::get('/nego/{id}','NegotiationRequestController@show')->name('nego.show');
    Route::resource('service','ServiceController');
    Route::resource('category','CategoryController');
    Route::resource('brand','BrandController');
    Route::resource('product','ProductController');
    Route::resource('orders','OrderController');
    Route::get('/subcategory','ProductController@subCategory');

    Route::get('/image/edit/{id}','ProductController@imageEdit')->name('image.edit');
    Route::post('/images/product/update/{id}','ProductController@updateImage')->name('product.image');

    Route::resource('sub-category','SubCategoryController');

    Route::get('order/approved/{id}','OrderController@orderApproved')->name('order.approved');
    Route::get('order/rejected/{id}','OrderController@orderRejected')->name('order.rejected');
    Route::get('order/completed/{id}','OrderController@sellDone')->name('sell.done');
    Route::get('order/cancel/{id}','OrderController@sellCancel')->name('sell.cancel');
    Route::get('order/dispatch/{id}','OrderController@dispatchOrder')->name('dispatch.order');
    Route::get('order/quality_check/{id}','OrderController@qualityCheck')->name('quality.check');

    Route::get('product/approved/{id}','ProductRequestController@productApproved')->name('product.approved');
    Route::get('product/rejected/{id}','ProductRequestController@productRejected')->name('product.rejected');
    Route::get('product/completed/{id}','ProductRequestController@sellDone')->name('product.sell.done');
    Route::get('product/cancel/{id}','ProductRequestController@sellCancel')->name('product.sell.cancel');

    Route::get('nego/approved/{id}','NegotiationRequestController@negoApproved')->name('nego.approved');
    Route::get('nego/rejected/{id}','NegotiationRequestController@negoRejected')->name('nego.rejected');
    Route::get('nego/completed/{id}','NegotiationRequestController@sellDone')->name('nego.sell.done');
    Route::get('nego/cancel/{id}','NegotiationRequestController@sellCancel')->name('nego.sell.cancel');

    Route::get('courier/approved/{id}','CourierRequestController@courierApproved')->name('courier.approved');
    Route::get('courier/rejected/{id}','CourierRequestController@courierRejected')->name('courier.rejected');
    Route::get('courier/completed/{id}','CourierRequestController@sellDone')->name('courier.sell.done');
    Route::get('courier/cancel/{id}','CourierRequestController@sellCancel')->name('courier.sell.cancel');

    Route::get('service/approved/{id}','ServiceRequestController@serviceApproved')->name('service.approved');
    Route::get('service/rejected/{id}','ServiceRequestController@serviceRejected')->name('service.rejected');
    Route::get('service/completed/{id}','ServiceRequestController@sellDone')->name('service.sell.done');
    Route::get('service/cancel/{id}','ServiceRequestController@sellCancel')->name('service.sell.cancel');


    Route::get('admin-profile','AdminProfileController@admin_profile')->name('admin-profile');

    Route::post('admin-profile','AdminProfileController@admin_profile_update')->name('admin-profile.update');
    Route::post('admin-password','AdminProfileController@admin_profile_password')->name('admin-password.update');


    Route::get('service/in-active/{in_active}','ServiceController@in_active')->name('service.in_active');
    Route::get('service/active/{active}','ServiceController@active')->name('service.active');

    Route::resource('testimonial','TestimonialController');
    Route::get('testimonial/in-active/{in_active}','TestimonialController@in_active')->name('testimonial.in_active');
    Route::get('testimonial/active/{active}','TestimonialController@active')->name('testimonial.active');

    Route::resource('partner','PartnerController');
    Route::get('partner/in-active/{in_active}','PartnerController@in_active')->name('partner.in_active');
    Route::get('partner/active/{active}','PartnerController@active')->name('partner.active');

    Route::resource('team','TeamController');
    Route::get('team/in-active/{in_active}','TeamController@in_active')->name('team.in_active');
    Route::get('team/active/{active}','TeamController@active')->name('team.active');

    Route::resource('about-us','AboutUsController');
    Route::resource('address','AddressController');

    Route::resource('blog','BlogController');
    Route::get('blog/in-active/{in_active}','BlogController@in_active')->name('blog.in_active');
    Route::get('blog/active/{active}','BlogController@active')->name('blog.active');
    Route::get('blog/active/{active}','BlogController@active')->name('blog.active');

});

Route::resource('contact-form','ContactFormController');

Route::group(['middleware' => 'auth'], function (){

    Route::get('/invoice', 'UserDashBoard\UserProfileController@invoice')->name('invoice');
    Route::get('/user-profile', 'UserDashBoard\UserProfileController@index')->name('user-profile');
    Route::post('/customer-review', 'Front\ReviewController@store')->name('customer-review');
    Route::get('/reward-counts', 'UserDashBoard\UserProfileController@rewardCount')->name('reward-counts');
    Route::post('/user-update', 'UserDashBoard\UserProfileController@userUpdate')->name('user-update');
    Route::get('/account-orders', 'UserDashBoard\UserProfileController@accountOrders')->name('account-orders');
    Route::get('/order-tracking/{id}', 'UserDashBoard\UserProfileController@orderTracking')->name('order-tracking');
    Route::get('/products-details/{id}/{slug}', 'Front\FrontController@productDetails')->name('details');
    Route::get('/products', 'Front\FrontController@product')->name('products');
    Route::get('/products/subcategory/{id}/{slug}', 'Front\FrontController@subCategoriesProduct')->name('subcat.show');
    Route::get('/products/brand/{id}/{slug}', 'Front\FrontController@subCategoriesProduct')->name('brand.show');
    Route::get('/products/category/{id}/{slug}', 'Front\FrontController@productByCat')->name('products.cat');
    Route::get('/search', 'Front\FrontController@productSearch')->name('searchItem');
    Route::get('/search-service', 'Front\FrontController@searchService')->name('searchService');
    Route::resource('unknown-product','Front\UnknownProductController');
    Route::resource('negotiation','Front\NegotiationController');
    Route::resource('courier','Front\CourierController');
    Route::resource('checkout','Front\CheckoutController');
    Route::get('/services', 'Front\FrontController@service')->name('service');
    Route::get('/service/details/{id}/{slug}', 'Front\FrontController@details')->name('service.details');
    Route::get('/service/category/{id}/{slug}', 'Front\FrontController@serviceCategory')->name('service.category');
    Route::get('/service-schedule', 'Front\FrontController@schedule')->name('service.schedule');
    Route::post('/service-schedule', 'Front\FrontController@storeSchedule')->name('store.schedule');

    Route::get('add-to-cart/{id}', 'Front\CartController@addToCart');
    Route::get('cart', 'Front\CartController@cart');

    Route::patch('update-cart', 'Front\CartController@update');

    Route::get('remove-from-cart/{id}', 'Front\CartController@remove')->name('remove');

});

Route::get('/install', function () {

    Artisan::call('migrate:fresh');
    Artisan::call('db:seed');

    session()->flash('status','Fresh Install Successfully Done');
    return redirect('/');
});

Route::get('/clear', function() {
    $exitCode = \Illuminate\Support\Facades\Artisan::call('config:clear');
    $exitCode = \Illuminate\Support\Facades\Artisan::call('cache:clear');
    $exitCode = \Illuminate\Support\Facades\Artisan::call('config:cache');
    return 'DONE'; //Return anything
});




