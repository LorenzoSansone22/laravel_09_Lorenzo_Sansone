<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>blog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Blog 09</a>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active" href="{{ route('homepage') }}">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('article.create') }}">Crea Articolo</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-1">Tutti gli articoli</h1>
                <p class="lead">Esercitazione Laravel - Lorenzo</p>
                <a href="{{ route('article.create') }}" class="btn btn-dark btn-lg mt-3">Scrivi un nuovo Articolo</a>
            </div>
        </div>

        <div class="row mt-5">
            @foreach($articles as $article)
            <div class="col-12 col-md-4 mb-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h5 class="card-title text-capitalize">{{ $article->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $article->subtitle }}</h6>
                        <p class="card-text">{{ $article->body }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>