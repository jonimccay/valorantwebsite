<?php
$pageTitle = "Home";
include 'includes/header.php';
?>

<div class="hero position-relative overflow-hidden mb-5">
    <div class="hero-bg-text">VALORANT</div>
    <div class="position-relative z-1 text-center py-5">
        <p class="text-uppercase letter-spacing text-danger mb-2" style="letter-spacing:6px; font-size:0.85rem;">Your Complete</p>
        <h1 class="display-2 fw-black mb-3" style="font-weight:900; text-shadow: 0 0 40px rgba(255,70,85,0.5);">
            VALORANT<br><span style="color:white;">STRATEGY GUIDE</span>
        </h1>
        <p class="lead text-secondary mb-4">Master every Agent. Know every Map. Run the perfect Team Comp.</p>
        <a href="agents.php" class="btn btn-danger btn-lg me-2 px-4">Browse Agents</a>
        <a href="maps.php" class="btn btn-outline-danger btn-lg px-4">Explore Maps</a>
    </div>
</div>

<div class="row align-items-center mb-5 py-3" style="border-bottom:1px solid #2a2a4a;">
    <div class="col-md-7">
        <h2 class="mb-3">What is Valorant?</h2>
        <p>Valorant is a free-to-play 5v5 tactical shooter developed by Riot Games. Two teams of five compete — one attacks, one defends — across multiple rounds. The attacking team tries to plant a device called the Spike on a designated site, while defenders try to stop them or defuse it.</p>
        <p>What makes Valorant unique is its blend of precise gunplay with character-based abilities. Each player picks an agent with a unique set of skills that can change the course of a round — from blinding enemies to walling off sections of the map.</p>
    </div>
    <div class="col-md-5 text-center">
        <div class="stat-grid">
            <div class="stat-box"><span class="stat-num">25+</span><span class="stat-label">Agents</span></div>
            <div class="stat-box"><span class="stat-num">12+</span><span class="stat-label">Maps</span></div>
            <div class="stat-box"><span class="stat-num">4</span><span class="stat-label">Roles</span></div>
            <div class="stat-box"><span class="stat-num">5v5</span><span class="stat-label">Format</span></div>
        </div>
    </div>
</div>

<h2 class="mb-4 text-center">Agent Roles</h2>
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card role-card h-100 p-3 text-center" style="border-color:#ff4655;">
            <div class="role-icon mb-2">⚔️</div>
            <h4 style="color:#ff4655;">Duelist</h4>
            <p class="small text-secondary">Self-sufficient fraggers who lead the charge and create space for the team.</p>
            <p class="small mb-0"><strong>Examples:</strong> Jett, Reyna, Neon, Raze</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card role-card h-100 p-3 text-center" style="border-color:#4fc3f7;">
            <div class="role-icon mb-2">🔍</div>
            <h4 style="color:#4fc3f7;">Initiator</h4>
            <p class="small text-secondary">Challenge enemy angles and set up their team to push into a site with flashes and recon tools.</p>
            <p class="small mb-0"><strong>Examples:</strong> Sova, KAY/O, Fade, Skye</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card role-card h-100 p-3 text-center" style="border-color:#a855f7;">
            <div class="role-icon mb-2">💨</div>
            <h4 style="color:#a855f7;">Controller</h4>
            <p class="small text-secondary">Slice up dangerous areas of the map with smokes.</p>
            <p class="small mb-0"><strong>Examples:</strong> Brimstone, Omen, Viper, Astra</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card role-card h-100 p-3 text-center" style="border-color:#4caf50;">
            <div class="role-icon mb-2">🛡️</div>
            <h4 style="color:#4caf50;">Sentinel</h4>
            <p class="small text-secondary">Defensive experts who lock down areas and watch flanks.</p>
            <p class="small mb-0"><strong>Examples:</strong> Killjoy, Cypher, Sage, Chamber</p>
        </div>
    </div>
</div>

<h2 class="text-center mb-4">Explore the Guide</h2>
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card h-100 p-4 text-center">
            <div style="font-size:2.5rem; margin-bottom:12px;">🧬</div>
            <h3 class="card-title">Agents</h3>
            <p class="text-secondary">Browse every playable agent and filter by role.</p>
            <a href="agents.php" class="btn btn-danger mt-auto">View Agents</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 p-4 text-center">
            <div style="font-size:2.5rem; margin-bottom:12px;">🗺️</div>
            <h3 class="card-title">Maps</h3>
            <p class="text-secondary">Explore every active map in the competitive pool.</p>
            <a href="maps.php" class="btn btn-danger mt-auto">View Maps</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 p-4 text-center">
            <div style="font-size:2.5rem; margin-bottom:12px;">🏆</div>
            <h3 class="card-title">Team Comps</h3>
            <p class="text-secondary">See the best agent lineups for the most popular maps.</p>
            <a href="team-comps.php" class="btn btn-danger mt-auto">View Comps</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 p-4 text-center">
            <div style="font-size:2.5rem; margin-bottom:12px;">🎯</div>
            <h3 class="card-title">Pro Tips</h3>
            <p class="text-secondary">Essential tips for new and returning players.</p>
            <a href="tips.php" class="btn btn-danger mt-auto">View Tips</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>