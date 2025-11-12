<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // LISTAR
    public function index()
    {
        $articles = Article::orderByDesc('id')->get();
        return view('articles.index', compact('articles'));
    }

    // FORM CREAR
    public function create()
    {
        return view('articles.create');
    }

    // GUARDAR NUEVO
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'body'        => ['nullable','string'],      // << body
            'description' => ['nullable','string'],
            'author'      => ['nullable','string','max:255'],
        ]);

        Article::create($data);

        return redirect()->route('articles.index')
            ->with('success', 'Artículo creado correctamente.');
    }

    // VER
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    // EDITAR
    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    // ACTUALIZAR
    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'body'        => ['nullable','string'],      // << body
            'description' => ['nullable','string'],
            'author'      => ['nullable','string','max:255'],
        ]);

        $article->update($data);

        return redirect()->route('articles.show', $article)
            ->with('success', 'Artículo actualizado correctamente.');
    }

    // ELIMINAR
    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Artículo eliminado.');
    }
}
