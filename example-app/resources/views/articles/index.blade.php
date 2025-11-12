<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi blog</title>

  <!-- Bootstrap 5.3.3 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-4">
    <h1 class="mb-4">Lista de artículos</h1>

    <div class="d-flex justify-content-end mb-3">
      <a class="btn btn-primary me-2" href="{{ route('articles.create') }}">Crear nuevo artículo</a>
      <a class="btn btn-outline-secondary" href="{{ route('index') }}">Ir al Inicio</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-dark">
              <tr>
                <th scope="col">Título</th>
                <th scope="col">Descripción</th>
                <th scope="col">Autor</th>
                <th scope="col">Fecha de creación</th>
                <th scope="col" class="text-center">Acciones</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($articles as $article)
                <tr>
                  <td>{{ $article->title }}</td>
                  <td>{{ Str::limit($article->description, 60) }}</td>
                  <td>{{ $article->author ?? 'Sin autor' }}</td>
                  <td>{{ $article->date_created }}</td>
                  <td class="text-center">
                    <a class="btn btn-info btn-sm text-white" href="{{ route('articles.show', $article) }}">
                      Ver
                    </a>
                    <a class="btn btn-warning btn-sm" href="{{ route('articles.edit', $article) }}">
                      Editar
                    </a>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('¿Seguro que deseas eliminar este artículo?')">
                        Eliminar
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    No hay artículos registrados.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle (JS + Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
