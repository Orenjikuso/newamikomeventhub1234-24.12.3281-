<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('category')->where('stock', '>', 0);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $events = $query->orderBy('event_date')->paginate(9);
        $categories = Category::all();

        return view('home', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        $event->load('category');

        return view('event.show', compact('event'));
    }
}
