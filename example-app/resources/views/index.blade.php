@extends('layouts.app')

@section('title', 'Editar artículo')

@section('content')
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h4 mb-4">Editar artículo</h1>

      @if ($errors->any())
        <div class="alert alert-danger">
          <strong>Corrige los errores:</strong>
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('articles.update', $article) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Título</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Descripción</label>
          <textarea name="description" class="form-control" rows="3">{{ old('description', $article->description) }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Autor</label>
          <input type="text" name="author" class="form-control" value="{{ old('author', $article->author) }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Contenido</label>
          <textarea name="body" class="form-control" rows="6">{{ old('body', $article->body) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Guardar cambios</button>
        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      </form>
    </div>
  </div>
@endsection
