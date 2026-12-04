<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Deck;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CardController extends Controller
{
    // la carte n'existe pas encore : on vérifie le droit sur le paquet
    public function create(Deck $deck): View
    {
        Gate::authorize('update-deck', $deck);

        return view('cards.create', ['deck' => $deck]);
    }

    public function store(Request $request, Deck $deck): RedirectResponse
    {
        Gate::authorize('update-deck', $deck);

        $validated = $request->validate([
            'question' => 'required|max:1000',
            'answer' => 'required|max:1000',
        ]);

        Card::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'deck_id' => $deck->id,
        ]);

        return redirect('/decks/'.$deck->id);
    }

    public function edit(Card $card): View
    {
        Gate::authorize('manage-card', $card);

        return view('cards.edit', ['card' => $card]);
    }

    public function update(Request $request, Card $card): RedirectResponse
    {
        Gate::authorize('manage-card', $card);

        $validated = $request->validate([
            'question' => 'required|max:1000',
            'answer' => 'required|max:1000',
        ]);

        $card->question = $validated['question'];
        $card->answer = $validated['answer'];
        $card->save();

        return redirect('/decks/'.$card->deck_id);
    }

    public function destroy(Card $card): RedirectResponse
    {
        Gate::authorize('manage-card', $card);

        $card->delete();

        return redirect('/decks/'.$card->deck_id);
    }
}
