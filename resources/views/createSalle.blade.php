<!DOCTYPE html>
<html>
<head>
    <title>Créer une salle</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1>Créer une nouvelle salle</h1>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Erreurs de validation -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('salles.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="intitule" class="form-label">Intitulé</label>
            <input type="text" name="intitule" id="intitule" class="form-control" value="{{ old('intitule') }}" required>
        </div>

        <div class="mb-3">
            <label for="capacite" class="form-label">Capacité</label>
            <input type="number" name="capacite" id="capacite" class="form-control" value="{{ old('capacite') }}" required>
        </div>

        <div class="mb-3">
            <label for="equipements" class="form-label">Équipements</label>
            <input type="text" name="equipements" id="equipements" class="form-control" value="{{ old('equipements') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Créer la salle</button>
    </form>
</div>
</body>
</html>
