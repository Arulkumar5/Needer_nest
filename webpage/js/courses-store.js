/* =========================================
   NEEDERS NEST - Shared Course Data & Category Filtering
   ========================================= */
(function () {
  const STORAGE_KEY = 'nn_courses_v1';

  const DEFAULT_COURSES = [
    {
      id: 1,
      detailId: 1,
      title: 'Web Development Basics',
      topic: 'Technology',
      audience: ['school', 'college', 'adults'],
      level: 'Beginner',
      type: 'free',
      price: 'FREE',
      oldPrice: '',
      duration: '8 Weeks',
      students: '2.4k students',
      badge: '🔥 Popular',
      badgeClass: 'badge-popular',
      image: 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=600&q=80',
      desc: 'Learn HTML, CSS, and JavaScript from scratch. Build real websites and launch your tech career.',
      available: true
    },
    {
      id: 2,
      detailId: 2,
      title: 'Python Programming',
      topic: 'Programming',
      audience: ['school', 'college', 'adults'],
      level: 'Intermediate',
      type: 'paid',
      price: '₹999',
      oldPrice: '₹2,499',
      duration: '10 Weeks',
      students: '1.8k students',
      badge: 'Paid',
      badgeClass: 'badge-paid',
      image: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=600&q=80',
      desc: 'Master Python from basics to advanced. Build projects, automation scripts, and data tools.',
      available: true
    },
    {
      id: 3,
      detailId: 3,
      title: 'Communication Skills',
      topic: 'Soft Skills',
      audience: ['school', 'college', 'adults'],
      level: 'Beginner',
      type: 'free',
      price: 'FREE',
      oldPrice: '',
      duration: '4 Weeks',
      students: '3.1k students',
      badge: 'Free',
      badgeClass: 'badge-free',
      image: 'https://images.unsplash.com/photo-1560439514-4e9645039924?w=600&q=80',
      desc: 'Develop powerful speaking, listening, and writing abilities for professional success.',
      available: true
    },
    {
      id: 4,
      detailId: 4,
      title: 'English Speaking',
      topic: 'Language',
      audience: ['school', 'college', 'adults'],
      level: 'Beginner',
      type: 'free',
      price: 'FREE',
      oldPrice: '',
      duration: '6 Weeks',
      students: '4.2k students',
      badge: 'Free',
      badgeClass: 'badge-free',
      image: 'https://images.unsplash.com/photo-1543269865-cbf427effbad?w=600&q=80',
      desc: 'Build confidence in English through real conversations, grammar tips, and vocabulary exercises.',
      available: true
    },
    {
      id: 5,
      detailId: 7,
      title: 'Graphic Design',
      topic: 'Design',
      audience: ['college', 'adults'],
      level: 'Beginner',
      type: 'paid',
      price: '₹799',
      oldPrice: '₹1,999',
      duration: '8 Weeks',
      students: '1.3k students',
      badge: 'Paid',
      badgeClass: 'badge-paid',
      image: 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=600&q=80',
      desc: 'Learn Canva, Photoshop, and design principles to create stunning visuals for brands.',
      available: true
    },
    {
      id: 6,
      detailId: 6,
      title: 'Career Guidance',
      topic: 'Career',
      audience: ['school', 'college'],
      level: 'Beginner',
      type: 'free',
      price: 'FREE',
      oldPrice: '',
      duration: '2 Weeks',
      students: '2.9k students',
      badge: 'Free',
      badgeClass: 'badge-free',
      image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
      desc: 'Discover your strengths, choose the right career path, and create a roadmap for success.',
      available: true
    },
    {
      id: 7,
      detailId: 8,
      title: 'Interview Preparation',
      topic: 'Career',
      audience: ['college', 'adults'],
      level: 'Intermediate',
      type: 'paid',
      price: '₹499',
      oldPrice: '₹1,499',
      duration: '3 Weeks',
      students: '2.1k students',
      badge: 'Paid',
      badgeClass: 'badge-paid',
      image: 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=600&q=80',
      desc: 'Master interview techniques, HR rounds, group discussions, and body language for success.',
      available: true
    },
    {
      id: 8,
      detailId: 5,
      title: 'Computer Fundamentals',
      topic: 'Technology',
      audience: ['school', 'adults'],
      level: 'Beginner',
      type: 'free',
      price: 'FREE',
      oldPrice: '',
      duration: '3 Weeks',
      students: '5.1k students',
      badge: 'Free',
      badgeClass: 'badge-free',
      image: 'https://images.unsplash.com/photo-1587620962725-abab19836f17?w=600&q=80',
      desc: 'From typing to MS Office — master the basics every modern professional needs to know.',
      available: true
    }
  ];

  const AUDIENCE_LABELS = {
    all: 'All Courses',
    school: 'School Students',
    college: 'College Students',
    adults: 'Adults'
  };

  function getCourses() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        const parsed = JSON.parse(saved);
        if (Array.isArray(parsed) && parsed.length > 0) return parsed;
      }
    } catch (_) {}
    return DEFAULT_COURSES.map(c => ({ ...c, audience: [...c.audience] }));
  }

  function saveCourses(courses) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(courses));
    } catch (_) {}
  }

  window.NNCoursesStore = {
    getCourses,
    saveCourses,
    AUDIENCE_LABELS,
    DEFAULT_COURSES
  };

  /* =========================================
     COURSES PAGE: Category, Search, Type & Level Filtering
     ========================================= */
  const coursesGrid = document.getElementById('coursesGrid');
  if (coursesGrid) {
    const catTabs = document.querySelectorAll('.cat-filter-card[data-audience]');
    const typeBtns = document.querySelectorAll('.filter-btn[data-type]');
    const levelSelect = document.getElementById('levelFilter');
    const searchInput = document.getElementById('courseSearch');
    const searchBtn = document.getElementById('courseSearchBtn');
    const emptyEl = document.getElementById('coursesEmpty');
    const countEl = document.getElementById('coursesCount');
    const resetBtn = document.getElementById('resetFiltersBtn');

    const params = new URLSearchParams(window.location.search);
    const urlCat = params.get('cat');
    const urlFilter = params.get('filter');

    let state = {
      audience: ['school', 'college', 'adults'].includes(urlCat) ? urlCat : 'all',
      type: ['free', 'paid'].includes(urlFilter) ? urlFilter : 'all',
      level: 'all',
      query: ''
    };

    function syncActiveUI() {
      catTabs.forEach(card => {
        card.classList.toggle('active', card.dataset.audience === state.audience);
      });
      typeBtns.forEach(btn => {
        btn.classList.toggle('active', btn.dataset.type === state.type);
      });
      if (levelSelect) levelSelect.value = state.level;
    }

    async function renderCourses() {
      let filtered = [];
      const isHttp = window.location.protocol === 'http:' || window.location.protocol === 'https:';

      if (isHttp) {
        try {
          const qs = new URLSearchParams({
            cat: state.audience,
            type: state.type,
            level: state.level,
            q: state.query.trim()
          });
          const res = await fetch(`../api/courses/list.php?${qs.toString()}`, { credentials: 'same-origin' });
          const data = await res.json();
          if (res.ok && data.ok && Array.isArray(data.courses)) {
            filtered = data.courses;
          } else {
            throw new Error('Fallback to local store');
          }
        } catch (_) {
          filtered = filterLocalCourses();
        }
      } else {
        filtered = filterLocalCourses();
      }

      renderCourseCards(filtered);
    }

    function filterLocalCourses() {
      const allCourses = getCourses().filter(c => c.available !== false);
      return allCourses.filter(c => {
        const matchAudience = state.audience === 'all' || (Array.isArray(c.audience) && c.audience.includes(state.audience));
        const matchType = state.type === 'all' || c.type === state.type;
        const matchLevel = state.level === 'all' || c.level === state.level;
        const q = state.query.toLowerCase().trim();
        const matchQuery = !q ||
          c.title.toLowerCase().includes(q) ||
          c.desc.toLowerCase().includes(q) ||
          c.topic.toLowerCase().includes(q);
        return matchAudience && matchType && matchLevel && matchQuery;
      });
    }

    function renderCourseCards(filtered) {

      if (countEl) {
        const label = AUDIENCE_LABELS[state.audience] || 'All Courses';
        countEl.textContent = `Showing ${filtered.length} ${filtered.length === 1 ? 'course' : 'courses'} in ${label}`;
      }

      if (filtered.length === 0) {
        coursesGrid.innerHTML = '';
        if (emptyEl) emptyEl.style.display = 'block';
        return;
      }

      if (emptyEl) emptyEl.style.display = 'none';

      coursesGrid.innerHTML = filtered.map((c, idx) => {
        const catParam = state.audience !== 'all' ? state.audience : (c.audience[0] || '');
        const regUrl = `registration.html?course=${encodeURIComponent(c.title)}${catParam ? '&cat=' + encodeURIComponent(catParam) : ''}`;
        const detailUrl = `course-detail.html?id=${c.detailId || c.id}`;
        const badgeClass = c.type === 'free' ? (c.badgeClass || 'badge-free') : 'badge-paid';
        const badgeText = c.type === 'free' ? (c.badge || 'Free') : 'Paid';
        const priceHtml = c.type === 'free'
          ? '<div class="course-price free">FREE</div>'
          : `<div class="course-price">${c.price || 'Paid'}${c.oldPrice ? ` <del>${c.oldPrice}</del>` : ''}</div>`;
        const durationHtml = c.duration ? `<span>⏱ ${c.duration}</span>` : '';
        const audBadges = (c.audience || []).map(a => `<span class="aud-pill">${AUDIENCE_LABELS[a] || a}</span>`).join('');

        return `
          <div class="course-card course-fade-in" style="animation-delay:${Math.min(idx * 55, 280)}ms">
            <div class="course-img">
              <img src="${c.image}" alt="${c.title}">
              <span class="course-badge ${badgeClass}">${badgeText}</span>
            </div>
            <div class="course-body">
              <div class="course-category">${c.topic}</div>
              <h3 class="course-title">${c.title}</h3>
              <p class="course-desc">${c.desc}</p>
              <div class="course-aud-pills">${audBadges}</div>
              <div class="course-meta">
                ${durationHtml}
                <span>📶 ${c.level}</span>
              </div>
            </div>
            <div class="course-footer" style="flex-wrap:wrap;gap:10px;">
              ${priceHtml}
              <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="${detailUrl}" class="btn btn-outline-green btn-sm">View Details</a>
                <a href="${regUrl}" class="btn btn-primary btn-sm">Register <span class="btn-arrow">→</span></a>
              </div>
            </div>
          </div>
        `;
      }).join('');
    }

    catTabs.forEach(card => {
      card.addEventListener('click', () => {
        const selected = window.getSelection ? window.getSelection().toString().trim() : '';
        if (selected.length > 0) return;
        state.audience = card.dataset.audience;
        syncActiveUI();
        renderCourses();
      });
    });

    typeBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        state.type = btn.dataset.type;
        syncActiveUI();
        renderCourses();
      });
    });

    levelSelect?.addEventListener('change', () => {
      state.level = levelSelect.value;
      renderCourses();
    });

    searchInput?.addEventListener('input', () => {
      state.query = searchInput.value;
      renderCourses();
    });

    searchBtn?.addEventListener('click', () => {
      state.query = searchInput?.value || '';
      renderCourses();
    });

    resetBtn?.addEventListener('click', () => {
      state = { audience: 'all', type: 'all', level: 'all', query: '' };
      if (searchInput) searchInput.value = '';
      syncActiveUI();
      renderCourses();
    });

    syncActiveUI();
    renderCourses();

    /* =========================================
       SECTOR CATEGORY EXPLORER (Hover & Click Animation)
       ========================================= */
    const sectorExplorer = document.getElementById('sectorExplorer');
    if (sectorExplorer) {
      const sectorItems = sectorExplorer.querySelectorAll('.sector-item');
      const sectorTitle = document.getElementById('sectorPanelTitle');
      const sectorCount = document.getElementById('sectorPanelCount');
      const sectorGrid = document.getElementById('sectorCardsGrid');
      const sectorViewAllBtn = document.getElementById('sectorViewAllBtn');
      let cachedSectorCourses = null;

      async function getSectorCoursePool() {
        if (cachedSectorCourses) return cachedSectorCourses;
        const isHttp = window.location.protocol === 'http:' || window.location.protocol === 'https:';
        if (isHttp) {
          try {
            const res = await fetch('../api/courses/list.php', { credentials: 'same-origin' });
            const data = await res.json();
            if (res.ok && data.ok && Array.isArray(data.courses)) {
              cachedSectorCourses = data.courses;
              return cachedSectorCourses;
            }
          } catch (_) {}
        }
        cachedSectorCourses = getCourses().filter(c => c.available !== false);
        return cachedSectorCourses;
      }

      async function activateSector(btn, syncMainGrid) {
        sectorItems.forEach(item => item.classList.remove('active'));
        btn.classList.add('active');

        const kind = btn.dataset.sectorKind;
        const val = btn.dataset.sectorVal;
        const label = btn.dataset.sectorLabel || val;
        if (sectorTitle) sectorTitle.textContent = label;

        const pool = await getSectorCoursePool();
        const matches = pool.filter(c => {
          if (kind === 'audience') {
            return val === 'all' || (Array.isArray(c.audience) && c.audience.includes(val));
          }
          return c.topic === val;
        });

        if (sectorCount) {
          sectorCount.textContent = `${matches.length} ${matches.length === 1 ? 'Course' : 'Courses'}`;
        }

        if (sectorGrid) {
          sectorGrid.innerHTML = matches.slice(0, 4).map((c, idx) => {
            const badgeClass = c.type === 'free' ? 'badge-free' : 'badge-paid';
            const badgeText = c.type === 'free' ? 'FREE' : (c.price || 'Paid');
            return `
              <a href="course-detail.html?id=${c.detailId || c.id}" class="sector-mini-card" style="animation-delay:${idx * 55}ms">
                <div>
                  <div class="sector-mini-top">
                    <span class="sector-mini-topic">${c.topic}</span>
                    <span class="status-badge ${badgeClass}" style="position:static;font-size:0.7rem;">${badgeText}</span>
                  </div>
                  <div class="sector-mini-title">${c.title}</div>
                </div>
                <div class="sector-mini-meta">
                  ${c.duration ? `<span>⏱ ${c.duration}</span>` : ''}
                  <span>📶 ${c.level}</span>
                </div>
              </a>
            `;
          }).join('') || '<p style="color:var(--grey-mid);font-size:0.9rem;">No courses available in this category yet.</p>';
        }

        if (syncMainGrid && kind === 'audience') {
          state.audience = val;
          syncActiveUI();
          renderCourses();
        }
      }

      sectorItems.forEach(btn => {
        btn.addEventListener('mouseenter', () => activateSector(btn, false));
        btn.addEventListener('click', () => {
          activateSector(btn, true);
          if (btn.dataset.sectorKind === 'topic') {
            state.audience = 'all';
            state.query = btn.dataset.sectorVal;
            if (searchInput) searchInput.value = btn.dataset.sectorVal;
            syncActiveUI();
            renderCourses();
          }
        });
      });

      sectorViewAllBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        document.getElementById('coursesGrid')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });

      const initialBtn = sectorExplorer.querySelector(`.sector-item[data-sector-val="${state.audience}"]`) || sectorItems[0];
      if (initialBtn) activateSector(initialBtn, false);
    }
  }

  /* =========================================
     REGISTRATION PAGE: Auto-fill Selected Course & Category
     ========================================= */
  const regForm = document.getElementById('regForm');
  if (regForm) {
    const params = new URLSearchParams(window.location.search);
    const selectedCourse = params.get('course');
    const selectedCat = params.get('cat');

    const userTypeSelect = regForm.querySelector('[name="userType"]');
    if (selectedCat && userTypeSelect) {
      const validCats = ['school', 'college', 'adult', 'adults'];
      const mapped = selectedCat === 'adults' ? 'adult' : selectedCat;
      if (validCats.includes(selectedCat) && userTypeSelect.querySelector(`option[value="${mapped}"]`)) {
        userTypeSelect.value = mapped;
      }
    }

    if (selectedCourse) {
      const banner = document.getElementById('selectedCourseBanner');
      const courseNameEl = document.getElementById('selectedCourseName');
      const courseInput = document.getElementById('selectedCourseInput');
      if (banner && courseNameEl && courseInput) {
        courseNameEl.textContent = selectedCourse;
        courseInput.value = selectedCourse;
        banner.style.display = 'flex';
      }
    }
  }
  /* =========================================
     COURSE DETAIL PAGE: Load from MySQL & Handle Real Enrollment
     ========================================= */
  const detailTitleEl = document.getElementById('courseTitle');
  const detailEnrollBtn = document.getElementById('detailEnrollBtn');
  if (detailTitleEl && detailEnrollBtn) {
    const params = new URLSearchParams(window.location.search);
    const courseId = parseInt(params.get('id') || '1', 10);
    let loadedCourse = null;

    async function loadCourseDetail() {
      if (window.location.protocol === 'http:' || window.location.protocol === 'https:') {
        try {
          const res = await fetch(`../api/courses/detail.php?id=${courseId}`, { credentials: 'same-origin' });
          const data = await res.json();
          if (res.ok && data.ok && data.course) {
            loadedCourse = data.course;
          }
        } catch (_) {}
      }
      if (!loadedCourse) {
        loadedCourse = getCourses().find(c => c.id === courseId || c.detailId === courseId) || DEFAULT_COURSES[0];
      }

      detailTitleEl.textContent = loadedCourse.title;
      const descEl = document.getElementById('courseDesc');
      if (descEl) descEl.textContent = loadedCourse.desc;
      const priceEl = document.getElementById('detailStickyPrice');
      if (priceEl) {
        priceEl.className = 'sticky-price' + (loadedCourse.type === 'free' ? ' free-price' : '');
        priceEl.innerHTML = loadedCourse.type === 'free'
          ? `FREE${loadedCourse.oldPrice ? ` <span>${loadedCourse.oldPrice}</span>` : ''}`
          : `${loadedCourse.price}${loadedCourse.oldPrice ? ` <span>${loadedCourse.oldPrice}</span>` : ''}`;
      }
      const previewImg = document.getElementById('detailPreviewImg');
      if (previewImg && loadedCourse.image) {
        previewImg.src = loadedCourse.image;
        previewImg.alt = loadedCourse.title;
      }
      const enrollName = document.getElementById('enrollCourseName');
      if (enrollName) enrollName.textContent = loadedCourse.title;
      const regLink = document.getElementById('enrollRegisterLink');
      if (regLink) {
        const cat = (loadedCourse.audience && loadedCourse.audience[0]) || 'school';
        regLink.href = `registration.html?course=${encodeURIComponent(loadedCourse.title)}&cat=${encodeURIComponent(cat)}`;
      }
      if (loadedCourse.enrolled) {
        detailEnrollBtn.textContent = 'Enrolled ✓ (Go to Dashboard)';
        detailEnrollBtn.dataset.enrolled = '1';
      } else {
        detailEnrollBtn.innerHTML = (loadedCourse.type === 'free' ? 'Enroll for Free' : `Enroll Now (${loadedCourse.price})`) + ' <span class="btn-arrow">→</span>';
      }
    }

    detailEnrollBtn.addEventListener('click', async () => {
      if (detailEnrollBtn.dataset.enrolled === '1') {
        window.location.href = 'student-dashboard.html';
        return;
      }
      if (window.location.protocol !== 'http:' && window.location.protocol !== 'https:') {
        openModal('enrollModal');
        return;
      }
      try {
        const token = typeof fetchCsrfToken === 'function' ? await fetchCsrfToken() : '';
        const res = await fetch('../api/courses/enroll.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': token },
          body: JSON.stringify({
            course_id: loadedCourse ? loadedCourse.id : courseId,
            category: (loadedCourse && loadedCourse.audience && loadedCourse.audience[0]) || 'school'
          })
        });
        if (res.status === 401) {
          openModal('enrollModal');
          return;
        }
        const data = await res.json();
        if (res.ok && data.ok) {
          showToast(data.message || 'Enrolled successfully!', 'success');
          detailEnrollBtn.textContent = 'Enrolled ✓ (Go to Dashboard)';
          detailEnrollBtn.dataset.enrolled = '1';
        } else {
          showToast(data.error || 'Could not enroll.', 'error');
        }
      } catch (_) {
        openModal('enrollModal');
      }
    });

    loadCourseDetail();
  }
})();
