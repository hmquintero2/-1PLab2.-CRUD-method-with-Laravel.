@extends('layouts.app')

@section('title','Ver artículo')

@section('content')
  <h1 class="mb-3">{{ $article->title }}</h1>

  <article class="card card-body mb-3">
    {!! nl2br(e($article->body)) !!}
  </article>

  <a class="btn btn-warning" href="{{ route('articles.edit', $article) }}">Editar</a>
  <a class="btn btn-secondary" href="{{ route('articles.index') }}">Volver</a>

  <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline"
        onsubmit="return confirm('¿Eliminar este artículo?');">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Eliminar</button>
  </form>
@endsection
