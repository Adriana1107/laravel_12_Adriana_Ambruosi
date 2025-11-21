<x-layout>
  <div class="container mt-5">
    <div class="row">
      <div class="col-12 col-md-8">
        <h1>{{ $article->title }}</h1>
        <p class="text-muted">{{ $article->subtitle }}</p>
        <p>{{ $article->body }}</p>
        <ul>
           @forelse ($article->tags as $tag)
          <li>{{ $tag->name }}</li>
        @empty
         <li class="text-muted">Nessun tag</li>
        @endforelse

        </ul>
       

        <a href="{{ route('articles.index') }}" class="btn btn-secondary mt-3">Torna agli articoli</a>
        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning mt-3">Modifica</a>

            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline mt-3" onsubmit="return confirm('Vuoi davvero eliminare questo articolo?')">
              @csrf
              @method('DELETE')
              
              <button type="submit" class="btn btn-danger">Elimina</button>
            </form>
         
       
      </div>
    </div>
  </div>
</x-layout>