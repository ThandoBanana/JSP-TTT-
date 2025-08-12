(function(){
  const cartKey = 'sc_cart';
  const countEl = document.getElementById('cartCount');
  const getCart = () => {
    try { return JSON.parse(localStorage.getItem(cartKey) || '[]'); } catch { return []; }
  };
  const setCart = (items) => {
    localStorage.setItem(cartKey, JSON.stringify(items));
    if (countEl) countEl.textContent = String(items.length);
  };
  setCart(getCart());

  document.addEventListener('click', (e) => {
    const target = e.target;

    if (target.closest('.add-to-cart')){
      const btn = target.closest('.add-to-cart');
      const packId = btn.getAttribute('data-pack-id');
      const cart = getCart();
      if (!cart.includes(packId)) cart.push(packId);
      setCart(cart);
      btn.textContent = 'Added to Cart';
    }

    if (target.closest('.preview-btn')){
      const btn = target.closest('.preview-btn');
      const src = btn.getAttribute('data-audio');
      const audio = new Audio(src);
      audio.play().catch(()=>{});
      btn.textContent = 'Playing...';
      audio.addEventListener('ended', ()=>{ btn.textContent = 'Preview'; });
    }

    if (target.closest('.media-play')){
      const card = target.closest('.pack-card');
      const video = card.querySelector('video');
      if (video.paused){ video.play(); target.textContent = '❚❚'; }
      else { video.pause(); target.textContent = '▶'; }
    }

    if (target.closest('.chip')){
      const chip = target.closest('.chip');
      const selected = chip.getAttribute('data-category');
      document.querySelectorAll('.chip').forEach(c=>c.classList.remove('active'));
      chip.classList.add('active');
      filterCatalog({category:selected});
    }

    if (target.id === 'clearFilters'){
      const input = document.getElementById('searchInput');
      if (input) input.value='';
      document.querySelectorAll('.chip').forEach(c=>c.classList.remove('active'));
      filterCatalog({category:null, query:''});
    }

    if (target.closest('.carousel-prev') || target.closest('.carousel-next')){
      const isPrev = !!target.closest('.carousel-prev');
      const section = target.closest('.category-section');
      const carousel = section.querySelector('.carousel');
      const delta = isPrev ? -1 : 1;
      const scrollBy = (carousel.clientWidth * 0.9) * delta;
      carousel.scrollBy({left: scrollBy, behavior:'smooth'});
    }
  });

  const searchInput = document.getElementById('searchInput');
  if (searchInput){
    searchInput.addEventListener('input', (e)=>{
      filterCatalog({query: e.target.value});
    });
  }

  function filterCatalog({category=null, query=null}={}){
    const q = (query ?? document.getElementById('searchInput')?.value || '').toLowerCase();
    const cat = category || document.querySelector('.chip.active')?.getAttribute('data-category') || null;
    document.querySelectorAll('.category-section').forEach(section => {
      const sectionCat = section.getAttribute('data-category');
      let visibleInSection = 0;
      section.querySelectorAll('.pack-card').forEach(card => {
        const title = (card.getAttribute('data-title')||'').toLowerCase();
        const packCat = card.getAttribute('data-category');
        const matchQuery = !q || title.includes(q);
        const matchCat = !cat || packCat === cat;
        const visible = matchQuery && matchCat;
        card.style.display = visible ? '' : 'none';
        if (visible) visibleInSection++;
      });
      section.style.display = visibleInSection ? '' : 'none';
    });
  }
})();