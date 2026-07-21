<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Member;

class MemberController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a paginated list of club members.
     */
    public function index()
    {
        $members = Member::latest()
            ->paginate(10);

        return view('admin.members.all', [
            'members' => $members,
        ]);
    }

    /**
     * Delete a club member.
     */
    public function delete($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect('/admin/members')
            ->with('status', 'Club member deleted successfully.');
    }
}