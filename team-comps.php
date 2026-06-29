<?php
$pageTitle = "Team Comps";
include 'includes/header.php';
?>

<h1 class="mb-2">Team Compositions by Map</h1>
<p class="text-secondary mb-5">The best agent lineups for three of Valorant's most popular competitive maps.</p>

<?php
$comps = [
    [
        'map' => 'Ascent',
        'map_desc' => 'A wide-open Italian map where mid control decides the round.',
        'agents' => [
            ['name' => 'Jett',      'role' => 'Duelist',    'color' => '#ff4655'],
            ['name' => 'Sova',      'role' => 'Initiator',  'color' => '#4fc3f7'],
            ['name' => 'Omen',      'role' => 'Controller', 'color' => '#a855f7'],
            ['name' => 'Killjoy',   'role' => 'Sentinel',   'color' => '#4caf50'],
            ['name' => 'KAY/O',     'role' => 'Initiator',  'color' => '#4fc3f7'],
        ],
    ],
    [
        'map' => 'Bind',
        'map_desc' => 'A two-site map with one-way teleporters that make flanks a constant threat.',
        'agents' => [
            ['name' => 'Raze',      'role' => 'Duelist',    'color' => '#ff4655'],
            ['name' => 'Skye',      'role' => 'Initiator',  'color' => '#4fc3f7'],
            ['name' => 'Viper',     'role' => 'Controller', 'color' => '#a855f7'],
            ['name' => 'Cypher',    'role' => 'Sentinel',   'color' => '#4caf50'],
            ['name' => 'Breach',    'role' => 'Initiator',  'color' => '#4fc3f7'],
        ],
    ],
    [
        'map' => 'Haven',
        'map_desc' => 'The only map with three bomb sites, giving attackers a numbers advantage.',
        'agents' => [
            ['name' => 'Reyna',     'role' => 'Duelist',    'color' => '#ff4655'],
            ['name' => 'Fade',      'role' => 'Initiator',  'color' => '#4fc3f7'],
            ['name' => 'Brimstone', 'role' => 'Controller', 'color' => '#a855f7'],
            ['name' => 'Chamber',   'role' => 'Sentinel',   'color' => '#4caf50'],
            ['name' => 'Gekko',     'role' => 'Initiator',  'color' => '#4fc3f7'],
        ],
    ],
];

foreach ($comps as $comp): ?>

<div class="card mb-5" style="border-color:#2a2a4a;">
    <div class="card-header py-3" style="background:#1a1a2e; border-bottom:2px solid #ff4655;">
        <h2 class="mb-1 card-title"><?= htmlspecialchars($comp['map']) ?></h2>
        <p class="text-secondary mb-0 small"><?= htmlspecialchars($comp['map_desc']) ?></p>
    </div>
    <div class="card-body p-4">
        <div class="d-flex flex-wrap gap-3">
            <?php foreach ($comp['agents'] as $agent): ?>
            <div class="text-center p-3 rounded" style="background:#0f1923; border:1px solid <?= $agent['color'] ?>; min-width:100px;">
                <div class="fw-bold mb-1" style="color:<?= $agent['color'] ?>"><?= htmlspecialchars($agent['name']) ?></div>
                <div class="small" style="color:#aaa;"><?= htmlspecialchars($agent['role']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>