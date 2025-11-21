<x-layout>
  <div class="container">
    <div class="row justify-content-center mt-5 text">
      <div class="col-12 col-md-6">

        <h1 class="mb-4">Tutti gli articoli del blog</h1>

        @forelse ($articles as $article)
        <div class="col-12 col-md-4 mb-4">

          <x-card :article="$article" />
        @empty
        <p class="my-5">Nessun articolo presente.</p>
        @endforelse
        </div>

      </div>
    </div>
  </div>
</x-layout>