<?php
$pageTitle = "Pro Tips";
include 'includes/header.php';
?>

<h1 class="mb-2">Pro Tips</h1>
<p class="text-secondary mb-5">Essential knowledge for climbing ranks.</p>

<?php
$tips = [
    [
        'icon' => '💰',
        'title' => 'Economy Management',
        'color' => '#f59e0b',
        'tips' => [
            'Full buy means Vandal or Phantom, full armor, and at least one ability. Anything less is a half-buy.',
            'After winning a round, check your team\'s economy before spending everything — a coordinated save is often smarter.',
            'Light shield (25 armor) is almost always worth buying even on eco rounds.',
        ]
    ],
    [
        'icon' => '🎯',
        'title' => 'Crosshair Placement',
        'color' => '#ff4655',
        'tips' => [
            'Always keep your crosshair at head height — never let it drop to the floor between fights.',
            'Pre-aim corners before you reach them. Your crosshair should be where an enemy head would be.',
            'Never spray at long range. Tap or burst fire to keep bullets on target.',
        ]
    ],
    [
        'icon' => '🧠',
        'title' => 'Game Sense',
        'color' => '#a855f7',
        'tips' => [
            'Track ability usage — if Sova used his drone early, the team is flying blind. Push then.',
            'Default rounds are for gathering information and forcing the enemy to show themselves.',
            'When your Spike is planted, play for the defuse not the kill — let them come to you.',
        ]
    ],
    [
        'icon' => '🤝',
        'title' => 'Team Play',
        'color' => '#4caf50',
        'tips' => [
            'Trade kills — if your teammate pushes and dies, immediately push to take down whoever killed them.',
            'Stack with your team for executes. Solo pushing a site 1v5 almost never works.',
            'Keep communication positive. Tilted teammates play worse — a calm team outperforms a toxic one every time.',
        ]
    ],
];
?>

<div class="row g-4">
<?php foreach ($tips as $section): ?>
    <div class="col-md-6">
        <div class="card h-100 p-4" style="border-color: <?= $section['color'] ?>;">
            <div class="d-flex align-items-center mb-3">
                <span style="font-size:2rem; margin-right:12px;"><?= $section['icon'] ?></span>
                <h3 class="card-title mb-0" style="color:<?= $section['color'] ?>"><?= htmlspecialchars($section['title']) ?></h3>
            </div>
            <ul class="list-unstyled mb-0">
                <?php foreach ($section['tips'] as $tip): ?>
                <li class="mb-3 d-flex" style="gap:10px;">
                    <span style="color:<?= $section['color'] ?>; margin-top:2px; flex-shrink:0;">▸</span>
                    <span class="small"><?= htmlspecialchars($tip) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>