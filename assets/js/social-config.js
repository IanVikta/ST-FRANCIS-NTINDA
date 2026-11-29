/**
 * St. Francis Day & Boarding Primary School — Ntinda
 * Centralized Social Media Configuration & Renderer
 *
 * HOW TO UPDATE:
 * Paste the school's verified official account URL into each platform below.
 * Any platform left empty (or set to a generic platform homepage) is
 * automatically hidden across the entire website until a valid account URL
 * is provided.
 *
 * Examples of valid URLs:
 *   facebook:  'https://www.facebook.com/YourOfficialSchoolPage'
 *   instagram: 'https://www.instagram.com/your_official_handle/'
 *   youtube:   'https://www.youtube.com/@YourOfficialChannel'
 *   tiktok:    'https://www.tiktok.com/@your_official_handle'
 *   whatsapp:  'https://wa.me/2567XXXXXXXX'  (or '+2567XXXXXXXX')
 */

(function (global) {
  'use strict';

  const SCHOOL_NAME = 'St. Francis Primary School Ntinda';

  const SOCIAL_ACCOUNTS = {
    facebook: {
      label: 'Facebook',
      icon: 'bi-facebook',
      url: '',
      tooltip: `Follow ${SCHOOL_NAME} on Facebook`,
      ariaLabel: `Visit ${SCHOOL_NAME} official Facebook page (opens in a new tab)`
    },
    instagram: {
      label: 'Instagram',
      icon: 'bi-instagram',
      url: '',
      tooltip: `Follow ${SCHOOL_NAME} on Instagram`,
      ariaLabel: `Visit ${SCHOOL_NAME} official Instagram profile (opens in a new tab)`
    },
    youtube: {
      label: 'YouTube',
      icon: 'bi-youtube',
      url: '',
      tooltip: `Watch ${SCHOOL_NAME} on YouTube`,
      ariaLabel: `Visit ${SCHOOL_NAME} official YouTube channel (opens in a new tab)`
    },
    tiktok: {
      label: 'TikTok',
      icon: 'bi-tiktok',
      url: '',
      tooltip: `Follow ${SCHOOL_NAME} on TikTok`,
      ariaLabel: `Visit ${SCHOOL_NAME} official TikTok profile (opens in a new tab)`
    },
    whatsapp: {
      label: 'WhatsApp',
      icon: 'bi-whatsapp',
      url: '',
      tooltip: `Chat with ${SCHOOL_NAME} on WhatsApp`,
      ariaLabel: `Message ${SCHOOL_NAME} on WhatsApp (opens in a new tab)`
    }
  };

  /**
   * Normalize and strictly validate that a configured URL points to a
   * specific official account/channel/number — never a generic homepage.
   */
  function resolveOfficialUrl(platformKey, rawValue) {
    if (typeof rawValue !== 'string') return null;
    const trimmed = rawValue.trim();
    if (!trimmed) return null;

    // Allow WhatsApp to be configured as either a phone number or a wa.me URL
    if (platformKey === 'whatsapp' && !/^https?:\/\//i.test(trimmed)) {
      const digits = trimmed.replace(/[^\d]/g, '');
      if (digits.length >= 9 && digits.length <= 15) {
        return `https://wa.me/${digits}`;
      }
      return null;
    }

    let parsed;
    try {
      parsed = new URL(trimmed);
    } catch {
      return null;
    }

    if (parsed.protocol !== 'https:' && parsed.protocol !== 'http:') return null;

    const host = parsed.hostname.toLowerCase().replace(/^www\./, '');
    const cleanPath = parsed.pathname.replace(/\/+$/, '');
    const hasAccountPath = cleanPath.length > 1; // Rejects "" or "/"
    const hasQueryId = Boolean(parsed.searchParams.get('id') || parsed.searchParams.get('phone'));

    const allowedHosts = {
      facebook: ['facebook.com', 'fb.com', 'm.facebook.com'],
      instagram: ['instagram.com'],
      youtube: ['youtube.com', 'm.youtube.com', 'youtu.be'],
      tiktok: ['tiktok.com', 'vm.tiktok.com'],
      whatsapp: ['wa.me', 'api.whatsapp.com', 'chat.whatsapp.com']
    };

    const hosts = allowedHosts[platformKey];
    if (!hosts || !hosts.includes(host)) return null;

    // Must point to a specific account/page/channel/number, not the platform homepage
    if (!hasAccountPath && !hasQueryId) return null;

    return parsed.href;
  }

  function getConfiguredSocialLinks() {
    const active = [];
    for (const [key, cfg] of Object.entries(SOCIAL_ACCOUNTS)) {
      const validUrl = resolveOfficialUrl(key, cfg.url);
      if (validUrl) {
        active.push({ key, ...cfg, href: validUrl });
      }
    }
    return active;
  }

  function renderSocialLinks() {
    const links = getConfiguredSocialLinks();
    const containers = document.querySelectorAll('[data-social-links]');

    containers.forEach((container) => {
      const section = container.closest('[data-social-section]');
      container.innerHTML = '';

      if (links.length === 0) {
        container.hidden = true;
        if (section) section.hidden = true;
        return;
      }

      const fragment = document.createDocumentFragment();
      links.forEach((item) => {
        const anchor = document.createElement('a');
        anchor.href = item.href;
        anchor.target = '_blank';
        anchor.rel = 'noopener noreferrer';
        anchor.className = `social-link social-link--${item.key}`;
        anchor.setAttribute('aria-label', item.ariaLabel);
        anchor.setAttribute('title', item.tooltip);

        const icon = document.createElement('i');
        icon.className = `bi ${item.icon}`;
        icon.setAttribute('aria-hidden', 'true');
        anchor.appendChild(icon);

        fragment.appendChild(anchor);
      });

      container.appendChild(fragment);
      container.hidden = false;
      if (section) section.hidden = false;
    });
  }

  function initArticleShareButtons() {
    const buttons = document.querySelectorAll('[data-share-platform]');
    if (!buttons.length) return;

    const pageUrl = encodeURIComponent(window.location.href);
    const pageTitle = encodeURIComponent(document.title || SCHOOL_NAME);

    const builders = {
      facebook: () => `https://www.facebook.com/sharer/sharer.php?u=${pageUrl}`,
      twitter: () => `https://twitter.com/intent/tweet?url=${pageUrl}&text=${pageTitle}`,
      linkedin: () => `https://www.linkedin.com/sharing/share-offsite/?url=${pageUrl}`,
      whatsapp: () => `https://wa.me/?text=${pageTitle}%20${pageUrl}`
    };

    buttons.forEach((btn) => {
      const platform = btn.getAttribute('data-share-platform');
      const build = builders[platform];
      if (!build) return;
      btn.setAttribute('href', build());
      btn.setAttribute('target', '_blank');
      btn.setAttribute('rel', 'noopener noreferrer');
    });
  }

  // Expose API for testing and external inspection
  global.ST_FRANCIS_SOCIAL = {
    accounts: SOCIAL_ACCOUNTS,
    resolveOfficialUrl,
    getConfiguredSocialLinks,
    renderSocialLinks
  };

  const boot = () => {
    renderSocialLinks();
    initArticleShareButtons();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})(typeof window !== 'undefined' ? window : globalThis);
