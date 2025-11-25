<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('articles.index') }}">Articoli</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('articles.create') }}">Crea articolo</a>
        </li>
        
        
     

      
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Tag
          </a>
          <ul class="dropdown-menu">
              <li><a href="{{ route('tags.create') }}" class="dropdown-item">aggiungi un tag</a></li >
              <li><a href="{{ route('tags.index') }}" class="dropdown-item">tutti i tag</a></li >
        
          </ul>
      </li>
      </ul>
    </div>
  </div>
</nav>