<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Member;
use App\Reservation;
use App\FoodCategory;
use App\FoodItem;

class StaticPagesController extends Controller
{
    /**
     * Display the homepage with food categories and featured items.
     */
   /**
 * Display the homepage with menu categories and featured dishes.
 */
    public function home()
    {
        // Load category data for the Explore Our Menu section.
        $categories = FoodCategory::with('foodItems')->get();

        // Load menu items marked as featured for Chef Selections.
        $featuredItems = FoodItem::where('is_featured', true)
            ->take(3)
            ->get();

        return view('home', [
            'categories' => $categories,
            'featuredItems' => $featuredItems,
        ]);
    }
    /**
     * Display the public About page.
     */
    public function about()
    {
        return view('pages/about');
    }

    /**
     * Display the public reservation request form.
     */
    public function reservations()
    {
        return view('pages/reservations');
    }

    /**
     * Validate and save a public reservation request.
     *
     * After a successful submission, the guest is redirected
     * to the reservation confirmation page.
     */
    public function saveReservation(Request $request)
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:100'],
            'lname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],

            // Must match the guest options provided by the form.
            'guests_total' => ['required', 'integer', 'between:1,8'],

            // Current form stores the selected hour as 6 through 10.
            'time' => ['required', 'integer', 'in:6,7,8,9,10'],
        ]);

        $reservation = new Reservation();
        $reservation->fname = $validated['fname'];
        $reservation->lname = $validated['lname'];
        $reservation->email = $validated['email'];
        $reservation->phone_number = $validated['phone_number'];
        $reservation->guests_total = $validated['guests_total'];
        $reservation->time = $validated['time'];
        $reservation->save();

        return redirect('/reservations/thank-you');
    }

    /**
     * Display the reservation confirmation page.
     */
    public function reservationThankYou()
    {
        return view('pages/reservation-thank-you');
    }

    /**
     * Display the public Contact page.
     */
    public function contact()
    {
        return view('pages/contact');
    }

    /**
     * Display the public Offers page.
     */
    public function offers()
    {
        return view('pages/offers');
    }

    /**
     * Validate and register a new offers/member signup.
     */
    public function registerMember(Request $request)
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:100'],
            'lname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
        ]);

        $member = new Member();
        $member->fname = $validated['fname'];
        $member->lname = $validated['lname'];
        $member->email = $validated['email'];
        $member->phone_number = $validated['phone_number'];
        $member->save();

        return redirect('/offers/thank-you');
    }

    /**
     * Display the offers signup confirmation page.
     */
    public function thankYou()
    {
        return view('pages/thank-you');
    }

    /**
     * Display the full dynamic menu.
     */
    public function menu()
    {
        $categories = FoodCategory::with('foodItems')->get();

        return view('menu.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Display one menu category by title.
     */
    public function singleMenu($slug)
    {
        $foodCategory = FoodCategory::where('title', $slug)->firstOrFail();

        $foodItems = FoodItem::where(
            'category_id',
            $foodCategory->id
        )->get();

        return view('menu/single-menu', [
            'foodItem' => ucfirst($slug),
            'foodItems' => $foodItems,
        ]);
    }
}