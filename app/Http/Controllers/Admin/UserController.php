<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        $users = User::orderBy($sortBy, $sortOrder)->paginate(10);

        return view('admin.users.index', compact('users', 'sortBy', 'sortOrder'));
    }
}
