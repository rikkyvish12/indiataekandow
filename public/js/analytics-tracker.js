/**
 * India Taekwondo — Lightweight Public Analytics Tracker
 * Automatically tracks file downloads, UID Registration clicks, outbound links, and contact forms.
 */
(function () {
  'use strict';

  var ENDPOINT = '/analytics/track';
  var DOWNLOAD_EXT = /\.(pdf|docx?|xlsx?|pptx?|zip|rar|csv|txt)(\?|#|$)/i;

  function getTimezone() {
    try {
      return Intl.DateTimeFormat().resolvedOptions().timeZone || '';
    } catch (e) {
      return '';
    }
  }

  function sendEvent(payload) {
    payload.page_path = window.location.pathname || '/';
    payload.page_title = (document.title || '').slice(0, 200);
    payload.referrer = document.referrer || '';
    payload.timezone = getTimezone();

    var body = JSON.stringify(payload);
    try {
      if (navigator.sendBeacon) {
        var blob = new Blob([body], { type: 'application/json' });
        if (navigator.sendBeacon(ENDPOINT, blob)) {
          return;
        }
      }
    } catch (e) {}

    try {
      fetch(ENDPOINT, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: body,
        keepalive: true,
        credentials: 'same-origin'
      }).catch(function () {});
    } catch (e) {}
  }

  function inferPlacement(anchor) {
    if (anchor.getAttribute('data-track-label')) {
      return anchor.getAttribute('data-track-label');
    }
    if (anchor.closest('header, nav, .navbar, .nav-item.uid-register')) {
      return 'Navbar UID Button';
    }
    if (anchor.closest('.tkd-hero, .hero, .banner')) {
      return 'Hero Primary CTA';
    }
    if (anchor.closest('.tkd-quick-strip, .tkd-quick-item')) {
      return 'Quick Action Strip';
    }
    if (anchor.closest('footer, .tkd-cta-band, .tkd-footer')) {
      return 'Footer / Bottom CTA';
    }
    var txt = (anchor.textContent || '').replace(/\s+/g, ' ').trim();
    return txt ? txt.slice(0, 120) : 'UID Registration Link';
  }

  function extractFileName(anchor, href) {
    var text = (anchor.textContent || '').replace(/\s+/g, ' ').trim();
    if (text && !/^click here/i.test(text) && text.length > 2 && text.length <= 160) {
      return text;
    }
    try {
      var u = new URL(href, window.location.origin);
      var seg = u.pathname.split('/').filter(Boolean).pop() || href;
      return decodeURIComponent(seg);
    } catch (e) {
      return href.slice(0, 160);
    }
  }

  // Track clicks via single lightweight delegated listener
  document.addEventListener('click', function (e) {
    var anchor = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!anchor) return;

    var rawHref = anchor.getAttribute('href') || '';
    if (!rawHref || rawHref === '#' || rawHref.indexOf('javascript:') === 0) return;

    var fullUrl = anchor.href || rawHref;
    var lowerUrl = fullUrl.toLowerCase();

    // 1. UID Registration page clicks
    if (
      lowerUrl.indexOf('portal.indiataekwondo.com') !== -1 ||
      anchor.getAttribute('data-track') === 'uid' ||
      (anchor.closest('.uid-register') !== null)
    ) {
      sendEvent({
        event_type: 'uid_registration_click',
        target_url: fullUrl,
        target_label: inferPlacement(anchor)
      });
      return;
    }

    // 2. File downloads (PDF, Docs, Sheets, Archives, or download attribute / download icon)
    var hasDownloadIcon = !!anchor.querySelector('.fa-download, .fa-file-pdf');
    if (
      anchor.hasAttribute('download') ||
      DOWNLOAD_EXT.test(fullUrl) ||
      (hasDownloadIcon && lowerUrl.indexOf('/documentsanddownloads') === -1)
    ) {
      sendEvent({
        event_type: 'file_download',
        target_url: fullUrl,
        target_label: extractFileName(anchor, fullUrl)
      });
      return;
    }

    // 3. Other external outbound clicks
    try {
      var parsed = new URL(fullUrl, window.location.origin);
      if (parsed.origin !== window.location.origin && /^https?:$/i.test(parsed.protocol)) {
        var label = (anchor.textContent || '').replace(/\s+/g, ' ').trim() || parsed.hostname;
        sendEvent({
          event_type: 'outbound_click',
          target_url: fullUrl,
          target_label: label.slice(0, 160)
        });
      }
    } catch (err) {}
  }, true);

  // Track contact form submissions
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.getAttribute) return;
    var action = (form.getAttribute('action') || '').toLowerCase();
    if (action.indexOf('contactus') !== -1) {
      sendEvent({
        event_type: 'contact_submit',
        target_url: action,
        target_label: 'Contact Us Form'
      });
    }
  }, true);
})();
