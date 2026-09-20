<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group.
|
*/


// -----------------------------------------------------
// Public Website Routes
// -----------------------------------------------------

Route::get('/', 'StaticPagesController@home');

Route::get('/menu', 'StaticPagesController@menu');
Route::get('/menu/{slug}', 'StaticPagesController@singleMenu');

Route::get('/about', 'StaticPagesController@about');

Route::get('/contact', 'StaticPagesController@contact');


// -----------------------------------------------------
// Public Reservation Routes
// -----------------------------------------------------

Route::get(
    '/reservations',
    'StaticPagesController@reservations'
);

Route::post(
    '/reservations',
    'StaticPagesController@saveReservation'
);

Route::get(
    '/reservations/thank-you',
    'StaticPagesController@reservationThankYou'
);


// -----------------------------------------------------
// Public Offers Routes
// -----------------------------------------------------

Route::get(
    '/offers',
    'StaticPagesController@offers'
);

Route::post(
    '/offers',
    'StaticPagesController@registerMember'
);

Route::get(
    '/offers/thank-you',
    'StaticPagesController@thankYou'
);


// -----------------------------------------------------
// Laravel Authentication Routes
// -----------------------------------------------------

Auth::routes();

Route::get(
    '/home',
    'HomeController@index'
)->name('home');


// -----------------------------------------------------
// Admin Guest Routes
// -----------------------------------------------------

Route::get('/admin/login', function () {
    return view('admin.login');
})->middleware('guest');

Route::get('/admin/register', function () {
    return view('admin.register');
})->middleware('guest');


// -----------------------------------------------------
// Authenticated Admin Routes
// -----------------------------------------------------

Route::prefix('admin')
    ->middleware('auth')
    ->group(function () {

        // -------------------------------------------------
        // Dashboard
        // Owner, Manager, Staff, and Demo
        // -------------------------------------------------

        Route::get(
            '/',
            'admin\AdminController@dashboard'
        )->middleware('role:Owner,Manager,Staff,Demo');


        // -------------------------------------------------
        // Reservations
        // Demo may view, but cannot delete
        // -------------------------------------------------

        Route::get(
            '/reservations',
            'admin\ReservationController@index'
        )->middleware('role:Owner,Manager,Staff,Demo');

        Route::delete(
            '/reservations/{id}/delete',
            'admin\ReservationController@delete'
        )->middleware('role:Owner,Manager,Staff');

        // -------------------------------------------------
        // Members
        // Demo may view, but cannot delete
        // -------------------------------------------------

        Route::get(
            '/members',
            'admin\MemberController@index'
        )->middleware('role:Owner,Manager,Staff,Demo');

        Route::delete(
            '/members/{id}/delete',
            'admin\MemberController@delete'
        )->middleware('role:Owner,Manager,Staff');
        
                // -------------------------------------------------
        // Food Management
        // Demo may view lists only
        // -------------------------------------------------

        // Food Categories - View
        Route::get(
            '/food-categories',
            'admin\FoodCategoriesController@index'
        )->middleware('role:Owner,Manager,Demo');

        // Food Categories - Management
        Route::middleware('role:Owner,Manager')
            ->group(function () {

                Route::get(
                    '/food-categories/create',
                    'admin\FoodCategoriesController@create'
                );

                Route::post(
                    '/food-categories',
                    'admin\FoodCategoriesController@store'
                );

                Route::get(
                    '/food-categories/{id}/edit',
                    'admin\FoodCategoriesController@edit'
                );

                Route::put(
                    '/food-categories/{id}',
                    'admin\FoodCategoriesController@update'
                );

                Route::delete(
                    '/food-categories/{id}/delete',
                    'admin\FoodCategoriesController@delete'
                );
            });


        // Food Items - View
        Route::get(
            '/food-items',
            'admin\FoodItemsController@index'
        )->middleware('role:Owner,Manager,Demo');

        // Food Items - Management
        Route::middleware('role:Owner,Manager')
            ->group(function () {

                Route::get(
                    '/food-items/create',
                    'admin\FoodItemsController@create'
                );

                Route::post(
                    '/food-items',
                    'admin\FoodItemsController@store'
                );

                Route::get(
                    '/food-items/{id}/edit',
                    'admin\FoodItemsController@edit'
                );

                Route::put(
                    '/food-items/{id}',
                    'admin\FoodItemsController@update'
                );

                Route::delete(
                    '/food-items/{id}/delete',
                    'admin\FoodItemsController@delete'
                );
            });


        // -------------------------------------------------
        // User Management
        // Owner only
        // -------------------------------------------------

        Route::middleware('role:Owner')
            ->group(function () {

                Route::get(
                    '/users',
                    'admin\UsersController@index'
                );

                Route::get(
                    '/users/create',
                    'admin\UsersController@create'
                );

                Route::post(
                    '/users',
                    'admin\UsersController@store'
                );

                Route::get(
                    '/users/{id}/edit',
                    'admin\UsersController@edit'
                );

                Route::put(
                    '/users/{id}',
                    'admin\UsersController@update'
                );

                Route::delete(
                    '/users/{id}/delete',
                    'admin\UsersController@delete'
                );
            });


        // -------------------------------------------------
        // Settings
        // Owner only
        // -------------------------------------------------

        Route::middleware('role:Owner')
            ->group(function () {

                Route::get(
                    '/settings/general',
                    'admin\SettingController@general'
                );

                Route::put(
                    '/settings/general',
                    'admin\SettingController@saveGeneral'
                );

                Route::get(
                    '/settings/seo',
                    'admin\SettingController@seo'
                );

                Route::put(
                    '/settings/seo',
                    'admin\SettingController@saveSeo'
                );

                Route::get(
                    '/settings/social',
                    'admin\SettingController@social'
                );

                Route::put(
                    '/settings/social',
                    'admin\SettingController@saveSocial'
                );
            });
    });