<?php

Route::get('/', function(){return redirect('/dashboard');});

Auth::routes();

Route::get('/register', function(){return redirect('/login');});
Route::get('/dashboard', 'HomeController@index')->name('home');

//Products routes
Route::get('/products/list', 'ProductsController@index');
Route::get('/products/list/{source}', 'ProductsController@index');
Route::get('/products/new', 'ProductsController@create');
Route::get('/products/edit/{id}', 'ProductsController@edit');
Route::post('/products/add', 'ProductsController@store');
Route::post('/products/mass', 'ProductsController@mass');
Route::post('/products/update/{id}', 'ProductsController@update');
Route::get('/products/delete/{id}', 'ProductsController@destroy');
Route::get('/products/reviews', 'ReviewsController@index')->name('products.reviews.index');
Route::get('/products/reviews/new', 'ReviewsController@create')->name('products.reviews.create');
Route::post('/products/reviews/add', 'ReviewsController@store')->name('products.reviews.store');
Route::get('/products/reviews/edit/{id}', 'ReviewsController@edit')->name('products.reviews.edit');
Route::post('/products/reviews/update/{id}', 'ReviewsController@update')->name('products.reviews.update');
Route::post('/products/reviews/approve/{id}', 'ReviewsController@approve')->name('products.reviews.approve');
Route::post('/products/reviews/delete/{id}', 'ReviewsController@destroy')->name('products.reviews.destroy');
Route::post('/products/reviews/mass', 'ReviewsController@mass')->name('products.reviews.mass');
Route::post('/products/landing/new/block/{id}', 'ProductsController@newLandingBlock');
Route::get('/products/search/{q}', 'ProductsController@search');
Route::get('/products/brand/{q}', 'ProductsController@byBrand');
Route::post('/live-search/{request}', 'ProductsController@liveSearch');

// Galleries routes
Route::get('/galleries', 'GalleriesController@index');
Route::get('/galleries/edit/{id}', 'GalleriesController@edit');
Route::post('/galleries/add', 'GalleriesController@store');
Route::post('/galleries/update/{id}', 'GalleriesController@update');
Route::get('/galleries/delete/{id}', 'GalleriesController@destroy');

// Pages routes
Route::get('/pages', 'PagesController@index');
Route::get('/pages/edit/{id}', 'PagesController@edit');
Route::get('/pages/delete/{id}', 'PagesController@destroy');
Route::post('/pages/update/{id}', 'PagesController@update');
Route::post('/pages/add', 'PagesController@store');

// Users routes
Route::get('/users', 'UsersController@index');
Route::get('/users/delete/{id}', 'UsersController@destroy');
Route::post('/users/add', 'UsersController@store');
Route::get('/users/edit/{id}', 'UsersController@edit');
Route::get('/profile', 'UsersController@profile');
Route::get('/settings', 'UsersController@settings');
Route::post('/users/update/{id}', 'UsersController@update');
Route::get('/settings/currencies', 'CurrenciesController@index');
Route::post('/settings/currencies/add', 'CurrenciesController@store');
Route::post('/settings/currencies/update/{id}', 'CurrenciesController@update');
Route::post('/settings/currencies/default/{id}', 'CurrenciesController@setDefault');
Route::post('/settings/currencies/delete/{id}', 'CurrenciesController@destroy');

// Clients routes
Route::get('/clients', 'ClientsController@index');
Route::get('/clients/delete/{id}', 'ClientsController@destroy');
Route::post('/clients/add', 'ClientsController@store');
Route::get('/clients/edit/{id}', 'ClientsController@edit');
Route::post('/clients/update/{id}', 'ClientsController@update');

// News routes
Route::get('/news', 'NewsController@index');
Route::get('/news/add', 'NewsController@show');
Route::get('/news/{source}', 'NewsController@index');
Route::post('/news/store', 'NewsController@store');
Route::get('/news/delete/{id}', 'NewsController@destroy');
Route::get('/news/edit/{id}', 'NewsController@edit');
Route::post('/news/mass', 'NewsController@mass');
Route::post('/news/update/{id}', 'NewsController@update');
Route::get('/news/store/cat/{request}', 'NewsController@storeNewsCategory');

