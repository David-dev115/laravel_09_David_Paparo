<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class PublicController extends Controller
{

    public function home () {

    return view('welcome');
}


    public function createArticle () {

    return view('carica');
    }


    public function addArticle ( Request $request  ) {

    // dd($request->all());

        $tipo = $request->tipo;
        $quantita = $request->quantita;
        $nome = $request->nome;
        $acquistato = $request->acquistato;
        $costo = $request->costo;
        $descrizione = $request->descrizione;

        $article = new Article();

        $article->tipo = $tipo;
        $article->quantita = $quantita;
        $article->nome = $nome;
        $article->acquistato = $acquistato;
        $article->costo = $costo;
        $article->descrizione = $descrizione;

        // dd($article);

        $article->save();
        return redirect()->route('inventario')->with('status', 'Articolo correttamente aggiunto');

    }

    public function show_magazzino () {

        $articles = Article::all();

        return view ('magazzino' , ['articles' => $articles]);
    }


}
