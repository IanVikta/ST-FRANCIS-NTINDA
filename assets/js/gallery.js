/**
 * St. Francis Day & Boarding Primary School — Ntinda
 * Editorial Photo Gallery & Accessible Fullscreen Lightbox
 */

(function () {
  'use strict';

  const DEFAULT_ALBUMS = [
    {
      id: 'campus',
      title: 'Campus & Facilities',
      desc: 'Our serene learning environment, modern classrooms, library, and boarding dormitories in Ntinda.',
      cover: 'assets/img/education/campus-3.webp',
      coverThumb: 'assets/img/gallery-thumbs/campus-3.webp',
      images: [
        { id: 'img_101', src: 'assets/img/education/campus-3.webp', thumb: 'assets/img/gallery-thumbs/campus-3.webp', width: 1024, height: 683, title: 'Main Administration & Classroom Block', desc: 'Spacious, well-ventilated classrooms designed for focused learning.' },
        { id: 'img_102', src: 'assets/img/education/campus-4.webp', thumb: 'assets/img/gallery-thumbs/campus-4.webp', width: 1024, height: 683, title: 'School Library & Reading Resource Center', desc: 'Equipped with curriculum textbooks, storybooks, and reference materials for P.1 to P.7.' },
        { id: 'img_103', src: 'assets/img/education/campus-8.webp', thumb: 'assets/img/gallery-thumbs/campus-8.webp', width: 1024, height: 683, title: 'School Grounds & Walkways', desc: 'Safe, green, and child-friendly walkways across the Ntinda campus.' },
        { id: 'img_104', src: 'assets/img/education/campus-10.webp', thumb: 'assets/img/gallery-thumbs/campus-10.webp', width: 1024, height: 683, title: 'Boarding Dormitory Wing', desc: 'Secure and comfortable boarding facilities with dedicated matrons and wardens.' }
      ]
    },
    {
      id: 'academics',
      title: 'Classroom & Academics',
      desc: 'Interactive lessons, practical science, ICT literacy, and UNEB PLE preparation.',
      cover: 'assets/img/education/education-1.webp',
      coverThumb: 'assets/img/gallery-thumbs/education-1.webp',
      images: [
        { id: 'img_201', src: 'assets/img/education/education-1.webp', thumb: 'assets/img/gallery-thumbs/education-1.webp', width: 1024, height: 683, title: 'Upper Primary Interactive Lesson', desc: 'Teachers engaging P.6 and P.7 candidates in problem-solving and critical thinking.' },
        { id: 'img_202', src: 'assets/img/education/education-2.webp', thumb: 'assets/img/gallery-thumbs/education-2.webp', width: 1024, height: 683, title: 'Lower Primary Literacy Session', desc: 'Building strong foundations in reading, phonics, and numeracy for P.1–P.3 learners.' },
        { id: 'img_203', src: 'assets/img/education/education-5.webp', thumb: 'assets/img/gallery-thumbs/education-5.webp', width: 1024, height: 683, title: 'Practical Science & Discovery', desc: 'Hands-on integrated science experiments in the classroom.' },
        { id: 'img_204', src: 'assets/img/education/students-2.webp', thumb: 'assets/img/gallery-thumbs/students-2.webp', width: 1024, height: 683, title: 'Group Revision & Peer Learning', desc: 'Pupils collaborating on mathematics and social studies assignments.' }
      ]
    },
    {
      id: 'sports',
      title: 'Sports & Co-Curricular',
      desc: 'Athletics, football, netball, swimming, music, dance, and drama.',
      cover: 'assets/img/education/activities-2.webp',
      coverThumb: 'assets/img/gallery-thumbs/activities-2.webp',
      images: [
        { id: 'img_301', src: 'assets/img/education/activities-2.webp', thumb: 'assets/img/gallery-thumbs/activities-2.webp', width: 1024, height: 683, title: 'Inter-House Athletics Championship', desc: 'Pupils competing in track and field events during our annual Sports Gala.' },
        { id: 'img_302', src: 'assets/img/education/activities-4.webp', thumb: 'assets/img/gallery-thumbs/activities-4.webp', width: 1024, height: 683, title: 'Music, Dance & Drama Festival', desc: 'Learners showcasing traditional Ugandan cultural dances and choral music.' },
        { id: 'img_303', src: 'assets/img/education/activities-6.webp', thumb: 'assets/img/gallery-thumbs/activities-6.webp', width: 1024, height: 683, title: 'Creative Arts & Crafts Club', desc: 'Developing artistic talent and handiwork skills every Friday afternoon.' },
        { id: 'img_304', src: 'assets/img/education/activities-8.webp', thumb: 'assets/img/gallery-thumbs/activities-8.webp', width: 1024, height: 683, title: 'Football & Netball Training', desc: 'Physical education and teamwork on the school sports pitch.' }
      ]
    },
    {
      id: 'awards',
      title: 'Awards & Celebrations',
      desc: 'Celebrating academic excellence, top PLE performers, and outstanding discipline.',
      cover: 'assets/img/education/awards.jpg',
      coverThumb: 'assets/img/gallery-thumbs/awards.webp',
      images: [
        { id: 'img_401', src: 'assets/img/education/awards.jpg', thumb: 'assets/img/gallery-thumbs/awards.webp', width: 800, height: 533, title: 'Annual Speech & Prize-Giving Day', desc: 'Recognizing top-performing pupils in academics, leadership, and co-curricular activities.' },
        { id: 'img_402', src: 'assets/img/education/HP3.jpg', thumb: 'assets/img/gallery-thumbs/HP3.webp', width: 800, height: 533, title: 'School Leadership & Prefectorial Investiture', desc: 'Newly elected pupil leaders taking their oath of service.' },
        { id: 'img_403', src: 'assets/img/education/inspiring.jpg', thumb: 'assets/img/gallery-thumbs/inspiring.webp', width: 1080, height: 720, title: 'Top PLE Candidates Recognition', desc: 'Celebrating our Division One candidates with parents and teachers.' }
      ]
    },
    {
      id: 'student-life',
      title: 'Pupil Life & Welfare',
      desc: 'Daily life, friendships, assembly, and mentorship at St. Francis Ntinda.',
      cover: 'assets/img/education/cover.jpg',
      coverThumb: 'assets/img/gallery-thumbs/cover.webp',
      images: [
        { id: 'img_501', src: 'assets/img/education/cover.jpg', thumb: 'assets/img/gallery-thumbs/cover.webp', width: 1000, height: 666, title: 'Morning Assembly & Parade', desc: 'Starting the school day with prayer, national anthem, and announcements.' },
        { id: 'img_502', src: 'assets/img/education/students-1.webp', thumb: 'assets/img/gallery-thumbs/students-1.webp', width: 1024, height: 683, title: 'Nursery & Kindergarten Playtime', desc: 'Joyful early childhood learning and outdoor play.' },
        { id: 'img_503', src: 'assets/img/education/students-3.webp', thumb: 'assets/img/gallery-thumbs/students-3.webp', width: 1024, height: 683, title: 'Debate & Writers Club', desc: 'Building confidence and public speaking skills among upper primary pupils.' }
      ]
    },
    {
      id: 'events',
      title: 'School Events & Visitation',
      desc: 'Parents visitation days, science fairs, and community outreach.',
      cover: 'assets/img/education/events-3.webp',
      coverThumb: 'assets/img/gallery-thumbs/events-3.webp',
      images: [
        { id: 'img_601', src: 'assets/img/education/events-3.webp', thumb: 'assets/img/gallery-thumbs/events-3.webp', width: 1024, height: 683, title: 'Annual Science & Innovation Exhibition', desc: 'Pupils presenting practical science projects to parents and guests.' },
        { id: 'img_602', src: 'assets/img/education/events-5.webp', thumb: 'assets/img/gallery-thumbs/events-5.webp', width: 1024, height: 683, title: 'Parents-Teachers Academic Conference', desc: 'Reviewing learner progress and strengthening the parent-teacher partnership.' },
        { id: 'img_603', src: 'assets/img/education/events-9.webp', thumb: 'assets/img/gallery-thumbs/events-9.webp', width: 1024, height: 683, title: 'P.7 Dedication & Blessing Service', desc: 'Praying for our Primary Seven candidates ahead of UNEB examinations.' }
      ]
    }
  ];

  // DOM References
  const gallerySummary = document.getElementById('gallerySummary');
  const galleryFilters = document.getElementById('galleryFilters');
  const activeCollectionTitle = document.getElementById('activeCollectionTitle');
  const activeCollectionDesc = document.getElementById('activeCollectionDesc');
  const activeCollectionCount = document.getElementById('activeCollectionCount');
  const galleryGridSection = document.getElementById('galleryGridSection');
  const galleryGrid = document.getElementById('galleryGrid');
  const galleryEmptyState = document.getElementById('galleryEmptyState');
  const resetFilterBtn = document.getElementById('resetFilterBtn');
  const albumsGrid = document.getElementById('albumsGrid');

  // Lightbox DOM References
  const lightbox = document.getElementById('sfLightbox');
  const lightboxClose = document.getElementById('lightboxClose');
  const lightboxPrev = document.getElementById('lightboxPrev');
  const lightboxNext = document.getElementById('lightboxNext');
  const lightboxStage = document.getElementById('lightboxStage');
  const lightboxMedia = lightbox ? lightbox.querySelector('.sf-lightbox-media') : null;
  const lightboxImage = document.getElementById('lightboxImage');
  const lightboxTitle = document.getElementById('lightboxTitle');
  const lightboxDesc = document.getElementById('lightboxDesc');
  const lightboxCounter = document.getElementById('lightboxCounter');
  const lightboxCategory = document.getElementById('lightboxCategory');
  const lightboxThumbs = document.getElementById('lightboxThumbs');
  const lightboxAnnouncer = document.getElementById('lightboxAnnouncer');

  if (!galleryGrid || !galleryFilters || !albumsGrid) return;

  // Application State
  let albums = [];
  let activeCategory = 'all';
  let visiblePhotos = [];
  let lightboxIndex = 0;
  let lastFocusedTrigger = null;
  const preloadedUrls = new Set();

  function normalizeAlbums(rawAlbums) {
    if (!Array.isArray(rawAlbums) || rawAlbums.length === 0) return DEFAULT_ALBUMS;
    return rawAlbums.map((album, aIdx) => {
      const id = String(album.id || `album-${aIdx + 1}`);
      const title = String(album.title || 'School Collection');
      const desc = String(album.desc || '');
      const images = Array.isArray(album.images)
        ? album.images
            .filter(img => img && typeof img.src === 'string' && img.src.trim())
            .map((img, iIdx) => ({
              id: String(img.id || `${id}_${iIdx + 1}`),
              src: img.src.trim(),
              thumb: (img.thumb && img.thumb.trim()) || img.src.trim(),
              width: Number(img.width) || 1024,
              height: Number(img.height) || 683,
              title: String(img.title || title),
              desc: String(img.desc || ''),
              albumId: id,
              albumTitle: title
            }))
        : [];
      const fallbackCover = images[0]?.src || 'assets/img/education/cover.jpg';
      const fallbackCoverThumb = images[0]?.thumb || fallbackCover;
      return {
        id,
        title,
        desc,
        cover: (album.cover && album.cover.trim()) || fallbackCover,
        coverThumb: (album.coverThumb && album.coverThumb.trim()) || fallbackCoverThumb,
        images
      };
    });
  }

  function getAllPhotos() {
    return albums.flatMap(a => a.images);
  }

  function getPhotosForCategory(catId) {
    if (catId === 'all') return getAllPhotos();
    const album = albums.find(a => a.id === catId);
    return album ? album.images : [];
  }

  function renderSummary() {
    if (!gallerySummary) return;
    const totalPhotos = getAllPhotos().length;
    const totalAlbums = albums.length;
    gallerySummary.innerHTML = `<i class="bi bi-camera" aria-hidden="true"></i><span>${totalPhotos} Photographs &middot; ${totalAlbums} Collections</span>`;
  }

  function renderFilterBar() {
    galleryFilters.innerHTML = '';
    const totalPhotos = getAllPhotos().length;

    const filterItems = [
      { id: 'all', label: 'All Photos', count: totalPhotos },
      ...albums.map(a => ({ id: a.id, label: a.title, count: a.images.length }))
    ];

    const fragment = document.createDocumentFragment();
    filterItems.forEach(item => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = `gallery-filter-btn${activeCategory === item.id ? ' is-active' : ''}`;
      btn.setAttribute('role', 'tab');
      btn.setAttribute('aria-selected', String(activeCategory === item.id));
      btn.dataset.category = item.id;

      const labelSpan = document.createElement('span');
      labelSpan.textContent = item.label;

      const countSpan = document.createElement('span');
      countSpan.className = 'gallery-filter-count';
      countSpan.textContent = String(item.count);

      btn.appendChild(labelSpan);
      btn.appendChild(countSpan);

      btn.addEventListener('click', () => setActiveCategory(item.id, false));
      fragment.appendChild(btn);
    });

    galleryFilters.appendChild(fragment);
  }

  function renderAlbums() {
    albumsGrid.innerHTML = '';
    const fragment = document.createDocumentFragment();

    albums.forEach(album => {
      const card = document.createElement('button');
      card.type = 'button';
      card.className = `album-card${activeCategory === album.id ? ' is-selected' : ''}`;
      card.setAttribute('aria-label', `View ${album.title} album (${album.images.length} photographs)`);

      const media = document.createElement('div');
      media.className = 'album-card-media';

      const img = document.createElement('img');
      img.src = album.coverThumb;
      img.alt = album.title;
      img.width = 640;
      img.height = 427;
      img.loading = 'lazy';
      img.decoding = 'async';

      const pill = document.createElement('span');
      pill.className = 'album-count-pill';
      pill.textContent = `${album.images.length} ${album.images.length === 1 ? 'Photo' : 'Photos'}`;

      media.appendChild(img);
      media.appendChild(pill);

      const body = document.createElement('div');
      body.className = 'album-card-body';

      const titleEl = document.createElement('h3');
      titleEl.className = 'album-card-title';
      titleEl.textContent = album.title;

      const descEl = document.createElement('p');
      descEl.className = 'album-card-desc';
      descEl.textContent = album.desc;

      body.appendChild(titleEl);
      body.appendChild(descEl);

      card.appendChild(media);
      card.appendChild(body);

      card.addEventListener('click', () => setActiveCategory(album.id, true));
      fragment.appendChild(card);
    });

    albumsGrid.appendChild(fragment);
  }

  function renderGrid() {
    visiblePhotos = getPhotosForCategory(activeCategory);

    if (activeCategory === 'all') {
      activeCollectionTitle.textContent = 'All Photographs';
      activeCollectionDesc.textContent = 'Explore moments across campus facilities, classrooms, sports, awards, pupil welfare, and school events.';
    } else {
      const album = albums.find(a => a.id === activeCategory);
      activeCollectionTitle.textContent = album ? album.title : 'Collection';
      activeCollectionDesc.textContent = album ? album.desc : '';
    }

    activeCollectionCount.textContent = `${visiblePhotos.length} ${visiblePhotos.length === 1 ? 'photograph' : 'photographs'}`;

    galleryGrid.innerHTML = '';
    galleryGrid.classList.toggle('editorial-grid--all', activeCategory === 'all' && visiblePhotos.length >= 6);

    if (visiblePhotos.length === 0) {
      galleryGrid.hidden = true;
      galleryEmptyState.hidden = false;
      return;
    }

    galleryGrid.hidden = false;
    galleryEmptyState.hidden = true;

    const fragment = document.createDocumentFragment();
    const featuredIndices = new Set([0, 7]);

    visiblePhotos.forEach((photo, idx) => {
      const figure = document.createElement('figure');
      const isFeatured = activeCategory === 'all' && visiblePhotos.length >= 6 && featuredIndices.has(idx);
      figure.className = `photo-tile${isFeatured ? ' photo-tile--featured' : ''}`;

      const trigger = document.createElement('button');
      trigger.type = 'button';
      trigger.className = 'photo-tile-trigger';
      trigger.setAttribute('aria-label', `Open photograph: ${photo.title} (${photo.albumTitle})`);

      const media = document.createElement('div');
      media.className = 'photo-tile-media';

      const img = document.createElement('img');
      img.src = photo.thumb;
      img.alt = photo.title;
      img.width = photo.width;
      img.height = photo.height;
      img.decoding = 'async';
      if (idx < 4) {
        img.loading = 'eager';
        if (idx < 2) img.setAttribute('fetchpriority', 'high');
      } else {
        img.loading = 'lazy';
      }

      const overlay = document.createElement('div');
      overlay.className = 'photo-tile-overlay';

      const cat = document.createElement('span');
      cat.className = 'photo-tile-category';
      cat.textContent = photo.albumTitle;

      const title = document.createElement('p');
      title.className = 'photo-tile-title';
      title.textContent = photo.title;

      const expand = document.createElement('span');
      expand.className = 'photo-tile-expand';
      expand.setAttribute('aria-hidden', 'true');
      expand.innerHTML = '<i class="bi bi-arrows-angle-expand"></i>';

      overlay.appendChild(cat);
      overlay.appendChild(title);
      media.appendChild(img);
      media.appendChild(overlay);
      media.appendChild(expand);
      trigger.appendChild(media);
      figure.appendChild(trigger);

      trigger.addEventListener('click', () => openLightbox(idx, trigger));
      fragment.appendChild(figure);
    });

    galleryGrid.appendChild(fragment);
  }

  function setActiveCategory(catId, scrollToGrid) {
    const valid = catId === 'all' || albums.some(a => a.id === catId);
    activeCategory = valid ? catId : 'all';

    // Update URL hash cleanly without adding noisy history entries
    if (window.history && window.history.replaceState) {
      const nextUrl = activeCategory === 'all'
        ? window.location.pathname + window.location.search
        : `${window.location.pathname}${window.location.search}#${encodeURIComponent(activeCategory)}`;
      window.history.replaceState(null, '', nextUrl);
    }

    renderFilterBar();
    renderAlbums();
    renderGrid();

    if (scrollToGrid && galleryGridSection) {
      const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      galleryGridSection.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
    }
  }

  if (resetFilterBtn) {
    resetFilterBtn.addEventListener('click', () => setActiveCategory('all', false));
  }

  /* ------------------------------------------------------------------------
     Fullscreen Cinema Lightbox
     ------------------------------------------------------------------------ */
  function preloadPhoto(idx) {
    if (!visiblePhotos.length) return;
    const normalized = (idx + visiblePhotos.length) % visiblePhotos.length;
    const url = visiblePhotos[normalized]?.src;
    if (!url || preloadedUrls.has(url)) return;
    preloadedUrls.add(url);
    const img = new Image();
    img.src = url;
  }

  function renderFilmstrip() {
    if (!lightboxThumbs) return;
    lightboxThumbs.innerHTML = '';
    const fragment = document.createDocumentFragment();

    visiblePhotos.forEach((photo, idx) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = `sf-thumb-btn${idx === lightboxIndex ? ' is-active' : ''}`;
      btn.setAttribute('role', 'option');
      btn.setAttribute('aria-selected', String(idx === lightboxIndex));
      btn.setAttribute('aria-label', `Photo ${idx + 1} of ${visiblePhotos.length}: ${photo.title}`);

      const img = document.createElement('img');
      img.src = photo.thumb;
      img.alt = '';
      img.width = 72;
      img.height = 48;
      img.loading = 'lazy';
      img.decoding = 'async';

      btn.appendChild(img);
      btn.addEventListener('click', () => showLightboxSlide(idx));
      fragment.appendChild(btn);
    });

    lightboxThumbs.appendChild(fragment);
  }

  function syncFilmstripActive() {
    if (!lightboxThumbs) return;
    const thumbs = lightboxThumbs.querySelectorAll('.sf-thumb-btn');
    thumbs.forEach((btn, idx) => {
      const active = idx === lightboxIndex;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-selected', String(active));
      if (active) {
        btn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
      }
    });
  }

  function showLightboxSlide(idx) {
    if (!visiblePhotos.length || !lightboxImage) return;
    lightboxIndex = (idx + visiblePhotos.length) % visiblePhotos.length;
    const photo = visiblePhotos[lightboxIndex];

    lightboxCounter.textContent = `${lightboxIndex + 1} / ${visiblePhotos.length}`;
    lightboxCategory.textContent = photo.albumTitle;
    lightboxTitle.textContent = photo.title;
    lightboxDesc.textContent = photo.desc;

    if (lightboxAnnouncer) {
      lightboxAnnouncer.textContent = `Showing photograph ${lightboxIndex + 1} of ${visiblePhotos.length}: ${photo.title}`;
    }

    const single = visiblePhotos.length <= 1;
    if (lightboxPrev) lightboxPrev.disabled = single;
    if (lightboxNext) lightboxNext.disabled = single;

    if (lightboxMedia) lightboxMedia.classList.add('is-loading');

    const loader = new Image();
    const targetIndex = lightboxIndex;
    loader.onload = () => {
      if (targetIndex !== lightboxIndex) return;
      lightboxImage.src = photo.src;
      lightboxImage.alt = photo.title;
      lightboxImage.width = photo.width;
      lightboxImage.height = photo.height;
      if (lightboxMedia) lightboxMedia.classList.remove('is-loading');
    };
    loader.onerror = () => {
      if (targetIndex !== lightboxIndex) return;
      lightboxImage.src = photo.thumb;
      lightboxImage.alt = photo.title;
      if (lightboxMedia) lightboxMedia.classList.remove('is-loading');
    };
    loader.src = photo.src;

    syncFilmstripActive();
    preloadPhoto(lightboxIndex + 1);
    preloadPhoto(lightboxIndex - 1);
  }

  function openLightbox(idx, triggerEl) {
    if (!lightbox || !visiblePhotos.length) return;
    lastFocusedTrigger = triggerEl || document.activeElement;
    lightboxIndex = idx;
    renderFilmstrip();
    lightbox.hidden = false;
    document.body.classList.add('sf-lightbox-open');
    showLightboxSlide(idx);
    if (lightboxClose) lightboxClose.focus();
  }

  function closeLightbox() {
    if (!lightbox || lightbox.hidden) return;
    lightbox.hidden = true;
    document.body.classList.remove('sf-lightbox-open');
    if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === 'function' && lastFocusedTrigger.isConnected) {
      lastFocusedTrigger.focus();
    }
  }

  if (lightbox) {
    lightboxClose?.addEventListener('click', closeLightbox);
    lightboxPrev?.addEventListener('click', () => showLightboxSlide(lightboxIndex - 1));
    lightboxNext?.addEventListener('click', () => showLightboxSlide(lightboxIndex + 1));

    lightbox.querySelectorAll('[data-lightbox-close]').forEach(el => {
      el.addEventListener('click', closeLightbox);
    });

    // Keyboard navigation & strict focus trap inside lightbox
    document.addEventListener('keydown', (e) => {
      if (lightbox.hidden) return;

      if (e.key === 'Escape') {
        e.preventDefault();
        closeLightbox();
        return;
      }
      if (e.key === 'ArrowRight') {
        e.preventDefault();
        showLightboxSlide(lightboxIndex + 1);
        return;
      }
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        showLightboxSlide(lightboxIndex - 1);
        return;
      }
      if (e.key === 'Home') {
        e.preventDefault();
        showLightboxSlide(0);
        return;
      }
      if (e.key === 'End') {
        e.preventDefault();
        showLightboxSlide(visiblePhotos.length - 1);
        return;
      }
      if (e.key === 'Tab') {
        const focusables = [...lightbox.querySelectorAll('button:not([disabled]), [tabindex]:not([tabindex="-1"])')];
        if (!focusables.length) return;
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });

    // Touch swipe gestures (horizontal for prev/next, downward swipe to close)
    let touchStartX = 0;
    let touchStartY = 0;
    if (lightboxStage) {
      lightboxStage.addEventListener('touchstart', (e) => {
        if (e.touches.length !== 1) return;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
      }, { passive: true });

      lightboxStage.addEventListener('touchend', (e) => {
        if (e.changedTouches.length !== 1) return;
        const dx = e.changedTouches[0].clientX - touchStartX;
        const dy = e.changedTouches[0].clientY - touchStartY;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
          showLightboxSlide(dx < 0 ? lightboxIndex + 1 : lightboxIndex - 1);
        } else if (dy > 90 && Math.abs(dy) > Math.abs(dx)) {
          closeLightbox();
        }
      }, { passive: true });
    }
  }

  /* ------------------------------------------------------------------------
     Initialize Gallery (Live PHP API -> Static JSON -> Embedded Defaults)
     ------------------------------------------------------------------------ */
  async function loadGallery() {
    let loaded = null;
    try {
      const apiRes = await fetch('admin/api.php?action=public_gallery', { cache: 'no-cache' });
      if (apiRes.ok) {
        const payload = await apiRes.json();
        if (payload && payload.success && Array.isArray(payload.gallery) && payload.gallery.length) {
          loaded = payload.gallery;
        }
      }
    } catch {
      // Static / non-PHP environment fallback
    }

    if (!loaded) {
      try {
        const jsonRes = await fetch('data/gallery.json', { cache: 'no-cache' });
        if (jsonRes.ok) {
          const data = await jsonRes.json();
          if (Array.isArray(data) && data.length) loaded = data;
        }
      } catch {
        // Offline / file:// fallback
      }
    }

    albums = normalizeAlbums(loaded);

    // Check URL hash for deep-linked category
    const initialHash = decodeURIComponent((window.location.hash || '').replace(/^#/, ''));
    if (initialHash && albums.some(a => a.id === initialHash)) {
      activeCategory = initialHash;
    }

    renderSummary();
    renderFilterBar();
    renderAlbums();
    renderGrid();
  }

  loadGallery();
})();