// Designers routes
Route::get('/designers', 'DesignersController@index');
Route::get('/designers/{source}', 'DesignersController@index');
Route::get('/designers/edit/{id}', 'DesignersController@edit');
Route::get('/designers/delete/{id}', 'DesignersController@destroy');
Route::post('/designers/add', 'DesignersController@store');
Route::post('/designers/update/{id}', 'DesignersController@update');

// Brands routes
Route::get('/brands', 'BrandsController@index');
Route::get('/brands/{source}', 'BrandsController@index');
Route::get('/brands/delete/{id}', 'BrandsController@destroy');
Route::get('/brands/edit/{id}', 'BrandsController@edit');
Route::post('/brands/add', 'BrandsController@store');
Route::post('/brands/update/{id}', 'BrandsController@update');

// Categories routes
Route::get('/categories', 'CategoriesController@index');
Route::get('/categories/{source}', 'CategoriesController@index');
Route::get('/categories/add-parent/{parent}', 'CategoriesController@parent');
Route::get('/categories/delete/{id}', 'CategoriesController@destroy');
Route::get('/categories/edit/{id}', 'CategoriesController@edit');
Route::post('/categories/add', 'CategoriesController@store');
Route::post('/categories/update/{id}', 'CategoriesController@update');

// Lines routes
Route::get('/lines', 'LinesController@index');
Route::get('/lines/{source}', 'LinesController@index');
Route::get('/lines/delete/{id}', 'LinesController@destroy');
Route::get('/lines/edit/{id}', 'LinesController@edit');
Route::post('/lines/add', 'LinesController@store');
Route::post('/lines/update/{id}', 'LinesController@update');

// Ads
Route::get('/ads/list', 'AdsController@index');
Route::get('/ads/list/{source}', 'AdsController@index');
Route::get('/ads/edit/{id}', 'AdsController@edit');
Route::post('/ads/add', 'AdsController@store');
Route::post('/ads/delete', 'AdsController@delete');
Route::post('/ads/update/{id}', 'AdsController@update');
Route::get('/ads/new-ad-set', 'AdsController@newAdset');
Route::post('/ad-banner/delete', 'AdsController@deleteBanner');

// Promo
Route::get('/promo/list', 'PromoController@index');
Route::get('/promo/list/{source}', 'PromoController@index');
Route::post('/promo/delete', 'PromoController@delete');
Route::get('/promo/edit/{id}', 'PromoController@edit');
Route::post('/promo/update/{id}', 'PromoController@update');
Route::post('/promo/add', 'PromoController@store');

// Media routes
Route::get('/mediafiles', 'MediaController@index');
Route::post('/media-upload', 'MediaController@mediaUpload');
Route::post('/media-upload-crop', 'MediaController@mediaUploadCrop');
Route::post('/media-delete', 'MediaController@deleteFromGallery');
Route::post('/upload/multiple', 'MediaController@multiple');
Route::get('/render-media-gallery', 'MediaController@renderMediaGallery');
Route::get('/render-media-gallery/{target}', 'MediaController@renderMediaGallery');
Route::get('/render-media-static/{target}', 'MediaController@renderMediaStatic');

// Orders
Route::get('/orders/list', 'OrdersController@index');
Route::get('/orders/delete/{id}', 'OrdersController@destroy');
Route::get('/orders/edit/{id}', 'OrdersController@edit');
Route::post('/orders/update/{id}', 'OrdersController@update');
Route::post('/ajaxed-order-update/{id}/{field}/{value}', 'OrdersController@ajaxedUpdate');
Route::post('/get-city-warehouses/{city}', 'OrdersController@getCityWarehouses');
Route::post('/get-city-warehouse/{city}', 'OrdersController@getCityWarehouse');
Route::get('/payment-status-renew/{id}', 'OrdersController@paymentStatusRenew');

// Global regirects
Route::get('/orders', function(){return redirect('/orders/list');});
Route::get('/products', function(){return redirect('/products/list');});
