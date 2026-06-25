
<x-layout>

    <div class="col-12 col-md-8 col-lg-6 mx-auto">

        <div class="card shadow-lg border-0 bg-primary-subtle p-4">

            <h2 class="text-center mb-4">Carica Prodotto</h2>

            <form method="POST" action="{{route('article.create')}}" >
                <div class="mb-3">
                    <label for="tipo" class="form-label">tipo</label>
                    <input  name="tipo" type="text" class="form-control" id="tipo" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="quantita" class="form-label">quantità</label>
                    <input  name="quantita" type="text" class="form-control" id="quantita" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="nome" class="form-label">nome</label>
                    <input  name="nome" type="text" class="form-control" id="nome" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="acquistato" class="form-label">acquistato il</label>
                    <input  name="acquistato" type="date" class="form-control" id="acquistato" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="costo" class="form-label">costo</label>
                    <input name="costo" type="text" class="form-control" id="costo" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="descrizione" class="form-label">descrizione</label>
                    {{-- <input name="descrizione" type="text" class="form-control" id="descrizione" aria-describedby="emailHelp"> --}}
                    <textarea class="form-control" name="descrizione" id="descrizione" cols="30" rows="10"></textarea>
                </div>





                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4">
                        Submit
                    </button>
                </div>
            </form>

        </div>

    </div>

</x-layout>
