<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DashboardCon extends Controller
{
    // Dashboard
    public function index(Request $request)
    {
        /** @var User $leader */
        $leader = Auth::guard('web')->user();

        $members = $leader->members()->get();

        return view('dashboard', compact('members'));
    }

    public function memberdashboard(Request $request)
    {
        $member = Auth::guard('member')->user();

        return view('m-dashboard', [
            'member' => $member,
            'leader' => $member->leader,
        ]);
    }

    // Add member
    public function addMember(Request $request)
    {
        $leader = Auth::guard('web')->user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:members',
            'password' => 'required|min:6',
        ]);

        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'parent_id' =>Auth::id(),
        ]);

        return back()->with('success', 'Member added successfully');
    }

     public function deleteMember($id)
    {
        $leader = Auth::guard('web')->user();

        $member = Member::where('id', $id)
            ->where('parent_id', $leader->id)
            ->firstOrFail();

        $member->delete();

        return back()->with('success', 'Member deleted');
    }
}

