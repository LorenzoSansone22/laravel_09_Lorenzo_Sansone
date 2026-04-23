<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <x-navbar />

    <div class="container mt-5">
        
        @if (session('success'))
            <div class="alert alert-success border-success shadow text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-1">Tutti gli articoli</h1>
                <p class="lead">Esercitazione Laravel 09 - Lorenzo</p>
                <a href="{{ route('article.create') }}" class="btn btn-dark btn-lg mt-3">Scrivi un nuovo Articolo</a>
            </div>
        </div>

        <div class="row mt-5">
            @foreach($articles as $article)
            <div class="col-12 col-md-4 mb-3">
                <div class="card shadow h-100">
                    @if($article->img)
                        <img src="{{ Storage::url($article->img) }}" class="card-img-top" alt="{{ $article->title }}">
                    @else
                        <img src="https://picsum.photos/600/400" class="card-img-top" alt="Immagine segnaposto">
                    @endif
                    <div class="card-body text-center">
                        <h5 class="card-title text-capitalize">{{ $article->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $article->subtitle }}</h6>
                        <hr>
                        <p class="card-text">{{ $article->body }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>