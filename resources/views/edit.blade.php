<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier —</title>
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
            --danger: #f85149;
            --success: #3fb950;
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
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--muted); font-size: 0.85rem; font-weight: 500;
            text-decoration: none; padding: 6px 14px;
            border-radius: 8px; border: 1px solid var(--border);
            transition: all 0.2s;
        }
        .btn-back:hover {
            color: var(--text); border-color: var(--muted);
            background: rgba(255,255,255,0.04);
        }

        /* ── Hero ── */
        .hero {
            padding: 48px 0 32px;
            position: relative;
        }
        .hero::before {
            content: '';
            position: absolute; top: 0; left: 50%;
            transform: translateX(-50%);
            width: 500px; height: 180px;
            background: radial-gradient(ellipse, rgba(240,165,0,0.07) 0%, transparent 70%);
            pointer-events: none;
        }

        .page-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(240,165,0,0.1); color: var(--accent);
            border: 1px solid rgba(240,165,0,0.25);
            border-radius: 20px; padding: 4px 14px;
            font-size: 0.75rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.08em;
            margin-bottom: 16px;
        }

        .page-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2.2rem;
            color: var(--text);
            margin-bottom: 6px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 0.88rem;
        }

        /* ── Form card ── */
        .form-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px;
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            font-weight: 600;
            margin-bottom: 24px;
            display: flex; align-items: center; gap: 10px;
        }
        .section-title::before {
            content: '';
            display: inline-block;
            width: 3px; height: 14px;
            background: var(--accent);
            border-radius: 2px;
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* ── Form controls ── */
        .form-label {
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 500;
            margin-bottom: 8px;
            display: flex; align-items: center; gap: 6px;
        }

        .form-control, .form-select {
            background: var(--dark);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            padding: 10px 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus, .form-select:focus {
            background: var(--dark);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240,165,0,0.12);
            color: var(--text);
        }

        .form-control::placeholder { color: #484f58; }

        textarea.form-control { resize: vertical; min-height: 100px; }

        .form-control.is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(248,81,73,0.1);
        }

        .invalid-feedback {
            color: var(--danger);
            font-size: 0.78rem;
            margin-top: 6px;
        }

        /* ── Input with icon ── */
        .input-group-icon {
            position: relative;
        }
        .input-group-icon .icon {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #484f58;
            font-size: 0.9rem;
            pointer-events: none;
        }
        .input-group-icon .form-control {
            padding-left: 36px;
        }

        /* ── Changed indicator ── */
        .form-control.changed {
            border-color: rgba(240,165,0,0.5);
        }

        /* ── Action buttons ── */
        .action-bar {
            display: flex; align-items: center;
            justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
            padding-top: 8px;
        }

        .btn-save {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--accent); color: #000;
            border: none; border-radius: 10px;
            padding: 11px 28px; font-size: 0.9rem; font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            transition: opacity 0.2s, transform 0.15s;
            cursor: pointer;
        }
        .btn-save:hover { opacity: 0.88; transform: translateY(-1px); }

        .btn-cancel {
            display: inline-flex; align-items: center; gap: 8px;
            background: transparent; color: var(--muted);
            border: 1px solid var(--border); border-radius: 10px;
            padding: 11px 22px; font-size: 0.88rem; font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-cancel:hover {
            border-color: var(--muted);
            color: var(--text);
            background: rgba(255,255,255,0.04);
        }

        .btn-delete {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(248,81,73,0.08); color: var(--danger);
            border: 1px solid rgba(248,81,73,0.25); border-radius: 10px;
            padding: 11px 22px; font-size: 0.88rem; font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.2s; cursor: pointer;
        }
        .btn-delete:hover {
            background: rgba(248,81,73,0.18);
            border-color: var(--danger);
        }

        /* ── Alert success ── */
        .alert-success-custom {
            background: rgba(63,185,80,0.1);
            border: 1px solid rgba(63,185,80,0.25);
            color: var(--success);
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 0.88rem;
            margin-bottom: 24px;
            display: flex; align-items: center; gap: 10px;
        }

        /* ── Animations ── */
        .fade-up {
            opacity: 0;
            transform: translateY(14px);
            animation: fadeUp 0.35s ease forwards;
        }
        @keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
        .fade-up:nth-child(1) { animation-delay: 0.05s; }
        .fade-up:nth-child(2) { animation-delay: 0.12s; }
        .fade-up:nth-child(3) { animation-delay: 0.18s; }
    </style>
</head>
<body>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="" class="btn-back">
                <i class="bi bi-arrow-left"></i> Retour au détail
            </a>
            <span style="color:var(--muted); font-size:0.8rem;">
                <i class="bi bi-hash"></i> Salle #
            </span>
        </div>
    </div>

    <div class="container">

        <!-- Hero -->
        <div class="hero fade-up">
            <div class="page-badge">
                <i class="bi bi-pencil-fill"></i> Modification
            </div>
            <h1 class="page-title">Modifier la salle</h1>
            <p class="page-subtitle">Les champs modifiés seront mis à jour immédiatement.</p>
        </div>

        <!-- Success message -->
        @if(session('success'))
            <div class="alert-success-custom fade-up">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Erreurs de validation -->
        @if ($errors->any())
            <div class="alert-success-custom fade-up" style="background:rgba(248,81,73,0.1); border-color:rgba(248,81,73,0.25); color:var(--danger);">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Form -->
        <form action="" method="POST">
            @csrf
            @method('PUT')

            <div class="form-card fade-up">
                <div class="section-title">Informations générales</div>

                <div class="row g-4">
                    <!-- Intitulé -->
                    <div class="col-md-8">
                        <label class="form-label">
                            <i class="bi bi-door-open"></i> Intitulé
                        </label>
                        <div class="input-group-icon">
                            <i class="bi bi-tag icon"></i>
                            <input
                                type="text"
                                name="intitule"
                                class="form-control @error('intitule') is-invalid @enderror"
                                value=""
                                placeholder="Ex : Salle de conférence A"
                                required
                            >
                        </div>
                        @error('intitule')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Capacité -->
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-people"></i> Capacité
                        </label>
                        <div class="input-group-icon">
                            <i class="bi bi-person icon"></i>
                            <input
                                type="number"
                                name="capacite"
                                class="form-control @error('capacite') is-invalid @enderror"
                                value=""
                                placeholder="Ex : 30"
                                min="1"
                                required
                            >
                        </div>
                        @error('capacite')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Équipements -->
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-tools"></i> Équipements
                            <span style="color:#484f58; font-weight:400;">(séparés par des virgules)</span>
                        </label>
                        <div class="input-group-icon">
                            <i class="bi bi-laptop icon"></i>
                            <input
                                type="text"
                                name="equipements"
                                class="form-control @error('equipements') is-invalid @enderror"
                                value=""
                                placeholder="Ex : Projecteur, Tableau blanc, Climatisation"
                            >
                        </div>
                        @error('equipements')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label class="form-label">
                            <i class="bi bi-card-text"></i> Description
                            <span style="color:#484f58; font-weight:400;">(optionnel)</span>
                        </label>
                        <textarea
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Décrivez la salle, ses particularités, son usage..."
                        ></textarea>
                        @error('description')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action bar -->
            <div class="action-bar fade-up">
                <div class="d-flex gap-3">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-floppy-fill"></i> Enregistrer
                    </button>
                    <a href="" class="btn-cancel">
                        <i class="bi bi-x-lg"></i> Annuler
                    </a>
                </div>

                <form action="" method="POST"
                      onsubmit="return confirm('Supprimer définitivement cette salle ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">
                        <i class="bi bi-trash3"></i> Supprimer la salle
                    </button>
                </form>
            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Indicateur visuel sur les champs modifiés
        document.querySelectorAll('.form-control').forEach(input => {
            const original = input.value;
            input.addEventListener('input', function () {
                this.classList.toggle('changed', this.value !== original);
            });
        });
    </script>
</body>
</html>