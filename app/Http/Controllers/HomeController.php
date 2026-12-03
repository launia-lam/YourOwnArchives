<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $creators = User::whereHas('entries', fn ($q) => $q->published())
            ->withCount(['entries' => fn ($q) => $q->published()])
            ->latest()
            ->take(8)
            ->get();

        $latest = Entry::published()->with('user')->latest()->take(6)->get();

        return view('home', compact('creators', 'latest'));
    }
}
