@extends('layouts.app')

@section('title','Editar artículo')

@section('content')
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h4 mb-4">Editar artículo</h1>

      @if ($errors->any())
        <div class="alert alert-danger">
          <strong>Corrige los errores:</strong>
          <ul class="mb-0">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('articles.update', $article) }}" method="POST" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Título</label>
          <input name="title" type="text" class="form-control"
                 value="{{ old('title', $article->title) }}" required maxlength="255">
        </div>

        <div class="mb-3">
          <label class="form-label">Descripción</label>
          <textarea name="description" class="form-control" rows="3">{{ old('description', $article->description) }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Autor</label>
          <input name="author" type="text" class="form-control"
                 value="{{ old('author', $article->author) }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Contenido</label>
          {{-- Usa body o content según tu DB: --}}
          <textarea name="body" class="form-control" rows="6">{{ old('body', $article->body) }}</textarea>
          {{-- Si tu columna se llama content, usa esto en su lugar:
          <textarea name="content" class="form-control" rows="6">{{ old('content', $article->content) }}</textarea>
          --}}
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-primary">Guardar cambios</button>
          <a class="btn btn-outline-secondary" href="{{ route('articles.index') }}">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
@endsection
