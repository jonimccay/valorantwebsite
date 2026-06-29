<?php
$pageTitle = "Maps";
include 'includes/header.php';
require_once 'config.php';

$data = api_get('/maps');
$all_maps = $data['data'] ?? [];

$active_map_names = [
    'Abyss', 'Ascent', 'Bind', 'Haven',
    'Icebox', 'Lotus', 'Pearl', 'Split', 'Sunset'
];

$maps = array_filter($all_maps, function($m) use ($active_map_names) {
    return in_array($m['displayName'], $active_map_names) && !empty($m['splash']);
});
?>

<h1 class="mb-2">Maps</h1>

<div class="row g-4">
<?php foreach ($maps as $map): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <!-- Splash image -->
            <img src="<?= htmlspecialchars($map['splash']) ?>"
                 class="card-img-top" alt="<?= htmlspecialchars($map['displayName']) ?>"
                 style="height:180px; object-fit:cover;">
            <div class="card-body text-center">
                <h4 class="card-title"><?= htmlspecialchars($map['displayName']) ?></h4>
                <?php if (!empty($map['coordinates'])): ?>
                    <p class="small text-secondary mb-3">📍 <?= htmlspecialchars($map['coordinates']) ?></p>
                <?php endif; ?>
                <!-- Minimap -->
                <?php if (!empty($map['displayIcon'])): ?>
                    <img src="<?= htmlspecialchars($map['displayIcon']) ?>"
                         alt="<?= htmlspecialchars($map['displayName']) ?> minimap"
                         style="max-height:130px; opacity:0.9;">
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>