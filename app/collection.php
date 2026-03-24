<?php
require 'db.php';

// ── ACTIONS ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = intval($_POST['id'] ?? 0);

    if ($action === 'ajouter' && $id)
        $conn->query("UPDATE livres SET dans_collection = 1 WHERE id = $id");

    if ($action === 'retirer' && $id)
        $conn->query("UPDATE livres SET dans_collection = 0 WHERE id = $id");

    if ($action === 'supprimer' && $id)
        $conn->query("DELETE FROM livres WHERE id = $id");

    if ($action === 'nouveau') {
        $t = $conn->real_escape_string(trim($_POST['titre']  ?? ''));
        $a = $conn->real_escape_string(trim($_POST['auteur'] ?? ''));
        $g = $conn->real_escape_string($_POST['genre'] ?? '');
        $y = intval($_POST['annee'] ?? 0);
        if ($t && $a)
            $conn->query("INSERT INTO livres (titre,auteur,genre,annee,dans_collection)
                          VALUES ('$t','$a','$g',".($y ?: 'NULL').",1)");
    }

    $toast = match($action) {
        'ajouter'   => 'ajoute',
        'retirer'   => 'retire',
        'supprimer' => 'supprime',
        'nouveau'   => 'nouveau',
        default     => ''
    };
    header("Location: collection.php?toast=$toast"); exit;
}

$toasts = [
    'ajoute'   => ['msg'=>' Livre ajouté à la collection !',     'color'=>'#10b981'],
    'retire'   => ['msg'=>' Livre retiré de la collection.',      'color'=>'#f59e0b'],
    'supprime' => ['msg'=>' Livre supprimé.',                     'color'=>'#ef4444'],
    'nouveau'  => ['msg'=>' Nouveau livre enregistré !',          'color'=>'#10b981'],
];
$toast = $toasts[$_GET['toast'] ?? ''] ?? null;

$collection = $conn->query("SELECT * FROM livres WHERE dans_collection = 1 ORDER BY id DESC");
$nb = $collection->num_rows;

