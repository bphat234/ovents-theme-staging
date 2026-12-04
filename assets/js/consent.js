(function () {
  var LEAD_SENT_KEY = 'ovents_generate_lead_sent';

  function revealSmashBalloonFeeds() {
    if (typeof window.sbi === 'undefined' || !window.sbi.feeds) {
      return;
    }
    var feeds = window.sbi.feeds;
    if (typeof window.jQuery !== 'undefined') {
      window.jQuery.each(feeds, function (index) {
        if (!feeds[index] || !feeds[index].settings) {
          return;
        }
        feeds[index].settings.consentGiven = true;
        if (typeof feeds[index].afterConsentToggled === 'function') {
          feeds[index].afterConsentToggled();
        }
      });
    }
  }

  function consentGranted() {
    try {
      return localStorage.getItem('ovents_consent') === 'granted';
    } catch (e) {
      return false;
    }
  }

  function cookieSecureSuffix() {
    return window.location.protocol === 'https:' ? '; Secure' : '';
  }

  function setInternalTrafficCookie() {
    document.cookie =
      'ovents_internal=1; path=/; Max-Age=31536000; SameSite=Lax' + cookieSecureSuffix();
  }

  function clearInternalTrafficCookie() {
    document.cookie =
      'ovents_internal=; path=/; Max-Age=0; SameSite=Lax' + cookieSecureSuffix();
  }

  function hasInternalTrafficCookie() {
    return document.cookie.split(';').some(function (part) {
      return part.trim() === 'ovents_internal=1';
    });
  }

  function applyInternalTrafficUrlParam() {
    try {
      var params = new URLSearchParams(window.location.search);
      var flag = params.get('ovents_internal');
      if (flag === '1') {
        setInternalTrafficCookie();
      } else if (flag === '0') {
        clearInternalTrafficCookie();
      }
    } catch (e) {}
  }

  function maybeSendGenerateLead() {
    if (!document.querySelector('.enquiry-thanks')) {
      return;
    }
    try {
      if (sessionStorage.getItem(LEAD_SENT_KEY)) {
        return;
      }
    } catch (e) {}
    if (!consentGranted()) {
      return;
    }
    var gtagFn = window.gtag;
    if (typeof gtagFn !== 'function') {
      return;
    }
    gtagFn('event', 'generate_lead', { form_id: 'contact' });
    try {
      sessionStorage.setItem(LEAD_SENT_KEY, '1');
    } catch (e) {}
  }

  function updateCookieChoice(granted) {
    try {
      localStorage.setItem('ovents_consent', granted ? 'granted' : 'denied');
    } catch (e) {}
    var banner = document.getElementById('ovents-consent-banner');
    if (banner) {
      banner.hidden = true;
      banner.setAttribute('aria-hidden', 'true');
    }
    if (granted) {
      revealSmashBalloonFeeds();
      maybeSendGenerateLead();
    }
  }

  var cfg = window.oventsAnalytics || {};
  var id = cfg.measurementId;
  var hasGa = !!id;
  var gtagScriptLoaded = false;
  var gtagConfigSent = false;

  function runIdle(fn, timeout) {
    if (typeof requestIdleCallback === 'function') {
      requestIdleCallback(fn, { timeout: timeout || 4000 });
    } else {
      setTimeout(fn, timeout ? Math.min(timeout, 2500) : 1800);
    }
  }

  function sendGaConfig() {
    if (!hasGa || gtagConfigSent || typeof window.gtag !== 'function') {
      return;
    }
    window.gtag('js', new Date());
    var config = { anonymize_ip: true };
    if (hasInternalTrafficCookie()) {
      config.traffic_type = 'internal';
    }
    window.gtag('config', id, config);
    gtagConfigSent = true;
  }

  function loadGtagScript(afterLoad) {
    if (!hasGa) {
      return;
    }
    if (gtagScriptLoaded) {
      sendGaConfig();
      if (typeof afterLoad === 'function') {
        afterLoad();
      }
      return;
    }
    var script = document.createElement('script');
    script.async = true;
    script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    script.onload = function () {
      gtagScriptLoaded = true;
      sendGaConfig();
      if (typeof afterLoad === 'function') {
        afterLoad();
      }
    };
    document.head.appendChild(script);
  }

  function scheduleGtagLoad(granted) {
    if (!hasGa) {
      return;
    }
    function start() {
      runIdle(function () {
        loadGtagScript(maybeSendGenerateLead);
      });
    }
    if (granted) {
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
      } else {
        start();
      }
      return;
    }
    if (document.readyState === 'complete') {
      start();
    } else {
      window.addEventListener('load', start, { once: true });
    }
  }

  if (hasGa) {
    window.dataLayer = window.dataLayer || [];
    function gtag() {
      window.dataLayer.push(arguments);
    }
    window.gtag = window.gtag || gtag;

    applyInternalTrafficUrlParam();

    window.gtag('consent', 'default', {
      ad_storage: 'denied',
      ad_user_data: 'denied',
      ad_personalization: 'denied',
      analytics_storage: 'denied',
      wait_for_update: 500,
    });

    window.oventsUpdateGaConsent = function (granted) {
      if (!gtagScriptLoaded) {
        loadGtagScript(function () {
          window.gtag('consent', 'update', {
            ad_storage: granted ? 'granted' : 'denied',
            ad_user_data: granted ? 'granted' : 'denied',
            ad_personalization: granted ? 'granted' : 'denied',
            analytics_storage: granted ? 'granted' : 'denied',
          });
        });
        return;
      }
      window.gtag('consent', 'update', {
        ad_storage: granted ? 'granted' : 'denied',
        ad_user_data: granted ? 'granted' : 'denied',
        ad_personalization: granted ? 'granted' : 'denied',
        analytics_storage: granted ? 'granted' : 'denied',
      });
    };
  }

  function applyConsent(granted) {
    if (hasGa) {
      if (granted) {
        loadGtagScript(function () {
          if (typeof window.oventsUpdateGaConsent === 'function') {
            window.oventsUpdateGaConsent(true);
          }
        });
      } else if (typeof window.oventsUpdateGaConsent === 'function') {
        window.oventsUpdateGaConsent(false);
      }
    }
    updateCookieChoice(granted);
  }

  if (hasGa) {
    var storedEarly = null;
    try {
      storedEarly = localStorage.getItem('ovents_consent');
    } catch (e) {}
    scheduleGtagLoad(storedEarly === 'granted');
  }

  var banner = document.getElementById('ovents-consent-banner');
  if (!banner) {
    return;
  }

  var accept = banner.querySelector('[data-consent-accept]');
  var reject = banner.querySelector('[data-consent-reject]');

  var stored = null;
  try {
    stored = localStorage.getItem('ovents_consent');
  } catch (e) {}
  if (stored === 'granted') {
    applyConsent(true);
    return;
  }
  if (stored === 'denied') {
    applyConsent(false);
    return;
  }

  banner.hidden = false;
  banner.setAttribute('aria-hidden', 'false');
  if (accept) {
    accept.addEventListener('click', function (event) {
      event.preventDefault();
      applyConsent(true);
    });
  }
  if (reject) {
    reject.addEventListener('click', function (event) {
      event.preventDefault();
      applyConsent(false);
    });
  }
})();