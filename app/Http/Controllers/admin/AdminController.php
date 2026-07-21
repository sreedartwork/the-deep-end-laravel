<?php

namespace App\Http\Controllers\admin;

use App\FoodCategory;
use App\FoodItem;
use App\Member;
use App\Reservation;
use App\User;
use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    /**
     * Protect every admin dashboard route with authentication.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the restaurant administration dashboard.
     */
    public function dashboard()
    {
        // Summary counts give administrators a quick overview
        // using real application data instead of template values.
        $foodCategoryCount = FoodCategory::count();
        $foodItemCount = FoodItem::count();
        $featuredItemCount = FoodItem::where('is_featured', true)->count();
        $reservationCount = Reservation::count();
        $memberCount = Member::count();
        $userCount = User::count();

        // Recent activity keeps the dashboard useful without
        // loading every record from the database.
        $recentReservations = Reservation::latest()
            ->take(5)
            ->get();

        $recentMembers = Member::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'foodCategoryCount' => $foodCategoryCount,
            'foodItemCount' => $foodItemCount,
            'featuredItemCount' => $featuredItemCount,
            'reservationCount' => $reservationCount,
            'memberCount' => $memberCount,
            'userCount' => $userCount,
            'recentReservations' => $recentReservations,
            'recentMembers' => $recentMembers,
        ]);
    }
}