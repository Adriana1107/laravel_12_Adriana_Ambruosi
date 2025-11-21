<x-layout>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6">

            <h1 class="text-center display-3 mt-5">Crea nuovo articolo</h1>

            <form method="POST" action="{{ route('articles.store') }}">
                @csrf

                
                <div class="mb-3">
                    <label class="form-label">Titolo</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                </div>

                
                <div class="mb-3">
                    <label class="form-label">Sottotitolo</label>
                    <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}">
                </div>

                
                <div class="mb-3">
                    <label class="form-label mt-3">Contenuto</label>
                    <textarea name="body" class="form-control">{{ old('body') }}</textarea>
                </div>

                
                <div class="mb-3">
                    <label class="form-label mt-3 display-6">tag</label>
                </div>
                
                <div class="mb-3">
                        @foreach ($tags as $tag)
                        <input type="checkbox" id="{{ 'tagCheck' . $tag->id}}" name="tags[]" value="{{ $tag->id }}">
                        <label for="{{ 'tagCheck' . $tag->id}}">{{ $tag->name }}</label>
                        @endforeach

                </div>

                
                <button class="btn btn-success mt-3">Salva</button>
            </form>

        </div>
    </div>
</div>
</x-layout>


