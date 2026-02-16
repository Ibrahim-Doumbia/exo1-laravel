<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Salles</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4 text-center">📋 Liste des Salles</h1>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Intitulé</th>
                        <th>Capacité</th>
                        <th>Équipements</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($salle as $el)
                        <tr>
                            <td>{{ $el->intitule }}</td>
                            <td class="text-center">{{ $el->capacite }}</td>
                            <td>{{ $el->equipements }}</td>
                            <td>{{ $el->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Aucune salle disponible
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>
