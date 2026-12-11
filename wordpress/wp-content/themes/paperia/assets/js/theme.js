/**
 * Light / dark theme toggle.
 *
 * Saves preference in localStorage and sets data-theme on <html>.
 * Values: light | dark | system
 */
(function () {
  const storageKey = 'paperia-color-scheme';
  const root = document.documentElement;
  const toggle = document.querySelector('[data-theme-toggle]');

  function getStored() {
    return window.localStorage.getItem(storageKey);
  }

  function apply(scheme) {
    root.setAttribute('data-theme', scheme);
  }

  function nextScheme(current) {
    if (current === 'light') {
      return 'dark';
    }
    if (current === 'dark') {
      return 'system';
    }
    return 'light';
  }

  const stored = getStored();
  if (stored === 'light' || stored === 'dark' || stored === 'system') {
    apply(stored);
  }

  if (!toggle) {
    return;
  }

  toggle.addEventListener('click', function () {
    const current = root.getAttribute('data-theme') || 'system';
    const next = nextScheme(current);
    apply(next);
    window.localStorage.setItem(storageKey, next);
  });
})();

/**
 * Sticky header: thinner after the page scrolls.
 *
 * Use separate enter/exit thresholds (hysteresis). Shrinking the sticky
 * header shortens the document, which can lower scrollY enough to flip
 * back to expanded — then expand raises scrollY again (shake near top).
 * The gap must exceed the expanded→scrolled height difference (~28px md+).
 */
(function () {
  const header = document.querySelector('[data-site-header]');

  if (!header) {
    return;
  }

  const enterScrolledAt = 48;
  const exitScrolledAt = 8;
  let isScrolled = false;

  function updateScrolledState() {
    const scrollY = window.scrollY;

    if (!isScrolled && scrollY > enterScrolledAt) {
      isScrolled = true;
      header.classList.add('is-scrolled');
    } else if (isScrolled && scrollY < exitScrolledAt) {
      isScrolled = false;
      header.classList.remove('is-scrolled');
    }
  }

  updateScrolledState();
  window.addEventListener('scroll', updateScrolledState, { passive: true });
})();

/**
 * Mobile primary nav toggle.
 */
(function () {
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-site-nav]');
  const searchToggle = document.querySelector('[data-search-toggle]');
  const searchPanel = document.querySelector('[data-search-panel]');

  if (!toggle || !nav) {
    return;
  }

  function closeSearch() {
    if (!searchToggle || !searchPanel) {
      return;
    }
    searchPanel.setAttribute('hidden', '');
    searchToggle.setAttribute('aria-expanded', 'false');
  }

  function closeNav() {
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute(
      'aria-label',
      toggle.getAttribute('data-label-open') || 'Open menu'
    );
  }

  toggle.addEventListener('click', function () {
    const isOpen = nav.classList.contains('is-open');

    closeSearch();

    if (isOpen) {
      closeNav();
      return;
    }

    nav.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
    toggle.setAttribute(
      'aria-label',
      toggle.getAttribute('data-label-close') || 'Close menu'
    );
  });

  window.addEventListener('resize', function () {
    if (window.matchMedia('(min-width: 48rem)').matches) {
      closeNav();
    }
  });
})();

/**
 * Header search panel toggle.
 * Closes on Escape, scroll, or click outside the panel/button.
 */
(function () {
  const toggle = document.querySelector('[data-search-toggle]');
  const panel = document.querySelector('[data-search-panel]');
  const nav = document.querySelector('[data-site-nav]');
  const navToggle = document.querySelector('[data-nav-toggle]');
  const input = panel ? panel.querySelector('input[type="search"]') : null;

  if (!toggle || !panel) {
    return;
  }

  function isSearchOpen() {
    return !panel.hasAttribute('hidden');
  }

  function closeSearch() {
    if (!isSearchOpen()) {
      return;
    }
    panel.setAttribute('hidden', '');
    toggle.setAttribute('aria-expanded', 'false');
  }

  function closeNav() {
    if (!nav || !navToggle) {
      return;
    }
    nav.classList.remove('is-open');
    navToggle.setAttribute('aria-expanded', 'false');
    navToggle.setAttribute(
      'aria-label',
      navToggle.getAttribute('data-label-open') || 'Open menu'
    );
  }

  toggle.addEventListener('click', function () {
    closeNav();

    if (isSearchOpen()) {
      closeSearch();
      return;
    }

    panel.removeAttribute('hidden');
    toggle.setAttribute('aria-expanded', 'true');

    if (input) {
      input.focus();
    }
  });

  document.addEventListener('click', function (event) {
    if (!isSearchOpen()) {
      return;
    }

    const target = event.target;
    if (!(target instanceof Node)) {
      return;
    }

    // Keep open when interacting with the button or the form itself.
    if (toggle.contains(target) || panel.contains(target)) {
      return;
    }

    closeSearch();
  });

  window.addEventListener(
    'scroll',
    function () {
      closeSearch();
    },
    { passive: true }
  );

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape' || !isSearchOpen()) {
      return;
    }
    closeSearch();
    toggle.focus();
  });
})();

/**
 * Floating cart peek: reveal after add-to-cart, show toast, then collapse.
 */
