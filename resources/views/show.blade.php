<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $salle->intitule }} — Détail Salle</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap');

        :root {
            --dark: #0d1117;
            --card: #161b22;
            --border: #21262d;
            --accent: #f0a500;
            --text: #e6edf3;
            --muted: #8b949e;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Topbar ── */
        .topbar {
            padding: 18px 0;
            border-bottom: 1px solid var(--border);
            background: var(--card);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid var(--border);
            transition: all 0.2s;
        }

        .btn-back:hover {
            color: var(--text);
            border-color: var(--muted);
            background: rgba(255,255,255,0.04);
        }

        /* ── Hero ── */
        .hero {
            padding: 56px 0 40px;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 50%;
            transform: translateX(-50%);
            width: 600px; height: 200px;
            background: radial-gradient(ellipse, rgba(240,165,0,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .salle-icon {
            width: 72px; height: 72px;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(240,165,0,0.2), rgba(240,165,0,0.05));
            border: 1px solid rgba(240,165,0,0.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .salle-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2.6rem;
            color: var(--text);
            margin-bottom: 8px;
            line-height: 1.1;
        }

        .salle-id {
            color: var(--muted);
            font-size: 0.82rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* ── Stats row ── */
        .stats-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 32px 0;
        }

        .stat-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 12px;
            background: var(--card);
            border: 1px solid var(--border);
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text);
            transition: border-color 0.2s;
        }

        .stat-chip:hover { border-color: var(--accent); }

        .stat-chip .chip-icon {
            width: 28px; height: 28px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
        }

        .chip-yellow .chip-icon { background: rgba(240,165,0,0.15); color: var(--accent); }
        .chip-blue .chip-icon   { background: rgba(56,139,253,0.15); color: #388bfd; }
        .chip-green .chip-icon  { background: rgba(63,185,80,0.15);  color: #3fb950; }

        /* ── Cards ── */
        .info-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            height: 100%;
            transition: border-color 0.2s, transform 0.2s;
        }

        .info-card:hover {
            border-color: rgba(240,165,0,0.3);
            transform: translateY(-2px);
        }

        .card-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-label::before {
            content: '';
            display: inline-block;
            width: 3px; height: 14px;
            background: var(--accent);
            border-radius: 2px;
        }

        .card-value {
            font-size: 0.95rem;
            color: var(--text);
            line-height: 1.6;
        }

        .equip-tag {
            display: inline-block;
            background: rgba(63,185,80,0.1);
            color: #3fb950;
            border: 1px solid rgba(63,185,80,0.2);
            border-radius: 8px;
            padding: 4px 12px;
            font-size: 0.8rem;
            font-weight: 500;
            margin: 3px;
        }

        .empty-value {
            color: var(--muted);
            font-style: italic;
            font-size: 0.88rem;
        }

        /* ── Footer actions ── */
        .action-bar {
            margin-top: 40px;
            padding: 24px 0;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-edit {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--accent); color: #000;
            border: none; border-radius: 10px;
            padding: 10px 22px; font-size: 0.88rem; font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            transition: opacity 0.2s, transform 0.15s;
            text-decoration: none;
        }

        .btn-edit:hover { opacity: 0.88; transform: translateY(-1px); color: #000; }

        .btn-delete {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(248,81,73,0.1); color: #f85149;
            border: 1px solid rgba(248,81,73,0.3); border-radius: 10px;
            padding: 10px 22px; font-size: 0.88rem; font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: rgba(248,81,73,0.2);
            border-color: #f85149;
            color: #f85149;
        }

        /* ── Timestamps ── */
        .timestamps {
            margin-top: 32px;
            padding: 16px 20px;
            background: rgba(255,255,255,0.02);
            border-radius: 10px;
            border: 1px solid var(--border);
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            font-size: 0.78rem;
            color: var(--muted);
        }

        .timestamps span { display: flex; align-items: center; gap: 6px; }

        /* ── Animations ── */
        .fade-up {
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp 0.4s ease forwards;
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-up:nth-child(1) { animation-delay: 0.05s; }
        .fade-up:nth-child(2) { animation-delay: 0.12s; }
        .fade-up:nth-child(3) { animation-delay: 0.18s; }
        .fade-up:nth-child(4) { animation-delay: 0.24s; }
    </style>
</head>
<body>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <a href="{{ route('salles.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>

    <!-- Hero -->
    <div class="container">
        <div class="hero fade-up">
            <div class="salle-icon">🏛️</div>
            <p class="salle-id"><i class="bi bi-hash"></i> Salle ID {{ $salle->id }}</p>
            <h1 class="salle-title">{{ $salle->intitule }}</h1>

            <!-- Stats chips -->
            <div class="stats-row">
                <div class="stat-chip chip-yellow">
                    <span class="chip-icon"><i class="bi bi-people-fill"></i></span>
                    {{ $salle->capacite }} places
                </div>
                <div class="stat-chip chip-blue">
                    <span class="chip-icon"><i class="bi bi-calendar3"></i></span>
                    Créée le {{ \Carbon\Carbon::parse($salle->created_at)->format('d/m/Y') }}
                </div>
                <div class="stat-chip chip-green">
                    <span class="chip-icon"><i class="bi bi-check-circle-fill"></i></span>
                    Disponible
                </div>
            </div>
        </div>

        <!-- Info cards -->
        <div class="row g-4 fade-up">

            <!-- Équipements -->
            <div class="col-md-6">
                <div class="info-card">
                    <div class="card-label">Équipements</div>
                    <div class="card-value">
                        @if($salle->equipements)
                            @foreach(explode(',', $salle->equipements) as $equip)
                                <span class="equip-tag">{{ trim($equip) }}</span>
                            @endforeach
                        @else
                            <span class="empty-value">Aucun équipement renseigné</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="col-md-6">
                <div class="info-card">
                    <div class="card-label">Description</div>
                    <div class="card-value">
                        @if($salle->description)
                            {{ $salle->description }}
                        @else
                            <span class="empty-value">Aucune description disponible</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- Timestamps -->
        <div class="timestamps fade-up">
            <span><i class="bi bi-clock"></i> Créée le {{ \Carbon\Carbon::parse($salle->created_at)->format('d/m/Y à H:i') }}</span>
            <span><i class="bi bi-pencil"></i> Modifiée le {{ \Carbon\Carbon::parse($salle->updated_at)->format('d/m/Y à H:i') }}</span>
        </div>

        <!-- Actions -->
        <div class="action-bar fade-up">
            <a href="{{ route('salles.edit', $salle->id) }}" class="btn-edit">
                <i class="bi bi-pencil-fill"></i> Modifier la salle
            </a>
            {{-- <form action="{{ route('salles.destroy', $salle->id) }}" method="POST"
                  onsubmit="return confirm('Supprimer cette salle ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">
                    <i class="bi bi-trash3-fill"></i> Supprimer
                </button>
            </form> --}}
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>