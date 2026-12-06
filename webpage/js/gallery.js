/* =========================================
   NEEDERS NEST - Public Gallery & Lightbox
   ========================================= */
(function () {
  const grid = document.getElementById('galleryGrid');
  const filtersEl = document.getElementById('galleryFilters');
  const emptyEl = document.getElementById('galleryEmpty');
  if (!grid || !filtersEl) return;

  const DEFAULT_CATEGORIES = [
    { id: 1, name: 'Achievements & Awards', slug: 'achievements-awards' },
    { id: 2, name: 'Educational Events', slug: 'educational-events' },
    { id: 3, name: 'Workshops & Seminars', slug: 'workshops-seminars' },
    { id: 4, name: 'Guest Lectures', slug: 'guest-lectures' },
    { id: 5, name: 'Institutional Visits', slug: 'institutional-visits' },
    { id: 6, name: 'Social Activities', slug: 'social-activities' },
    { id: 7, name: 'Personal Milestones', slug: 'personal-milestones' },
    { id: 8, name: 'Other Events', slug: 'other-events' }
  ];

  let activeCat = 'all';
  let allPhotos = [];
  let visiblePhotos = [];
  let currentIndex = 0;

  function esc(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
  }

  function renderFilters(categories) {
    filtersEl.innerHTML = `<button type="button" class="filter-btn ${activeCat === 'all' ? 'active' : ''}" data-gcat="all">All Photos</button>` +
      categories.map(c => `<button type="button" class="filter-btn ${activeCat === c.slug ? 'active' : ''}" data-gcat="${esc(c.slug)}">${esc(c.name)}</button>`).join('');

    filtersEl.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        activeCat = btn.dataset.gcat;
        filtersEl.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        renderPhotos();
      });
    });
  }

  function renderPhotos() {
    visiblePhotos = activeCat === 'all'
      ? allPhotos
      : allPhotos.filter(p => p.category_slug === activeCat);

    if (!visiblePhotos.length) {
      grid.innerHTML = '';
      if (emptyEl) emptyEl.style.display = 'block';
      return;
    }

    if (emptyEl) emptyEl.style.display = 'none';

    grid.innerHTML = visiblePhotos.map((p, idx) => {
      const imgSrc = p.image_path.startsWith('data:') || p.image_path.startsWith('http')
        ? p.image_path
        : `../${p.image_path}`;
      const metaParts = [];
      if (p.location) metaParts.push(`📍 ${esc(p.location)}`);
      if (p.event_date) metaParts.push(`🗓 ${esc(p.event_date)}`);

      return `
        <article class="gallery-photo-card" data-gidx="${idx}" style="animation-delay:${Math.min(idx * 60, 300)}ms" tabindex="0">
          <div class="gallery-photo-thumb">
            <img src="${esc(imgSrc)}" alt="${esc(p.title)}" loading="lazy">
            <span class="gallery-photo-cat">${esc(p.category_name || '')}</span>
          </div>
          <div class="gallery-photo-body">
            <h3 class="gallery-photo-title">${esc(p.title)}</h3>
            ${metaParts.length ? `<div class="gallery-photo-meta">${metaParts.join(' · ')}</div>` : ''}
            ${p.description ? `<p class="gallery-photo-desc">${esc(p.description)}</p>` : ''}
          </div>
        </article>
      `;
    }).join('');

    grid.querySelectorAll('.gallery-photo-card').forEach(card => {
      card.addEventListener('click', () => openLightbox(parseInt(card.dataset.gidx, 10)));
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openLightbox(parseInt(card.dataset.gidx, 10));
        }
      });
    });
  }

  // Lightbox Logic
  const lb = document.getElementById('galleryLightbox');
  const lbImg = document.getElementById('lbImg');
  const lbCat = document.getElementById('lbCategory');
  const lbLoc = document.getElementById('lbLocation');
  const lbDate = document.getElementById('lbDate');
  const lbTitle = document.getElementById('lbTitle');
  const lbDesc = document.getElementById('lbDesc');
  const lbClose = document.getElementById('lbClose');
  const lbPrev = document.getElementById('lbPrev');
  const lbNext = document.getElementById('lbNext');

  function updateLightboxContent() {
    const p = visiblePhotos[currentIndex];
    if (!p || !lb) return;
    const imgSrc = p.image_path.startsWith('data:') || p.image_path.startsWith('http')
      ? p.image_path
      : `../${p.image_path}`;
    lbImg.src = imgSrc;
    lbImg.alt = p.title || '';
    lbCat.textContent = p.category_name || '';
    lbLoc.textContent = p.location ? `📍 ${p.location}` : '';
    lbDate.textContent = p.event_date ? `🗓 ${p.event_date}` : '';
    lbTitle.textContent = p.title || '';
    lbDesc.textContent = p.description || '';

    const showNav = visiblePhotos.length > 1;
    if (lbPrev) lbPrev.style.display = showNav ? 'flex' : 'none';
    if (lbNext) lbNext.style.display = showNav ? 'flex' : 'none';
  }

  function openLightbox(idx) {
    if (!visiblePhotos[idx] || !lb) return;
    currentIndex = idx;
    updateLightboxContent();
    document.body.style.overflow = 'hidden';
    lb.classList.add('open');
    setTimeout(() => lbClose?.focus(), 60);
  }

  function closeLightbox() {
    lb?.classList.remove('open');
    document.body.style.overflow = '';
  }

  lbClose?.addEventListener('click', closeLightbox);
  lbPrev?.addEventListener('click', (e) => {
    e.stopPropagation();
    currentIndex = (currentIndex - 1 + visiblePhotos.length) % visiblePhotos.length;
    updateLightboxContent();
  });
  lbNext?.addEventListener('click', (e) => {
    e.stopPropagation();
    currentIndex = (currentIndex + 1) % visiblePhotos.length;
    updateLightboxContent();
  });
  lb?.addEventListener('click', (e) => {
    if (e.target === lb) closeLightbox();
  });
  document.addEventListener('keydown', (e) => {
    if (!lb?.classList.contains('open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') {
      currentIndex = (currentIndex - 1 + visiblePhotos.length) % visiblePhotos.length;
      updateLightboxContent();
    }
    if (e.key === 'ArrowRight') {
      currentIndex = (currentIndex + 1) % visiblePhotos.length;
      updateLightboxContent();
    }
  });

  async function initGallery() {
    const isHttp = window.location.protocol === 'http:' || window.location.protocol === 'https:';
    if (isHttp) {
      try {
        const res = await fetch('../api/gallery/list.php', { credentials: 'same-origin' });
        const data = await res.json();
        if (res.ok && data.ok) {
          renderFilters(data.categories || DEFAULT_CATEGORIES);
          allPhotos = data.photos || [];
          renderPhotos();
          return;
        }
      } catch (_) {}
    }

    // Offline/local fallback (empty by default until admin uploads)
    const cats = JSON.parse(localStorage.getItem('nn_gallery_cats_v1') || 'null') || DEFAULT_CATEGORIES;
    const saved = JSON.parse(localStorage.getItem('nn_gallery_photos_v1') || '[]');
    renderFilters(cats);
    allPhotos = saved.filter(p => p.visibility_status === 'published');
    renderPhotos();
  }

  initGallery();
})();
