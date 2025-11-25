<x-layout>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <h2 class="text-white text-center display-4 mt-5">
                ESPLORA
            </h2>
            @foreach ($tags as $tag )
            <div class="col-12 col-md-4 d-flex justify-content-center mb-4">
                <a href="{{ route('tags.show', $tag) }}" class="h-100 text-decoration-none">
                    <div class="mx-auto d-flex justify-content-center">
                        <h3 class="text-white">{{ $tag->name }}</h3>
                    </div>
                </a>

            </div>
            
            @endforeach
        </div>
    </div>
</x-layout>
