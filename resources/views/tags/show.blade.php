<x-layout>
    <div class="container-fluid mt-5">
        <div class="row mb-4">
            <h2 class="text-center display-4">articoli di: <span>{{ $tag->name }}</span></h2>
        </div>
        <div class="row justify-content-center">
            @forelse( $tag->articles as $article)
            <div class="col-12 col-md-4">
                <x-card :article="$article" />
            </div>
            @empty
            <div class="col-12 col-md-4 text-center">
                <h4">nessun articolo presente per questo tag</h4>
                <a href="{{ route('articles.create') }}">crea il tuo articolo!</a>
            </div>
            @endforelse
        </div>
    </div>
</x-layout>