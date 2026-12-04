<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Deck;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    // nombre de cartes avant qu'une carte notée revienne (cf. doc/10-sujet.md §4)
    private const GAPS = ['difficile' => 2, 'moyen' => 5, 'facile' => 10];

    /**
     * Mode révision : affiche la prochaine carte à réviser du paquet.
     */
    public function create(Deck $deck): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        if (count($deck->cards) === 0) {
            return redirect('/decks/'.$deck->id);
        }

        $reviews = $deck->reviewsOf(Auth::id());
        $turn = $this->currentTurn($reviews);

        $due = null;     // carte due de plus petit due_turn
        $new = null;     // première carte jamais notée
        $soonest = null; // carte de plus petit due_turn (hors carte tout juste notée)
        $counts = ['nouvelles' => 0, 'difficile' => 0, 'moyen' => 0, 'facile' => 0];

        foreach ($deck->cards as $card) {
            if (! isset($reviews[$card->id])) {
                $counts['nouvelles']++;
                if ($new === null) {
                    $new = $card;
                }

                continue;
            }

            $review = $reviews[$card->id];
            $counts[$review->rating]++;

            if ($review->due_turn <= $turn && ($due === null || $review->due_turn < $reviews[$due->id]->due_turn)) {
                $due = $card;
            }

            $justRated = (int) $review->reviewed_turn === $turn - 1 && count($deck->cards) > 1;
            if (! $justRated && ($soonest === null || $review->due_turn < $reviews[$soonest->id]->due_turn)) {
                $soonest = $card;
            }
        }

        // 1. carte due  2. nouvelle carte  3. la plus proche d'être due
        $card = $due ?? $new ?? $soonest ?? $deck->cards->first();

        return view('reviews.create', [
            'deck' => $deck,
            'card' => $card,
            'review' => $reviews[$card->id] ?? null,
            'counts' => $counts,
            'gaps' => self::GAPS,
        ]);
    }

    /**
     * Enregistre la note de l'utilisateur connecté sur une carte.
     */
    public function store(Request $request, Card $card): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'rating' => 'required|in:facile,moyen,difficile',
        ]);

        $reviews = $card->deck->reviewsOf(Auth::id());
        $turn = $this->currentTurn($reviews);
        $dueTurn = $turn + self::GAPS[$validated['rating']];

        if (isset($reviews[$card->id])) {
            $review = $reviews[$card->id];
            $review->rating = $validated['rating'];
            $review->reviewed_turn = $turn;
            $review->due_turn = $dueTurn;
            $review->save();
        } else {
            Review::create([
                'user_id' => Auth::id(),
                'card_id' => $card->id,
                'rating' => $validated['rating'],
                'reviewed_turn' => $turn,
                'due_turn' => $dueTurn,
            ]);
        }

        return redirect('/decks/'.$card->deck_id.'/review');
    }

    /**
     * Tour courant = 1 + le plus grand reviewed_turn de l'utilisateur sur ce paquet.
     */
    private function currentTurn(array $reviews): int
    {
        $turn = 1;

        foreach ($reviews as $review) {
            if ($review->reviewed_turn + 1 > $turn) {
                $turn = $review->reviewed_turn + 1;
            }
        }

        return $turn;
    }
}
