<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberListController extends Controller
{
    public function index()
    {
        $members = Member::withCount('sessions')->get();
        return view('member.list', compact('members'));
    }
}
