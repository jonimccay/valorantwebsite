<?php
$pageTitle = "Agents";
include 'includes/header.php';
require_once 'config.php';

$data = api_get('/agents?isPlayableCharacter=true');
$agents = $data['data'] ?? [];
?>

<h1 class="mb-4">Agents</h1>

<div class="mb-4">
    <button class="btn btn-outline-danger btn-sm me-2 filter-btn active" data-role="All">All</button>
    <button class="btn btn-outline-danger btn-sm me-2 filter-btn" data-role="Duelist">Duelist</button>
    <button class="btn btn-outline-danger btn-sm me-2 filter-btn" data-role="Initiator">Initiator</button>
    <button class="btn btn-outline-danger btn-sm me-2 filter-btn" data-role="Controller">Controller</button>
    <button class="btn btn-outline-danger btn-sm me-2 filter-btn" data-role="Sentinel">Sentinel</button>
</div>

<div class="row g-4" id="agentGrid">
<?php foreach ($agents as $agent): ?>
    <?php $role = $agent['role']['displayName'] ?? 'Unknown'; ?>
    <div class="col-6 col-md-3 agent-card" data-role="<?= htmlspecialchars($role) ?>">
            <div class="card h-100 text-center p-3">
                <img src="<?= htmlspecialchars($agent['displayIcon'] ?? '') ?>" 
                     alt="<?= htmlspecialchars($agent['displayName']) ?>"
                     class="img-fluid mx-auto mb-2" style="max-height:120px;">
                <h5 class="card-title"><?= htmlspecialchars($agent['displayName']) ?></h5>
                <span class="badge-role"><?= htmlspecialchars($role) ?></span>
            </div>
    </div>
<?php endforeach; ?>
</div>

<script>

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const role = this.dataset.role;
        document.querySelectorAll('.agent-card').forEach(card => {
            card.style.display = (role === 'All' || card.dataset.role === role) ? '' : 'none';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>