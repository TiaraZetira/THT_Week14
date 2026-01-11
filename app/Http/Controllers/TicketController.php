<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'location' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('image')->store('tickets', 'public');

        Ticket::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'location' => $request->location,
            'description' => $request->description,
            'image_path' => $path,
            'status' => 'Pending',
        ]);

        return redirect()->route('tickets.index')->with('success', 'Laporan berhasil dikirim!');
    }
} 