<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::search($request->query('q'))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', [
            'members' => $members,
            'total' => Member::count(),
        ]);
    }

    public function create()
    {
        return view('members.create', [
            'member' => new Member(['joined_at' => now()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150', 'unique:members,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'joined_at' => ['required', 'date'],
        ]);

        $member = Member::create($data);

        return redirect()->route('members.index')
            ->with('success', "Member \"{$member->name}\" created");
    }
}
