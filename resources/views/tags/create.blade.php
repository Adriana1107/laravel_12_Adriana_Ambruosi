<x-layout>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 mt-5">

    <h1 class="text-center">Crea nuovo tag</h1>


    <x-display-error/>
    <form method="POST" action="{{ route('tags.store') }}" class="justify-content-center mt-5">
        @csrf

        <label class="form-label" value="{{ old('name') }}">Tag</label>
        <input type="text" name="name" class="form-control">

        <button class="btn btn-success mt-3">Salva</button>
    </form>
            </div>
        </div>
    </div>
</x-layout>

