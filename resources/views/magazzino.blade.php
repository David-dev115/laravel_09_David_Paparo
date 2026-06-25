<x-layout>


    @if(session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
    @endif

    <div class="col-12">
        <h1 class="text-center mb-5">Magazzino</h1>
    </div>

    @foreach ($articles as $article)
    <div class="col-12 col-md-12 mb-4">

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <h4 class="card-title">
                    {{ $article->nome }}
                </h4>

                <p class="mb-1">
                    Tipo: {{ $article->tipo }}
                </p>

                <p class="mb-1">
                    Quantità: {{ $article->quantita }}
                </p>

                <p class="mb-1">
                    Acquistato il: {{ $article->acquistato }}
                </p>

                <p class="mb-1">
                    Costo:€ {{ $article->costo }}
                </p>

                <hr>

                <p class="card-text">
                    {{ $article->descrizione }}
                </p>

            </div>
        </div>

    </div>
    @endforeach

</x-layout>
