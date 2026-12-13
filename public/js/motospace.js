(function () {
    'use strict';

    var body = document.body;
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    // 1. Sticky Navbar scroll state
    var navbar = document.getElementById('ms-navbar');
    if (navbar) {
        var syncScrollState = function () {
            if (window.scrollY > 12) {
                navbar.classList.add('is-scrolled');
            } else {
                navbar.classList.remove('is-scrolled');
            }
        };
        syncScrollState();
        window.addEventListener('scroll', syncScrollState, { passive: true });
    }

    // 2. Responsive Mobile Navigation Toggle
    var mobileToggle = document.getElementById('ms-mobile-toggle');
    var mobileMenu = document.getElementById('ms-mobile-menu');
    if (mobileToggle && mobileMenu) {
        var setMenuOpen = function (open) {
            mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            mobileMenu.hidden = !open;
        };

        mobileToggle.addEventListener('click', function () {
            var isOpen = mobileToggle.getAttribute('aria-expanded') === 'true';
            setMenuOpen(!isOpen);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !mobileMenu.hidden) {
                setMenuOpen(false);
                mobileToggle.focus();
            }
        });
    }

    // 3. Search Form Submit Loading State
    var searchForm = document.getElementById('ms-vehicle-search-form');
    var searchSubmit = document.getElementById('ms-search-submit');
    if (searchForm && searchSubmit) {
        searchForm.addEventListener('submit', function () {
            searchSubmit.classList.add('is-loading');
            searchSubmit.setAttribute('aria-busy', 'true');
        });
    }

    // 4. Toast Notification Helper
    var toastEl = document.getElementById('ms-toast');
    var toastTimer = null;
    var showToast = function (message, linkUrl, linkLabel) {
        if (!toastEl) {
            return;
        }

        toastEl.textContent = '';
        var textSpan = document.createElement('span');
        textSpan.textContent = message;
        toastEl.appendChild(textSpan);

        if (linkUrl && linkLabel) {
            toastEl.appendChild(document.createTextNode(' '));
            var link = document.createElement('a');
            link.href = linkUrl;
            link.textContent = linkLabel;
            toastEl.appendChild(link);
        }

        toastEl.hidden = false;
        if (toastTimer) {
            clearTimeout(toastTimer);
        }
        toastTimer = setTimeout(function () {
            toastEl.hidden = true;
        }, 4200);
    };

    // 5. Session-Backed Compare Toggle
    var compareUrl = body.getAttribute('data-compare-url');
    var navCompareBadge = document.getElementById('ms-nav-compare-badge');
    var compareTray = document.getElementById('ms-compare-tray');
    var compareTrayCount = document.getElementById('ms-compare-tray-count');
    var compareTrayLabel = document.getElementById('ms-compare-tray-label');

    var syncCompareUi = function (compareIds) {
        var count = Array.isArray(compareIds) ? compareIds.length : 0;

        if (navCompareBadge) {
            navCompareBadge.textContent = String(count);
            navCompareBadge.classList.toggle('is-hidden', count === 0);
        }

        if (compareTray && compareTrayCount && compareTrayLabel) {
            compareTrayCount.textContent = String(count);
            compareTrayLabel.textContent = (count === 1 ? 'vehicle' : 'vehicles') + ' selected for comparison';
            compareTray.classList.toggle('is-visible', count > 0);
        }

        document.querySelectorAll('[data-compare-toggle]').forEach(function (button) {
            var id = button.getAttribute('data-vehicle-id');
            var selected = compareIds.indexOf(id) !== -1;
            button.classList.toggle('is-selected', selected);
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
            var labelEl = button.querySelector('.ms-compare-btn-text');
            if (labelEl) {
                labelEl.textContent = selected ? 'In Compare' : 'Compare';
            }
        });
    };

    document.addEventListener('click', function (event) {
        var compareBtn = event.target.closest('[data-compare-toggle]');
        if (compareBtn && compareUrl) {
            var vehicleId = compareBtn.getAttribute('data-vehicle-id');
            if (!vehicleId) {
                return;
            }

            compareBtn.disabled = true;
            fetch(compareUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ vehicle_id: vehicleId })
            })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (result.data && Array.isArray(result.data.compare_ids)) {
                        syncCompareUi(result.data.compare_ids);
                    }
                    if (result.data && result.data.message) {
                        showToast(result.data.message);
                    }
                })
                .catch(function () {
                    showToast('Unable to update comparison list right now.');
                })
                .finally(function () {
                    compareBtn.disabled = false;
                });

            return;
        }

        var favBtn = event.target.closest('[data-favorite-toggle]');
        var favoriteUrl = body.getAttribute('data-favorite-url');
        if (favBtn && favoriteUrl) {
            var favVehicleId = favBtn.getAttribute('data-vehicle-id');
            if (!favVehicleId) {
                return;
            }

            favBtn.disabled = true;
            fetch(favoriteUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ vehicle_id: favVehicleId })
            })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { status: response.status, data: data };
                    });
                })
                .then(function (result) {
                    if (result.status === 401 && result.data) {
                        showToast(result.data.message, result.data.login_url, 'View Login Preview');
                        return;
                    }
                    if (result.data && result.data.saved) {
                        favBtn.classList.add('is-active');
                        favBtn.setAttribute('aria-pressed', 'true');
                    }
                    if (result.data && result.data.message) {
                        showToast(result.data.message);
                    }
                })
                .catch(function () {
                    showToast('Unable to process favorite request right now.');
                })
                .finally(function () {
                    favBtn.disabled = false;
                });

            return;
        }

        var dismissBtn = event.target.closest('[data-dismiss-flash]');
        if (dismissBtn) {
            var wrap = dismissBtn.closest('.ms-flash-wrap');
            if (wrap) {
                wrap.remove();
            }
        }
    });
})();
