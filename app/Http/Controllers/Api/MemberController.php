<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'ilike', '%'.$request->query('search').'%'))
            ->orderBy('name')
            ->paginate(15);

        return MemberResource::collection($members);
    }

    public function show(Member $member)
    {
        return new MemberResource($member->load('bookings'));
    }
}
