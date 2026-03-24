<?php

require 'db.php';


// Action POST ajouter/retirer
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = intval($_POST['id'] ?? 0);
    if ($action === 'ajouter' && $id)
        $conn->query("UPDATE livres SET dans_collection = 1 WHERE id = $id");
    if ($action === 'retirer' && $id)
        $conn->query("UPDATE livres SET dans_collection = 0 WHERE id = $id");
    $qs = isset($_POST['q']) && $_POST['q'] !== '' ? "?q=".urlencode($_POST['q']) : '';
    header("Location: index.php$qs"); exit;
}

// Recherche
$resultats  = [];
$erreur     = null;
$q_val      = trim($_GET['q'] ?? '');
if ($q_val !== '') {
    if (ctype_digit($q_val)) {
        $id   = intval($q_val);
        $stmt = $conn->prepare("SELECT * FROM livres WHERE id = ?");
        $stmt->bind_param("i", $id); $stmt->execute();
        $res  = $stmt->get_result();
        if ($res->num_rows > 0) $resultats = [$res->fetch_assoc()];
        else $erreur = "Aucun livre trouvé avec l'ID #$id";
    } else {
        $like = "%".$conn->real_escape_string($q_val)."%";
        $res  = $conn->query("SELECT * FROM livres WHERE titre LIKE '$like' OR auteur LIKE '$like' LIMIT 20");
        while ($r = $res->fetch_assoc()) $resultats[] = $r;
        if (empty($resultats)) $erreur = "Aucun résultat pour « ".htmlspecialchars($q_val)." »";
    }
}

