(function () {
  'use strict';

  document.documentElement.classList.add('xciv-js');

  var body = document.body;
  var menu = document.querySelector('[data-user-menu]');
  var menuToggle = document.querySelector('[data-user-menu-toggle]');
  var menuPanel = document.querySelector('[data-user-menu-panel]');
  var sidebarToggle = document.querySelector('[data-sidebar-toggle]');
  var sidebarBackdrop = document.querySelector('[data-sidebar-backdrop]');
  var productSwitcher = document.querySelector('[data-xciv-product-switcher]');
  var productTrigger = productSwitcher
    ? productSwitcher.querySelector('[data-xciv-product-switcher-trigger]')
    : null;
  var productMenu = productSwitcher
    ? productSwitcher.querySelector('[data-xciv-product-switcher-menu]')
    : null;
  var sidebarDropdown = document.querySelector('[data-xciv-sidebar-dropdown]');
  var sidebarDropdownTrigger = sidebarDropdown
    ? sidebarDropdown.querySelector('[data-xciv-sidebar-dropdown-trigger]')
    : null;
  var sidebarDropdownMenu = sidebarDropdown
    ? sidebarDropdown.querySelector('[data-xciv-sidebar-dropdown-menu]')
    : null;

  function closeUserMenu() {
    if (!menu || !menuToggle || !menuPanel) return;
    menu.classList.remove('is-open');
    menuToggle.setAttribute('aria-expanded', 'false');
    menuPanel.hidden = true;
  }

  function openUserMenu() {
    if (!menu || !menuToggle || !menuPanel) return;
    closeProductSwitcher();
    closeSidebarDropdown();
    menu.classList.add('is-open');
    menuToggle.setAttribute('aria-expanded', 'true');
    menuPanel.hidden = false;
  }

  function closeProductSwitcher() {
    if (!productSwitcher || !productTrigger || !productMenu) return;
    productSwitcher.classList.remove('is-open');
    productTrigger.setAttribute('aria-expanded', 'false');
    productMenu.hidden = true;
  }

  function openProductSwitcher() {
    if (!productSwitcher || !productTrigger || !productMenu) return;
    closeUserMenu();
    closeSidebarDropdown();
    productSwitcher.classList.add('is-open');
    productTrigger.setAttribute('aria-expanded', 'true');
    productMenu.hidden = false;
  }

  function closeSidebarDropdown() {
    if (!sidebarDropdown || !sidebarDropdownTrigger || !sidebarDropdownMenu) return;
    sidebarDropdown.classList.remove('is-open');
    sidebarDropdownTrigger.setAttribute('aria-expanded', 'false');
    sidebarDropdownMenu.hidden = true;
  }

  function openSidebarDropdown() {
    if (!sidebarDropdown || !sidebarDropdownTrigger || !sidebarDropdownMenu) return;
    closeUserMenu();
    closeProductSwitcher();
    sidebarDropdown.classList.add('is-open');
    sidebarDropdownTrigger.setAttribute('aria-expanded', 'true');
    sidebarDropdownMenu.hidden = false;
  }

  if (menuToggle && menuPanel) {
    menuToggle.addEventListener('click', function (event) {
      event.stopPropagation();
      if (menuPanel.hidden) {
        openUserMenu();
      } else {
        closeUserMenu();
      }
    });
  }

  if (productTrigger && productMenu) {
    productTrigger.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      if (productSwitcher.classList.contains('is-open')) {
        closeProductSwitcher();
      } else {
        openProductSwitcher();
      }
    });
  }

  if (sidebarDropdownTrigger && sidebarDropdownMenu) {
    sidebarDropdownTrigger.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      if (sidebarDropdown.classList.contains('is-open')) {
        closeSidebarDropdown();
      } else {
        openSidebarDropdown();
      }
    });
  }

  document.addEventListener('click', function (event) {
    if (menu && !menu.contains(event.target)) {
      closeUserMenu();
    }
    if (productSwitcher && !productSwitcher.contains(event.target)) {
      closeProductSwitcher();
    }
    if (sidebarDropdown && !sidebarDropdown.contains(event.target)) {
      closeSidebarDropdown();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    closeUserMenu();
    closeProductSwitcher();
    closeSidebarDropdown();
    closeSidebar();
  });

  function openSidebar() {
    if (!body.classList.contains('xciv-app')) return;
    body.classList.add('is-sidebar-open');
    if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'true');
    if (sidebarBackdrop) sidebarBackdrop.hidden = false;
  }

  function closeSidebar() {
    body.classList.remove('is-sidebar-open');
    if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'false');
    if (sidebarBackdrop) sidebarBackdrop.hidden = true;
  }

  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', function () {
      if (body.classList.contains('is-sidebar-open')) {
        closeSidebar();
      } else {
        openSidebar();
      }
    });
  }

  if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', closeSidebar);
  }

  document.querySelectorAll('[data-xciv-sidebar] a').forEach(function (link) {
    link.addEventListener('click', function () {
      closeSidebarDropdown();
      closeSidebar();
    });
  });
})();
