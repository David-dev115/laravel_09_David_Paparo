

<x-layout>


    <div class="col-12 text-center">

        @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
        @endif

        <h1 class="fw-bold mb-5">
            Gestione Magazzino
        </h1>

        <div class="d-flex flex-column align-items-center gap-3">

            <a href="{{route('inventario')}}" class="btn btn-outline-primary btn-lg px-5">
                Magazzino
            </a>

            <a href="{{route('article.create')}}" class="btn btn-outline-primary btn-lg px-5">
                Carica Prodotto
            </a>

        </div>

    </div>
</x-layout>