// Tous les livres
$livres = $conn->query("SELECT * FROM livres ORDER BY id ASC");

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
function card($l, $gc, $q_val='') { ?>
    <div class="book-card">
        <div class="book-id">ID #<?= $l['id'] ?></div>
        <h3 class="book-title" title="<?= htmlspecialchars($l['titre']) ?>"><?= htmlspecialchars($l['titre']) ?></h3>
        <p class="book-author"><?= htmlspecialchars($l['auteur']) ?></p>
        <div class="card-footer">
            <div class="card-meta">
                <?= badge($l['genre'], $gc) ?>
                <?php if ($l['annee']): ?><span class="year"><?= $l['annee'] ?></span><?php endif; ?>
            </div>
            <form method="POST" style="margin:0;">
                <input type="hidden" name="action" value="<?= $l['dans_collection'] ? 'retirer' : 'ajouter' ?>">
                <input type="hidden" name="id"     value="<?= $l['id'] ?>">
                <?php if ($q_val): ?><input type="hidden" name="q" value="<?= htmlspecialchars($q_val) ?>"><?php endif; ?>
                <button type="submit" class="btn-add <?= $l['dans_collection'] ? 'in' : '' ?>">
                    <?= $l['dans_collection'] ? '✓ Collection' : '+ Ajouter' ?>
                </button>
            </form>
        </div>
    </div>
<?php }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ma Bibliothèque</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<style>
:root{--bg:#0f172a;--s1:#1e293b;--s2:#263348;--border:rgba(255,255,255,0.07);--text:#f1f5f9;--muted:#94a3b8;--gold:#f59e0b;--r:14px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}

/* HEADER */
header{text-align:center;padding:52px 20px 20px;}
.logo-row{display:inline-flex;align-items:center;gap:14px;margin-bottom:8px;}
.logo-icon{width:52px;height:52px;border-radius:14px;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:26px;}
header h1{font-family:'Playfair Display',serif;font-size:clamp(1.9rem,5vw,3rem);color:var(--text);}
header p{color:var(--muted);margin-top:5px;font-size:1rem;}

/* NAV */
.nav-wrap{border-bottom:1px solid var(--border);padding:0 16px;}
.nav{max-width:960px;margin:0 auto;display:flex;}
.nav a{display:inline-flex;align-items:center;gap:7px;padding:14px 24px;color:var(--muted);text-decoration:none;font-weight:500;font-size:0.95rem;border-bottom:2px solid transparent;transition:.2s;position:relative;bottom:-1px;}
.nav a:hover{color:var(--text);}
.nav a.active{color:var(--gold);border-bottom-color:var(--gold);}

/* MAIN */
main{max-width:960px;margin:36px auto;padding:0 16px 80px;}

/* SEARCH */
.search-wrap{position:relative;margin-bottom:40px;}
.search-wrap input{width:100%;padding:16px 52px 16px 20px;border-radius:var(--r);border:1px solid var(--border);background:var(--s1);color:var(--text);font-size:1rem;font-family:'DM Sans',sans-serif;outline:none;transition:.2s;}
.search-wrap input::placeholder{color:#475569;}
.search-wrap input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(245,158,11,0.12);}
.search-wrap button{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#475569;transition:.2s;padding:4px;}
.search-wrap button:hover{color:var(--gold);}

/* SEARCH RESULT BOX */
.result-box{background:var(--s1);border:1px solid rgba(245,158,11,0.28);border-radius:var(--r);padding:22px 24px;margin-bottom:36px;animation:fadeUp .3s ease;}
.result-box h4{font-size:0.72rem;text-transform:uppercase;letter-spacing:.1em;color:var(--gold);margin-bottom:16px;}
.error-box{background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.25);border-radius:var(--r);padding:16px 20px;color:#fca5a5;margin-bottom:36px;animation:fadeUp .3s ease;}

/* SECTION */
.section-label{font-family:'Playfair Display',serif;font-size:1.65rem;color:var(--gold);margin-bottom:20px;}

/* GRID */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;}
.book-card{background:var(--s1);border:1px solid var(--border);border-radius:var(--r);padding:22px 20px 18px;transition:.25s;animation:fadeUp .45s ease both;}
.book-card:hover{border-color:rgba(245,158,11,0.22);background:var(--s2);transform:translateY(-2px);}
.book-id{font-size:0.7rem;color:#475569;margin-bottom:7px;font-weight:500;}
.book-title{font-family:'Playfair Display',serif;font-size:1.08rem;color:var(--text);margin-bottom:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.book-author{color:var(--muted);font-size:0.87rem;margin-bottom:18px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.card-footer{display:flex;justify-content:space-between;align-items:center;gap:8px;}
.card-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.year{color:#475569;font-size:0.8rem;}

/* BTN ADD */
.btn-add{padding:7px 16px;border-radius:8px;border:none;cursor:pointer;font-weight:700;font-size:0.8rem;font-family:'DM Sans',sans-serif;transition:.2s;white-space:nowrap;background:rgba(245,158,11,0.18);color:var(--gold);}
.btn-add:hover{background:rgba(245,158,11,0.32);}
.btn-add.in{background:rgba(52,211,153,0.15);color:#34d399;}
.btn-add.in:hover{background:rgba(248,113,113,0.18);color:#f87171;}

/* ANIMATION */
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
.book-card:nth-child(1){animation-delay:.04s}.book-card:nth-child(2){animation-delay:.08s}
.book-card:nth-child(3){animation-delay:.12s}.book-card:nth-child(4){animation-delay:.16s}
.book-card:nth-child(5){animation-delay:.20s}.book-card:nth-child(6){animation-delay:.24s}
.book-card:nth-child(7){animation-delay:.28s}.book-card:nth-child(8){animation-delay:.32s}
.book-card:nth-child(9){animation-delay:.36s}.book-card:nth-child(10){animation-delay:.40s}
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
        <a href="index.php" class="active"> Accueil</a>
        <a href="collection.php">☰ Ma Collection</a>
    </nav>
</div>

<main>

    <!-- BARRE DE RECHERCHE -->
    <form method="GET" action="index.php">
        <div class="search-wrap">
            <input type="text" name="q"
                placeholder="Rechercher un livre, un auteur ou un ID..."
                value="<?= htmlspecialchars($q_val) ?>"
                autocomplete="off">
            <button type="submit">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
        </div>
    </form>
 
    <!-- RÉSULTAT RECHERCHE -->
    <?php if ($erreur): ?>
        <div class="error-box"> <?= $erreur ?></div>
    <?php elseif (!empty($resultats)): ?>
        <div class="result-box">
            <h4><?= count($resultats) ?> résultat(s) pour « <?= htmlspecialchars($q_val) ?> »</h4>
            <div class="grid">
                <?php foreach ($resultats as $l) card($l, $gc, $q_val); ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- LIVRES SUGGÉRÉS -->
    <h2 class="section-label">Livres suggérés</h2>
    <div class="grid">
        <?php while ($l = $livres->fetch_assoc()) card($l, $gc); ?>
    </div>

</main>
</body>
</html>
