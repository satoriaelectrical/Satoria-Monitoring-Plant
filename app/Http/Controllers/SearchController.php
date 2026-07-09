<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Route;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');
        
        if (empty($query)) {
            return response()->json(['error' => 'Search query cannot be empty.'], 400);
        }

        // Search users
        $users = User::where('name', 'LIKE', "%{$query}%")
                     ->orWhere('email', 'LIKE', "%{$query}%")
                     ->get();

        // Search routes
        $routes = collect(Route::getRoutes())->filter(function ($route) use ($query) {
            return str_contains($route->uri(), $query);
        })->pluck('uri')->unique()->toArray();

        return response()->json(['users' => $users, 'routes' => $routes]);
    }
}
