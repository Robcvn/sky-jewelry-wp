/**
 * Header menus: the contact dropdown, the Education mega menu and the mobile menu.
 *
 * Each toggle is a <button> with aria-expanded, so screen readers hear whether
 * its panel is open. Escape or a click outside closes whatever is open.
 */
(function () {
  'use strict';

  var header = document.getElementById('site-header');
  if (!header) {
    return;
  }

  /* ---------- Contact dropdown ("Support") ---------- */

  var contactToggle = header.querySelector('[data-contact-toggle]');
  var contactPanel = document.getElementById('contact-dropdown');

  function setContact(open) {
    if (!contactToggle || !contactPanel) {
      return;
    }
    contactToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    contactPanel.hidden = !open;
  }

  if (contactToggle) {
    contactToggle.addEventListener('click', function () {
      setContact(contactPanel.hidden);
    });
  }

  /* ---------- Mega menu (desktop). Hover opens it in CSS; this adds click and keyboard. ---------- */

  var megaItems = header.querySelectorAll('.has-mega');

  function setMega(item, open) {
    item.classList.toggle('is-open', open);
    item.querySelector('.primary-nav__link').setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  megaItems.forEach(function (item) {
    var button = item.querySelector('.primary-nav__link');

    button.addEventListener('click', function () {
      setMega(item, !item.classList.contains('is-open'));
    });

    // Close when keyboard focus leaves the item and its panel.
    item.addEventListener('focusout', function (event) {
      if (!item.contains(event.relatedTarget)) {
        setMega(item, false);
      }
    });
  });

  /* ---------- Mobile menu ---------- */

  var menuToggle = header.querySelector('.menu-toggle');
  var mobileMenu = document.getElementById('mobile-menu');

  function setMobileMenu(open) {
    if (!menuToggle || !mobileMenu) {
      return;
    }
    if (open) {
      // The menu fills the screen below the header, wherever the page is scrolled to.
      mobileMenu.style.setProperty('--menu-top', header.getBoundingClientRect().bottom + 'px');
    } else {
      showSubPanel(null);
    }
    menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    menuToggle.querySelector('.screen-reader-text').textContent = open ? menuToggle.dataset.closeLabel : menuToggle.dataset.openLabel;
    mobileMenu.hidden = !open;
    document.body.classList.toggle('menu-is-open', open);
  }

  // A sub-screen (e.g. Education) slides over the main list; null shows the main list.
  function showSubPanel(id) {
    if (!mobileMenu) {
      return;
    }
    mobileMenu.querySelectorAll('[data-sub-panel]').forEach(function (panel) {
      panel.hidden = panel.id !== id;
    });
    mobileMenu.querySelectorAll('[data-open-panel]').forEach(function (button) {
      button.setAttribute('aria-expanded', button.dataset.openPanel === id ? 'true' : 'false');
    });
  }

  if (menuToggle && mobileMenu) {
    menuToggle.dataset.openLabel = menuToggle.querySelector('.screen-reader-text').textContent;
    menuToggle.dataset.closeLabel = mobileMenu.dataset.closeLabel || 'Close menu';

    menuToggle.addEventListener('click', function () {
      setMobileMenu(mobileMenu.hidden);
    });

    mobileMenu.addEventListener('click', function (event) {
      var open = event.target.closest('[data-open-panel]');
      var back = event.target.closest('[data-close-panel]');

      if (open) {
        showSubPanel(open.dataset.openPanel);
        var panel = document.getElementById(open.dataset.openPanel);
        panel.querySelector('[data-close-panel]').focus();
      }
      if (back) {
        var id = back.closest('[data-sub-panel]').id;
        showSubPanel(null);
        mobileMenu.querySelector('[data-open-panel="' + id + '"]').focus();
      }
    });

    // Switching to the desktop layout closes the mobile menu.
    window.matchMedia('(min-width: 64rem)').addEventListener('change', function (query) {
      if (query.matches) {
        setMobileMenu(false);
      }
    });
  }

  /* ---------- Close on Escape or outside click ---------- */

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') {
      return;
    }
    if (contactPanel && !contactPanel.hidden) {
      setContact(false);
      contactToggle.focus();
    }
    megaItems.forEach(function (item) {
      if (item.classList.contains('is-open')) {
        setMega(item, false);
        item.querySelector('.primary-nav__link').focus();
      }
    });
    if (mobileMenu && !mobileMenu.hidden) {
      setMobileMenu(false);
      menuToggle.focus();
    }
  });

  document.addEventListener('click', function (event) {
    if (contactPanel && !contactPanel.hidden && !event.target.closest('.utility-nav__item')) {
      setContact(false);
    }
    megaItems.forEach(function (item) {
      if (!item.contains(event.target)) {
        setMega(item, false);
      }
    });
  });
})();
