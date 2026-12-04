<x-layout>
    <x-slot:title>
        Mes paquets
    </x-slot>

    <div class="page-head">
        <h1>Mes paquets</h1>
        <a href="/decks/create" class="btn">Nouveau paquet</a>
    </div>

    @if (count($decks) === 0)
        <p class="muted">Vous n'avez encore créé aucun paquet.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Thèmes</th>
                    <th>Cartes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($decks as $deck)
                    <tr>
                        <td><a href="/decks/{{ $deck->id }}">{{ $deck->title }}</a></td>
                        <td>
                            @foreach ($deck->tags as $tag)
                                <a href="/tags/{{ $tag->id }}" class="tag">{{ $tag->name }}</a>
                            @endforeach
                        </td>
                        <td>{{ count($deck->cards) }}</td>
                        <td class="actions">
                            @if (count($deck->cards) > 0)
                                <a href="/decks/{{ $deck->id }}/review" class="btn btn-small">Réviser</a>
                            @endif
                            @can('update-deck', $deck)
                                <a href="/decks/{{ $deck->id }}/edit" class="btn btn-small btn-ghost">Modifier</a>
                            @endcan
                            @can('delete-deck', $deck)
                                <form method="POST" action="/decks/{{ $deck->id }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</x-layout>