$gc = [
    'Fantasy'         => ['bg'=>'rgba(99,102,241,0.22)',  'color'=>'#a5b4fc'],
    'Science-Fiction' => ['bg'=>'rgba(168,85,247,0.22)',  'color'=>'#d8b4fe'],
    'Roman'           => ['bg'=>'rgba(59,130,246,0.22)',  'color'=>'#93c5fd'],
    'Thriller'        => ['bg'=>'rgba(239,68,68,0.22)',   'color'=>'#fca5a5'],
    'Biographie'      => ['bg'=>'rgba(52,211,153,0.22)',  'color'=>'#6ee7b7'],
    'Histoire'        => ['bg'=>'rgba(251,191,36,0.22)',  'color'=>'#fde68a'],
    'Autre'           => ['bg'=>'rgba(148,163,184,0.18)', 'color'=>'#cbd5e1'],
];
function badge($genre, $gc) {
    $c = $gc[$genre] ?? $gc['Autre'];
    return '<span style="display:inline-block;padding:4px 12px;border-radius:999px;font-size:0.72rem;font-weight:600;background:'.$c['bg'].';color:'.$c['color'].';">'.htmlspecialchars($genre).'</span>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ma Collection</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#0f172a;--s1:#1e293b;--s2:#263348;--border:rgba(255,255,255,0.07);--text:#f1f5f9;--muted:#94a3b8;--gold:#f59e0b;--r:14px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}

header{text-align:center;padding:52px 20px 20px;}
.logo-row{display:inline-flex;align-items:center;gap:14px;margin-bottom:8px;}
.logo-icon{width:52px;height:52px;border-radius:14px;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:26px;}
header h1{font-family:'Playfair Display',serif;font-size:clamp(1.9rem,5vw,3rem);color:var(--text);}
header p{color:var(--muted);margin-top:5px;}

.nav-wrap{border-bottom:1px solid var(--border);padding:0 16px;}
.nav{max-width:960px;margin:0 auto;display:flex;}
.nav a{display:inline-flex;align-items:center;gap:7px;padding:14px 24px;color:var(--muted);text-decoration:none;font-weight:500;font-size:0.95rem;border-bottom:2px solid transparent;transition:.2s;position:relative;bottom:-1px;}
.nav a:hover{color:var(--text);}
.nav a.active{color:var(--gold);border-bottom-color:var(--gold);}

main{max-width:960px;margin:36px auto;padding:0 16px 80px;}

/* BOUTON AJOUTER */
.btn-open{display:inline-flex;align-items:center;gap:8px;padding:13px 28px;border-radius:999px;border:none;font-weight:700;font-size:0.95rem;font-family:'DM Sans',sans-serif;cursor:pointer;background:linear-gradient(135deg,var(--gold),#d97706);color:white;transition:.25s;margin-bottom:28px;}
.btn-open:hover{transform:scale(1.04);box-shadow:0 6px 24px rgba(245,158,11,0.3);}

/* FORMULAIRE */
.form-box{background:var(--s1);border:1px solid rgba(255,255,255,0.1);border-radius:var(--r);padding:28px;margin-bottom:32px;display:none;}
.form-box.open{display:block;animation:slideDown .3s ease;}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px);}to{opacity:1;transform:translateY(0);}}
.form-box h2{font-family:'Playfair Display',serif;font-size:1.4rem;margin-bottom:20px;}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;}
.form-grid input,.form-grid select{width:100%;padding:12px 16px;border-radius:10px;border:1px solid var(--border);background:rgba(255,255,255,0.04);color:var(--text);font-size:0.95rem;font-family:'DM Sans',sans-serif;outline:none;transition:.2s;}
.form-grid input::placeholder{color:#475569;}
.form-grid input:focus,.form-grid select:focus{border-color:var(--gold);}
.form-grid select option{background:#1e293b;}
.form-actions{display:flex;gap:10px;}
.btn-save{flex:1;padding:12px;border-radius:10px;border:none;font-weight:700;cursor:pointer;font-size:0.95rem;font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#10b981,#059669);color:white;transition:opacity .2s;}
.btn-save:hover{opacity:.85;}
.btn-cancel{padding:12px 20px;border-radius:10px;border:1px solid var(--border);background:rgba(255,255,255,0.04);color:var(--muted);font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;}
.btn-cancel:hover{background:rgba(255,255,255,0.08);}

/* STATS */
.stats{color:var(--muted);margin-bottom:22px;font-size:0.95rem;}
.stats strong{color:var(--gold);font-size:1.1rem;}

/* GRID */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;}
.book-card{background:var(--s1);border:1px solid var(--border);border-radius:var(--r);padding:22px 20px 18px;transition:.25s;position:relative;animation:fadeUp .4s ease both;}
.book-card:hover{border-color:rgba(245,158,11,0.2);background:var(--s2);transform:translateY(-2px);}
.book-id{font-size:0.7rem;color:#475569;margin-bottom:7px;}
.book-title{font-family:'Playfair Display',serif;font-size:1.08rem;color:var(--text);margin-bottom:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;padding-right:32px;}
.book-author{color:var(--muted);font-size:0.87rem;margin-bottom:18px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.card-footer{display:flex;justify-content:space-between;align-items:center;gap:8px;}
.card-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.year{color:#475569;font-size:0.8rem;}

/* DEL BTN */
.del-btn{position:absolute;top:14px;right:14px;background:none;border:none;cursor:pointer;color:#334155;padding:4px;border-radius:6px;transition:.2s;opacity:0;}
.book-card:hover .del-btn{opacity:1;}
.del-btn:hover{color:#ef4444;background:rgba(239,68,68,0.12);}

/* BTN RETIRER */
.btn-retirer{padding:7px 14px;border-radius:8px;border:none;cursor:pointer;font-weight:700;font-size:0.78rem;font-family:'DM Sans',sans-serif;transition:.2s;background:rgba(248,113,113,0.13);color:#f87171;}
.btn-retirer:hover{background:rgba(248,113,113,0.26);}

/* EMPTY */
.empty{text-align:center;padding:64px 20px;}
.empty-icon{font-size:3.5rem;margin-bottom:16px;opacity:.3;}
.empty h3{font-family:'Playfair Display',serif;font-size:1.4rem;margin-bottom:8px;}
.empty p{color:var(--muted);}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.65);backdrop-filter:blur(4px);z-index:99;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:#0f172a;border:1px solid rgba(255,255,255,0.1);border-radius:18px;padding:30px;max-width:340px;width:90%;animation:fadeUp .25s ease;}
.modal h3{font-family:'Playfair Display',serif;font-size:1.25rem;margin-bottom:8px;}
.modal p{color:var(--muted);margin-bottom:22px;font-size:0.9rem;line-height:1.5;}
.modal-btns{display:flex;gap:10px;}
.btn-confirm-del{flex:1;padding:11px;border-radius:10px;border:none;background:#dc2626;color:white;font-weight:700;cursor:pointer;font-family:'DM Sans',sans-serif;transition:.2s;}
.btn-confirm-del:hover{background:#b91c1c;}
.btn-modal-cancel{flex:1;padding:11px;border-radius:10px;border:1px solid var(--border);background:rgba(255,255,255,0.04);color:var(--muted);font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;}

/* TOAST */
.toast{position:fixed;bottom:28px;right:28px;padding:14px 22px;border-radius:12px;color:white;font-weight:600;box-shadow:0 8px 28px rgba(0,0,0,0.4);animation:fadeUp .3s ease,fadeOut .4s ease 3s forwards;z-index:999;}
@keyframes fadeOut{to{opacity:0;transform:translateX(16px);}}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}

.book-card:nth-child(1){animation-delay:.04s}.book-card:nth-child(2){animation-delay:.08s}
.book-card:nth-child(3){animation-delay:.12s}.book-card:nth-child(4){animation-delay:.16s}
.book-card:nth-child(5){animation-delay:.20s}.book-card:nth-child(6){animation-delay:.24s}
.book-card:nth-child(7){animation-delay:.28s}.book-card:nth-child(8){animation-delay:.32s}
</style>
</head>
<body>

<header>
    <div class="logo-row">
        <div class="logo-icon"></div>
        <h1>Ma Bibliothèque</h1>
    </div>
    <p>Gérez votre collection de livres</p>
</header>

<div class="nav-wrap">
    <nav class="nav">
        <a href="index.php"> Accueil</a>
        <a href="collection.php" class="active">☰ Ma Collection</a>
    </nav>
</div>

<main>

    <!-- BOUTON OUVRIR FORMULAIRE -->
    <div style="text-align:center;">
        <button class="btn-open" onclick="toggleForm()">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span id="btn-text">Ajouter un livre</span>
        </button>
    </div>

    <!-- FORMULAIRE -->
    <div class="form-box" id="form-box">
        <h2> Nouveau livre</h2>
        <form method="POST">
            <input type="hidden" name="action" value="nouveau">
            <div class="form-grid">
                <input type="text"   name="titre"  placeholder="Titre *" required>
                <input type="text"   name="auteur" placeholder="Auteur *" required>
                <select name="genre">
                    <option value="">Genre</option>
                    <option value="Roman">Roman</option>
                    <option value="Science-Fiction">Science-Fiction</option>
                    <option value="Fantasy">Fantasy</option>
                    <option value="Thriller">Thriller</option>
                    <option value="Biographie">Biographie</option>
                    <option value="Histoire">Histoire</option>
                    <option value="Autre">Autre</option>
                </select>
                <input type="number" name="annee"  placeholder="Année" min="1" max="2100">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">Enregistrer</button>
                <button type="button" class="btn-cancel" onclick="toggleForm()">Annuler</button>
            </div>
        </form>
    </div>

    <!-- STATS -->
    <p class="stats"><strong><?= $nb ?></strong> livre(s) dans votre collection</p>

    <!-- GRILLE -->
    <?php if ($nb === 0): ?>
    <div class="empty">
        <div class="empty-icon"></div>
        <h3>Aucun livre</h3>
        <p>Ajoutez des livres depuis l'accueil ou le formulaire ci-dessus.</p>
    </div>
    <?php else: ?>
    <div class="grid">
    <?php while ($l = $collection->fetch_assoc()): ?>
        <div class="book-card">
            <!-- Bouton supprimer -->
            <button class="del-btn" onclick="openModal(<?= $l['id'] ?>, '<?= addslashes(htmlspecialchars($l['titre'])) ?>')" title="Supprimer définitivement">
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>

            <div class="book-id">ID #<?= $l['id'] ?></div>
            <h3 class="book-title" title="<?= htmlspecialchars($l['titre']) ?>"><?= htmlspecialchars($l['titre']) ?></h3>
            <p class="book-author"><?= htmlspecialchars($l['auteur']) ?></p>
            <div class="card-footer">
                <div class="card-meta">
                    <?= badge($l['genre'], $gc) ?>
                    <?php if ($l['annee']): ?><span class="year"><?= $l['annee'] ?></span><?php endif; ?>
                </div>
                <form method="POST" style="margin:0;">
                    <input type="hidden" name="action" value="retirer">
                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                    <button type="submit" class="btn-retirer">Retirer</button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>

</main>

<!-- MODAL SUPPRESSION -->
<div class="modal-overlay" id="modal">
    <div class="modal">
        <h3>Supprimer ce livre ?</h3>
        <p id="modal-txt">Cette action est irréversible.</p>
        <div class="modal-btns">
            <form method="POST" style="flex:1;display:flex;">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="id" id="modal-id" value="">
                <button type="submit" class="btn-confirm-del" style="width:100%;">Supprimer</button>
            </form>
            <button class="btn-modal-cancel" onclick="closeModal()">Annuler</button>
        </div>
    </div>
</div>

<!-- TOAST -->
<?php if ($toast): ?>
<div class="toast" style="background:<?= $toast['color'] ?>;"><?= $toast['msg'] ?></div>
<?php endif; ?>

<script>
function toggleForm() {
    const box = document.getElementById('form-box');
    const btn = document.getElementById('btn-text');
    box.classList.toggle('open');
    btn.textContent = box.classList.contains('open') ? 'Fermer' : 'Ajouter un livre';
    if (box.classList.contains('open')) box.querySelector('input').focus();
}
function openModal(id, titre) {
    document.getElementById('modal-id').value = id;
    document.getElementById('modal-txt').textContent = '"' + titre + '" sera supprimé définitivement.';
    document.getElementById('modal').classList.add('open');
}
function closeModal() {
    document.getElementById('modal').classList.remove('open');
}
setTimeout(() => {
    const t = document.querySelector('.toast');
    if (t) { t.style.opacity='0'; t.style.transform='translateX(16px)'; t.style.transition='all .4s'; }
}, 3200);
</script>
</body>
</html>
