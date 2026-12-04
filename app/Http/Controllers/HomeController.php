<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', ['decks' => Deck::take(6)->get()]);
    }
}
