<?php $pageTitle = 'Browse'; include __DIR__ . '/includes/header.php'; ?>
<section class="page-hero" style="background-image: linear-gradient(180deg, rgba(2,6,23,0.6), rgba(2,6,23,0.6)), url('https://images.unsplash.com/photo-1513863321015-1078f64d0d16?q=80&w=1920&auto=format&fit=crop');">
  <div class="page-hero-inner">
    <h2>Browse Sound Packs</h2>
    <div class="category-buttons">
      <?php foreach ($categories as $cat): ?>
        <button class="chip" data-category="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></button>
      <?php endforeach; ?>
    </div>
    <div class="search-filter">
      <input id="searchInput" type="text" placeholder="Search packs..." />
      <button id="clearFilters" class="btn btn-ghost">Clear</button>
    </div>
  </div>
</section>

<section class="catalog" id="catalog">
  <?php foreach ($categories as $cat): ?>
    <div class="category-section" data-category="<?php echo htmlspecialchars($cat); ?>">
      <div class="section-header">
        <h3><?php echo htmlspecialchars($cat); ?></h3>
        <div class="carousel-controls">
          <button class="carousel-prev" aria-label="Previous">‹</button>
          <button class="carousel-next" aria-label="Next">›</button>
        </div>
      </div>
      <div class="carousel" role="region" aria-label="<?php echo htmlspecialchars($cat); ?> packs">
        <?php foreach ($soundPacks as $pack): if ($pack['category'] !== $cat) continue; ?>
          <article class="pack-card" data-pack-id="<?php echo $pack['id']; ?>" data-title="<?php echo htmlspecialchars($pack['title']); ?>" data-category="<?php echo htmlspecialchars($pack['category']); ?>">
            <div class="pack-media">
              <video src="<?php echo htmlspecialchars($pack['coverVideoUrl']); ?>" muted loop playsinline></video>
              <button class="media-play" aria-label="Play preview video">▶</button>
            </div>
            <div class="pack-info">
              <h4><?php echo htmlspecialchars($pack['title']); ?></h4>
              <p class="pack-meta">Category: <?php echo htmlspecialchars($pack['category']); ?> · $<?php echo number_format($pack['price'], 2); ?></p>
              <div class="sounds-list">
                <?php foreach ($pack['sounds'] as $idx => $soundName): ?>
                  <div class="sound-row <?php echo $idx===0 ? 'previewable' : 'locked'; ?>">
                    <span><?php echo htmlspecialchars($soundName); ?></span>
                    <?php if ($idx===0): ?>
                      <button class="btn btn-sm btn-primary preview-btn" data-audio="<?php echo htmlspecialchars($pack['previewAudioUrl']); ?>">Preview</button>
                    <?php else: ?>
                      <span class="lock">🔒</span>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
              <div class="pack-actions">
                <button class="btn btn-secondary add-to-cart" data-pack-id="<?php echo $pack['id']; ?>">Add to Cart - $<?php echo number_format($pack['price'], 2); ?></button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>