(function () {
  var visibleFor = 4500;
  var hideTimer = 0;
  var root = null;
  var toast = null;
  var button = null;

  function getRoot() {
    if (!(root instanceof HTMLElement) || !root.isConnected) {
      root = document.querySelector('[data-floating-cart]');
    }

    return root instanceof HTMLElement ? root : null;
  }

  function getToast(cartRoot) {
    if (!(toast instanceof HTMLElement) || !toast.isConnected) {
      toast = cartRoot.querySelector('[data-floating-cart-toast]');
    }

    return toast instanceof HTMLElement ? toast : null;
  }

  function getButton(cartRoot) {
    if (!(button instanceof HTMLAnchorElement) || !button.isConnected) {
      button = cartRoot.querySelector('.floating-cart__button');
    }

    return button instanceof HTMLAnchorElement ? button : null;
  }

  function isHoveredOrFocused(cartRoot) {
    if (cartRoot.matches(':hover') || cartRoot.matches(':focus-within')) {
      return true;
    }

    var active = document.activeElement;
    return active instanceof Node && cartRoot.contains(active);
  }

  function collapse() {
    var cartRoot = getRoot();

    if (!cartRoot) {
      return;
    }

    hideToast(cartRoot);
    cartRoot.classList.remove('is-revealed');
  }

  function scheduleCollapse() {
    window.clearTimeout(hideTimer);
    hideTimer = window.setTimeout(function () {
      var cartRoot = getRoot();

      if (!cartRoot || isHoveredOrFocused(cartRoot)) {
        return;
      }

      collapse();
    }, visibleFor);
  }

  function hideToast(cartRoot) {
    var toastEl = getToast(cartRoot);

    if (!toastEl) {
      return;
    }

    toastEl.classList.remove('is-visible');
    toastEl.hidden = true;
    toastEl.textContent = '';
  }

  function showToast(cartRoot, productName) {
    var toastEl = getToast(cartRoot);
    var config = window.paperiaFloatingCart || {};
    var template = typeof config.addedMessage === 'string' ? config.addedMessage : '';

    if (!toastEl || !template || !productName) {
      return;
    }

    toastEl.hidden = false;
    toastEl.textContent = template.replace('%s', productName);
    window.requestAnimationFrame(function () {
      toastEl.classList.add('is-visible');
    });
  }

  function resolveProductName(trigger) {
    var element = trigger && trigger.jquery ? trigger.get(0) : trigger;

    if (!(element instanceof HTMLElement)) {
      return '';
    }

    var card = element.closest('.product-card');

    if (!(card instanceof HTMLElement)) {
      return '';
    }

    var title = card.querySelector('.product-card__title');

    return title ? title.textContent.replace(/\s+/g, ' ').trim() : '';
  }

  function removeAddedLink(trigger) {
    var element = trigger && trigger.jquery ? trigger.get(0) : trigger;

    if (!(element instanceof HTMLElement) || !element.parentElement) {
      return;
    }

    var link = element.parentElement.querySelector('a.added_to_cart');

    if (link instanceof HTMLAnchorElement) {
      link.remove();
    }
  }

  function updateAriaLabel(cartRoot) {
    var cartButton = getButton(cartRoot);
    var countEl = cartRoot.querySelector('.floating-cart__count');
    var config = window.paperiaFloatingCart || {};
    var labelTemplate = typeof config.cartLabel === 'string' ? config.cartLabel : '';

    if (!(cartButton instanceof HTMLAnchorElement) || !countEl || !labelTemplate) {
      return;
    }

    var countText = countEl.textContent.replace(/\s+/g, ' ').trim();
    cartButton.setAttribute('aria-label', labelTemplate.replace('%d', countText));
  }

  function reveal(productName) {
    var cartRoot = getRoot();

    if (!cartRoot) {
      return;
    }

    cartRoot.classList.remove('is-empty');
    cartRoot.setAttribute('aria-hidden', 'false');
    cartRoot.classList.add('is-revealed');
    showToast(cartRoot, productName);
    scheduleCollapse();

    // Fragments replace the count in the same event turn; refresh the label after.
    window.setTimeout(function () {
      var latest = getRoot();

      if (latest) {
        updateAriaLabel(latest);
      }
    }, 0);
  }

  function onCartInteraction() {
    var cartRoot = getRoot();

    if (!cartRoot || cartRoot.classList.contains('is-empty')) {
      return;
    }

    window.clearTimeout(hideTimer);
    cartRoot.classList.add('is-revealed');
  }

  function onCartLeave() {
    var cartRoot = getRoot();

    if (!cartRoot) {
      return;
    }

    window.setTimeout(function () {
      if (!isHoveredOrFocused(cartRoot)) {
        collapse();
      }
    }, 120);
  }

  function bindUi() {
    var cartRoot = getRoot();

    if (!cartRoot) {
      return;
    }

    cartRoot.addEventListener('mouseenter', onCartInteraction);
    cartRoot.addEventListener('focusin', onCartInteraction);
    cartRoot.addEventListener('mouseleave', onCartLeave);
    cartRoot.addEventListener('focusout', onCartLeave);
  }

  function bindWoo() {
    if (!window.jQuery) {
      return;
    }

    window.jQuery(document.body).on('added_to_cart', function (event, fragments, cartHash, trigger) {
      removeAddedLink(trigger);
      reveal(resolveProductName(trigger));
    });

    window.jQuery(document.body).on('wc_cart_button_updated', function (event, trigger) {
      removeAddedLink(trigger);
    });
  }

  function init() {
    bindUi();
    bindWoo();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
