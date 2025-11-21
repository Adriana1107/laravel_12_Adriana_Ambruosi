<div class="col-12 col-md-4 mt-4">
  <div class="card" style="width: 18rem;">
  <div class="card-body">
    <h5 class="card-title">{{ $article->title }}</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">{{ $article->subtitle }}</h6>
    <p class="card-text">{{ Str::limit($article->body, 100) }}</p>

    <div class="d-flex mt-2">
        <p><strong>Tag:</strong></p>
        @forelse ($article->tags as $tag)
        <a href="{{ route('Tags.show', $tag) }}">{{ $tag->name }}</a>
        @empty
        <span class="text-muted">Nessuna</span>
        @endforelse
    </div>
            

          
        <div class="col-12 col-md-4 d-flex">
            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning mt-3">Modifica</a>
            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary mt-3">Dettagli</a>
           <form action="{{ route('articles.destroy', $article) }}"
                  method="POST"
                  style="display:inline"
                  onsubmit="return confirm('Vuoi davvero eliminare questo articolo?')">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger mt-3">Elimina</button>
            </form>
        </div>
</div>
</div>
</div>
