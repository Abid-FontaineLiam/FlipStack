<?php

namespace App\Providers;

use App\Models\Card;
use App\Models\Deck;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('update-deck', function (User $user, Deck $deck) {
            return $user->id === (int) $deck->user_id;
        });

        Gate::define('delete-deck', function (User $user, Deck $deck) {
            return $user->id === (int) $deck->user_id;
        });

        // ajouter / modifier / supprimer une carte = être propriétaire de son paquet
        Gate::define('manage-card', function (User $user, Card $card) {
            return $user->id === (int) $card->deck->user_id;
        });
    }
}
