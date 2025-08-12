<?php $pageTitle = 'Pricing'; include __DIR__ . '/includes/header.php'; ?>
<section class="page-hero" style="background-image: linear-gradient(180deg, rgba(2,6,23,0.6), rgba(2,6,23,0.6)), url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1920&auto=format&fit=crop');">
  <div class="page-hero-inner">
    <h2>Flexible plans for every creator</h2>
    <p>Choose the plan that fits your workflow. Cancel anytime.</p>
  </div>
</section>
<section class="pricing-grid">
  <div class="plan-card">
    <h3>Starter</h3>
    <p class="price"><span>$</span>9<span>/mo</span></p>
    <ul>
      <li>10 pack downloads / month</li>
      <li>Standard license</li>
      <li>Email support</li>
    </ul>
    <button class="btn btn-primary">Choose Starter</button>
  </div>
  <div class="plan-card popular">
    <div class="badge">Popular</div>
    <h3>Pro</h3>
    <p class="price"><span>$</span>19<span>/mo</span></p>
    <ul>
      <li>30 pack downloads / month</li>
      <li>Extended license</li>
      <li>Priority support</li>
    </ul>
    <button class="btn btn-secondary">Choose Pro</button>
  </div>
  <div class="plan-card">
    <h3>Studio</h3>
    <p class="price"><span>$</span>39<span>/mo</span></p>
    <ul>
      <li>Unlimited downloads</li>
      <li>Studio license</li>
      <li>Team collaboration</li>
    </ul>
    <button class="btn btn-primary">Choose Studio</button>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>