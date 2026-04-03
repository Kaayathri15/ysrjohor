/**
 * Config
 * -------------------------------------------------------------------------------------
 * ! IMPORTANT: Make sure you clear the browser local storage In order to see the config changes in the template.
 * ! To clear local storage: (https://www.leadshook.com/help/how-to-clear-local-storage-in-google-chrome-browser/).
 */

'use strict';
// Auto theme by local device time: Dark between 19:00 and 07:00 (stateless - no storage)
// Auto theme by local device time: Dark between 19:00 and 07:00 (only if no preference)
try {
  // Check storage first
  var stored = null;
  var tmpl = document.documentElement.getAttribute('data-template');

  // 1. Try Global LocalStorage (Highest Priority)
  try {
    stored = localStorage.getItem('global-theme-mode');
  } catch (e) { }

  // 2. Try Template-specific LocalStorage
  if (!stored && tmpl) {
    try {
      stored = localStorage.getItem('templateCustomizer-' + tmpl + '--Theme');
    } catch (e) { }
  }

  // 3. Try Cookies if LS missing
  if (!stored) {
    var isFront = tmpl && tmpl.indexOf('front') !== -1;
    var cookieName = isFront ? 'front-mode' : 'admin-mode';
    var otherCookie = isFront ? 'admin-mode' : 'front-mode';

    var getCookie = function (name) {
      var match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
      return match ? match[1] : null;
    };

    stored = getCookie(cookieName) || getCookie(otherCookie);
  }

  // Cleanup quotes
  if (stored) stored = stored.replace(/"/g, '');

  // Only apply default if NO stored preference
  if (!stored) {
    const preferredTheme = 'light';
    document.documentElement.setAttribute('data-bs-theme', preferredTheme);
  }
  // If stored is 'system', use OS preference
  else if (stored === 'system') {
    const isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
  }
  // Otherwise, let the stored preference (applied by commonMaster) stand, or apply it here if missed
  else if (stored === 'dark' || stored === 'light') {
    if (document.documentElement.getAttribute('data-bs-theme') !== stored) {
      document.documentElement.setAttribute('data-bs-theme', stored);
    }
  }
} catch (e) { /* no-op */ }
/* JS global variables
 !Please use the hex color code (#000) here. Don't use rgba(), hsl(), etc
*/
window.config = {
  // global color variables for charts except chartjs
  colors: {
    primary: window.Helpers.getCssVar('primary'),
    secondary: window.Helpers.getCssVar('secondary'),
    success: window.Helpers.getCssVar('success'),
    info: window.Helpers.getCssVar('info'),
    warning: window.Helpers.getCssVar('warning'),
    danger: window.Helpers.getCssVar('danger'),
    dark: window.Helpers.getCssVar('dark'),
    black: window.Helpers.getCssVar('pure-black'),
    white: window.Helpers.getCssVar('white'),
    cardColor: window.Helpers.getCssVar('paper-bg'),
    bodyBg: window.Helpers.getCssVar('body-bg'),
    bodyColor: window.Helpers.getCssVar('body-color'),
    headingColor: window.Helpers.getCssVar('heading-color'),
    textMuted: window.Helpers.getCssVar('secondary-color'),
    borderColor: window.Helpers.getCssVar('border-color')
  },
  colors_label: {
    primary: window.Helpers.getCssVar('primary-bg-subtle'),
    secondary: window.Helpers.getCssVar('secondary-bg-subtle'),
    success: window.Helpers.getCssVar('success-bg-subtle'),
    info: window.Helpers.getCssVar('info-bg-subtle'),
    warning: window.Helpers.getCssVar('warning-bg-subtle'),
    danger: window.Helpers.getCssVar('danger-bg-subtle'),
    dark: window.Helpers.getCssVar('dark-bg-subtle')
  },
  fontFamily: window.Helpers.getCssVar('font-family-base'),
  enableMenuLocalStorage: true // Enable menu state with local storage support
};

window.assetsPath = document.documentElement.getAttribute('data-assets-path');
window.baseUrl = document.documentElement.getAttribute('data-base-url') + '/';
window.templateName = document.documentElement.getAttribute('data-template');
