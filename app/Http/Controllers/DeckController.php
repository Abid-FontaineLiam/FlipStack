<?php

namespace App\Http\Controllers;

use App\Models\Deck;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DeckController extends Controller
{
    public function index(): View
    {
        return view('decks.index', ['decks' => Deck::all()]);
    }

    public function create(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        return view('decks.create', ['tags' => Tag::all()]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'title' => 'required|max:100',
            'description' => 'nullable|max:500',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $deck = Deck::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'user_id' => Auth::id(),
        ]);

        $deck->tags()->sync($validated['tags'] ?? []);

        return redirect('/decks/'.$deck->id);
    }

    public function show(Deck $deck): View
    {
        // note de l'utilisateur connecté pour chaque carte (vide pour un visiteur)
        $ratings = [];
        if (Auth::check()) {
            foreach ($deck->reviewsOf(Auth::id()) as $cardId => $review) {
                $ratings[$cardId] = $review->rating;
            }
        }

        return view('decks.show', ['deck' => $deck, 'ratings' => $ratings]);
    }

    public function edit(Deck $deck): View
    {
        Gate::authorize('update-deck', $deck);

        return view('decks.edit', ['deck' => $deck, 'tags' => Tag::all()]);
    }

    public function update(Request $request, Deck $deck): RedirectResponse
    {
        Gate::authorize('update-deck', $deck);

        $validated = $request->validate([
            'title' => 'required|max:100',
            'description' => 'nullable|max:500',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $deck->title = $validated['title'];
        $deck->description = $validated['description'] ?? null;
        $deck->save();

        $deck->tags()->sync($validated['tags'] ?? []);

        return redirect('/decks/'.$deck->id);
    }

    public function destroy(Deck $deck): RedirectResponse
    {
        Gate::authorize('delete-deck', $deck);

        // les cartes et les liens deck_tag sont supprimés en cascade par la base
        $deck->delete();

        return redirect('/dashboard');
    }
}
