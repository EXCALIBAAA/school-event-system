/*
 * Frontend prototype interactions.
 *
 * Every action updates the page it happens on: rows are added, badges change
 * and totals recalculate. Nothing is uploaded, saved or sent to a server, so
 * the changes disappear when the page is reloaded.
 */
(function () {
    'use strict';

    var modalEl = document.getElementById('app-modal');
    var modal = null;
    var pendingAction = null;

    /* ------------------------------------------------------------ helpers */
    function showToast(message) {
        var container = document.getElementById('toast-container');
        if (!container) {
            window.alert(message);
            return;
        }

        var toastEl = document.createElement('div');
        toastEl.className = 'toast align-items-center text-bg-dark border-0';
        toastEl.setAttribute('role', 'status');
        toastEl.setAttribute('aria-live', 'polite');
        toastEl.innerHTML =
            '<div class="d-flex">' +
            '<div class="toast-body"></div>' +
            '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>' +
            '</div>';
        toastEl.querySelector('.toast-body').textContent = message;
        container.appendChild(toastEl);

        toastEl.addEventListener('hidden.bs.toast', function () {
            toastEl.remove();
        });

        new bootstrap.Toast(toastEl, { delay: 2800 }).show();
    }

    window.demoToast = showToast;

    function money(value) {
        return '₱' + Number(value || 0).toLocaleString('en-PH');
    }

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (c) {
            return '&#' + c.charCodeAt(0) + ';';
        });
    }

    function setBadge(badge, status) {
        if (!badge) {
            return;
        }
        badge.textContent = status;
        badge.className = 'badge-status ' + String(status).toLowerCase();
    }

    function flash(element) {
        if (!element) {
            return;
        }
        element.classList.remove('flash-update');
        void element.offsetWidth;
        element.classList.add('flash-update');
    }

    function updateStat(key, delta) {
        var el = document.querySelector('[data-stat="' + key + '"]');
        if (!el) {
            return;
        }

        var current = parseFloat(el.dataset.value);
        if (isNaN(current)) {
            current = parseFloat(String(el.textContent).replace(/[^0-9.-]/g, '')) || 0;
        }

        // A counter must never drift below zero.
        var next = Math.max(0, current + delta);
        el.dataset.value = next;
        el.textContent = el.dataset.format === 'money' ? money(next) : next.toLocaleString('en-PH');
    }

    function appendRow(bodyId, html) {
        var body = document.getElementById(bodyId);
        if (!body) {
            return null;
        }

        var row = document.createElement('tr');
        row.innerHTML = html;
        body.appendChild(row);
        flash(row);
        return row;
    }

    function fieldNumber(scope, name) {
        var el = scope ? scope.querySelector('[data-field="' + name + '"]') : null;
        if (!el) {
            return 0;
        }
        return parseFloat(String(el.textContent).replace(/[^0-9.-]/g, '')) || 0;
    }

    function setField(scope, name, text) {
        var el = scope ? scope.querySelector('[data-field="' + name + '"]') : null;
        if (el) {
            el.textContent = text;
        }
    }

    function collectParams(el) {
        var params = {};
        Object.keys(el.dataset).forEach(function (key) {
            if (key !== 'action') {
                params[key] = el.dataset[key];
            }
        });
        return params;
    }

    /* -------------------------------------------------------------- modal */
    var MODAL_FORMS = {
        'edit-event': function (trigger) {
            return '<label class="form-label" for="edit-event-title">Event title</label>' +
                '<input class="form-control mb-3" id="edit-event-title" name="title" value="' + escapeHtml(trigger.dataset.title || '') + '">' +
                '<label class="form-label" for="edit-event-fee">Contribution per student</label>' +
                '<div class="input-group mb-3"><span class="input-group-text">₱</span>' +
                '<input class="form-control" id="edit-event-fee" name="fee" type="number" min="1" value="' + (trigger.dataset.fee || 0) + '"></div>' +
                '<label class="form-label" for="edit-event-budget">Proposed budget</label>' +
                '<div class="input-group"><span class="input-group-text">₱</span>' +
                '<input class="form-control" id="edit-event-budget" name="budget" type="number" min="1" value="' + (trigger.dataset.budget || 0) + '"></div>';
        }
    };

    function openModal(options) {
        if (!modal) {
            return false;
        }

        modalEl.querySelector('#app-modal-title').textContent = options.title || 'Confirm';

        var body = modalEl.querySelector('#app-modal-body');
        if (options.html) {
            body.innerHTML = options.html;
        } else {
            body.textContent = options.body || 'Please confirm this action.';
        }

        modalEl.querySelector('#app-modal-confirm').textContent = options.confirmLabel || 'Confirm';
        pendingAction = options.action || null;
        modal.show();

        return true;
    }

    if (modalEl && window.bootstrap) {
        modal = new bootstrap.Modal(modalEl);
        modalEl.querySelector('#app-modal-confirm').addEventListener('click', function () {
            var action = pendingAction;
            pendingAction = null;
            modal.hide();
            if (action) {
                action();
            }
        });
    }

    /* ------------------------------------------------------------ actions */
    var ACTIONS = {};

    ACTIONS['payment-status'] = function (trigger, params) {
        var row = document.querySelector('tr[data-payment="' + params.payment + '"]');
        if (!row) {
            showToast('Payment not found.');
            return;
        }

        setBadge(row.querySelector('.badge-status'), params.status);

        var cell = row.querySelector('[data-row-actions]');
        if (cell) {
            cell.innerHTML = '<span class="text-muted small">—</span>';
        }

        var amount = parseFloat(params.amount || 0);
        if (params.status === 'Verified') {
            updateStat('verified-total', amount);
        }
        updateStat('pending-count', -1);

        flash(row);
        showToast('Payment ' + String(params.status).toLowerCase() + '.');
    };

    ACTIONS['toggle-user'] = function (trigger, params) {
        var row = document.querySelector('tr[data-user="' + params.user + '"]');
        if (!row) {
            return;
        }

        var badge = row.querySelector('.badge-status');
        var next = badge.textContent.trim() === 'Active' ? 'Inactive' : 'Active';

        setBadge(badge, next);
        trigger.textContent = next === 'Active' ? 'Deactivate' : 'Activate';
        flash(row);

        showToast('Account ' + (next === 'Active' ? 'activated' : 'deactivated') + '.');
    };

    ACTIONS['decide-event'] = function (trigger, params) {
        var card = document.querySelector('[data-approval-card="' + params.event + '"]');
        if (!card) {
            showToast('Proposal not found.');
            return;
        }

        setBadge(card.querySelector('.badge-status'), params.status);

        var reviewed = document.getElementById('reviewed-rows');
        if (reviewed) {
            var placeholder = reviewed.querySelector('.empty-state');
            if (placeholder) {
                var placeholderRow = placeholder.closest('tr');
                if (placeholderRow) {
                    placeholderRow.remove();
                }
            }

            var row = document.createElement('tr');
            row.innerHTML =
                '<td>' + escapeHtml(params.title) + '</td>' +
                '<td>' + escapeHtml(params.date) + '</td>' +
                '<td><span class="badge-status ' + String(params.status).toLowerCase() + '">' + escapeHtml(params.status) + '</span></td>';
            reviewed.appendChild(row);
            flash(row);
        }

        if (card.parentNode) {
            card.parentNode.removeChild(card);
        }
        updateStat('pending-events', -1);

        showToast('Proposal ' + String(params.status).toLowerCase() + '.');
    };

    ACTIONS['decide-liquidation'] = function (trigger, params) {
        var card = document.querySelector('[data-review-card="' + params.event + '"]');
        if (!card) {
            showToast('Report not found.');
            return;
        }

        setBadge(card.querySelector('.badge-status'), params.status);

        var history = document.getElementById('review-history');
        if (history) {
            var emptyNote = history.querySelector('p.text-muted');
            if (emptyNote) {
                emptyNote.remove();
            }

            var item = document.createElement('div');
            item.className = 'd-flex justify-content-between align-items-center py-2 border-bottom';
            item.innerHTML =
                '<div><strong class="d-block">' + escapeHtml(params.title) + '</strong>' +
                '<small class="text-muted">Balance ' + escapeHtml(params.balance || '') + '</small></div>' +
                '<span class="badge-status ' + String(params.status).toLowerCase() + '">' + escapeHtml(params.status) + '</span>';
            history.appendChild(item);
            flash(item);
        }

        if (card.parentNode) {
            card.parentNode.removeChild(card);
        }
        updateStat('review-pending', -1);

        showToast(params.status === 'Approved'
            ? 'Liquidation report approved.'
            : 'Liquidation report returned for correction.');
    };

    ACTIONS['submit-report'] = function (trigger, params) {
        var card = document.querySelector('[data-report-card="' + params.report + '"]');
        if (!card) {
            showToast('Report not found.');
            return;
        }

        setBadge(card.querySelector('.badge-status'), 'Submitted');

        var actions = card.querySelector('[data-report-actions]');
        if (actions) {
            actions.innerHTML = '<span class="text-muted small"><i class="bi bi-hourglass-split"></i> Waiting for administrator review.</span>';
        }

        flash(card);
        showToast('Liquidation report submitted.');
    };

    ACTIONS['pay-contribution'] = function (trigger, params) {
        var scope = document.querySelector('[data-event-scope="' + params.event + '"]');
        var button = (scope && scope.querySelector('[data-action="pay-contribution"]')) || trigger;
        var fee = parseFloat(params.fee || 0);

        // The event details page tracks what is still owed. The event list
        // does not, so it only marks the button as used.
        var tracked = scope && scope.querySelector('[data-field="remaining"]');

        if (tracked) {
            var remaining = fieldNumber(scope, 'remaining');
            if (remaining <= 0) {
                showToast('This contribution is already settled.');
                return;
            }
            fee = Math.min(fee, remaining);
        }

        if (button) {
            button.disabled = true;
            button.innerHTML = '<i class="bi bi-check2"></i> Payment submitted';
        }

        if (tracked) {
            var pending = fieldNumber(scope, 'pending') + fee;
            var remainingAfter = Math.max(fieldNumber(scope, 'remaining') - fee, 0);
            var settled = fieldNumber(scope, 'settled') + fee;
            var total = parseFloat(scope.dataset.fee) || (settled + remainingAfter);

            setField(scope, 'pending', money(pending));
            setField(scope, 'remaining', money(remainingAfter));
            setField(scope, 'settled', money(settled));

            // The bar always shows settled money, the same value as the label.
            var progress = scope.querySelector('[data-field="progress"]');
            if (progress) {
                var percent = total > 0 ? Math.min(100, (settled / total) * 100) : 0;
                progress.style.width = percent + '%';
            }
        }

        flash(scope || trigger);
        showToast('Payment submitted for ' + (params.title || 'the event') + '.');
    };

    ACTIONS['edit-event'] = function (trigger, params) {
        var titleInput = document.getElementById('edit-event-title');
        var feeInput = document.getElementById('edit-event-fee');
        var budgetInput = document.getElementById('edit-event-budget');

        if (!titleInput) {
            showToast('The edit form is unavailable.');
            return;
        }

        var title = titleInput.value.trim() || trigger.dataset.title || '';
        var fee = parseFloat(feeInput.value) || 0;
        var budget = parseFloat(budgetInput.value) || 0;

        var scopes = document.querySelectorAll(
            '[data-post-id="' + params.event + '"], [data-event-scope="' + params.event + '"]'
        );

        scopes.forEach(function (scope) {
            setField(scope, 'title', title);
            setField(scope, 'fee', money(fee) + ' contribution');
            setField(scope, 'budget', money(budget) + ' budget');
            flash(scope);
        });

        trigger.dataset.title = title;
        trigger.dataset.fee = fee;
        trigger.dataset.budget = budget;

        showToast('Event updated.');
    };

    /* -------------------------------------------------------- form actions */
    var FORM_ACTIONS = {};

    /**
     * Keep the amount field in step with the selected event.
     *
     * Every option carries the amount that is still outstanding for that
     * event, so the field is filled in and capped automatically.
     */
    function syncPaymentAmount(form) {
        var select = form ? form.querySelector('[name="event"]') : null;
        var amount = form ? form.querySelector('[name="amount"]') : null;

        if (!select || !amount) {
            return;
        }

        var option = select.options[select.selectedIndex];
        var fee = option ? option.dataset.fee : '';

        if (fee !== undefined && fee !== '') {
            amount.value = fee;
            amount.max = fee;
        }
    }

    FORM_ACTIONS['submit-payment'] = function (form, data) {
        var select = form.querySelector('[name="event"]');
        var option = select && select.options[select.selectedIndex];
        var eventTitle = option ? option.textContent.split('—')[0].trim() : 'Event';
        var amount = parseFloat(data.get('amount')) || 0;
        var reference = (data.get('reference') || '').trim();
        var amountInput = form.querySelector('[name="amount"]');
        var limit = amountInput ? parseFloat(amountInput.max) : NaN;

        if (!reference) {
            showToast('Please enter a reference number.');
            return;
        }

        if (amount <= 0) {
            showToast('Please enter an amount greater than zero.');
            return;
        }

        if (!isNaN(limit) && amount > limit) {
            showToast('The amount cannot exceed the remaining balance.');
            return;
        }

        appendRow('student-payments',
            '<td>' + escapeHtml(eventTitle) + '</td>' +
            '<td>' + escapeHtml(reference) + '</td>' +
            '<td>' + money(amount) + '</td>' +
            '<td><span class="badge-status pending">Pending</span></td>');

        updateStat('pending-total', amount);
        updateStat('payment-records', 1);

        form.reset();
        syncPaymentAmount(form);
        showToast('Payment submitted for ' + eventTitle + '.');
    };

    FORM_ACTIONS['update-profile'] = function (form, data) {
        var name = (data.get('name') || '').trim();
        var email = (data.get('email') || '').trim();

        if (!name) {
            showToast('Please enter your name.');
            return;
        }

        document.querySelectorAll('[data-field="profile-name"]').forEach(function (el) {
            el.textContent = name;
        });
        document.querySelectorAll('[data-field="profile-email"]').forEach(function (el) {
            el.textContent = email;
        });
        document.querySelectorAll('[data-field="avatar"]').forEach(function (el) {
            el.textContent = name.charAt(0).toUpperCase();
        });

        showToast('Profile updated.');
    };

    FORM_ACTIONS['create-proposal'] = function (form, data) {
        var title = (data.get('title') || '').trim();
        var description = (data.get('description') || '').trim();
        var venue = (data.get('venue') || '').trim();
        var date = data.get('date') || '';
        var fee = parseFloat(data.get('fee')) || 0;
        var students = parseFloat(data.get('students')) || 0;
        var budget = parseFloat(data.get('budget')) || 0;
        var attachments = window.demoAttachments || [];
        var preview = document.getElementById('proposal-preview');

        if (!title) {
            showToast('Please enter an event title.');
            return;
        }

        if (preview) {
            var cover = attachments.length
                ? '<img src="' + attachments[0].url + '" alt="" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;">'
                : '';

            preview.innerHTML =
                '<div class="d-flex align-items-center gap-2 mt-4 mb-2">' +
                '<i class="bi bi-eye text-accent"></i>' +
                '<strong>Your new proposal (preview)</strong>' +
                '</div>' +
                '<div class="card post-card">' +
                '<div class="post-head">' +
                '<div class="post-avatar">' + escapeHtml(form.dataset.initials || 'ML') + '</div>' +
                '<div class="flex-grow-1">' +
                '<div class="d-flex align-items-center gap-2"><strong>' + escapeHtml(form.dataset.initialsName || 'You') + '</strong><span class="badge-status active">Faculty</span></div>' +
                '<div class="post-meta">Just now · New proposal</div>' +
                '</div>' +
                '<span class="badge-status pending">Pending</span>' +
                '</div>' +
                '<div class="post-cover post-cover-vermilion">' + cover +
                '<div class="post-cover-text"><span class="post-cover-kicker">New proposal</span><h3>' + escapeHtml(title) + '</h3></div>' +
                '</div>' +
                '<div class="post-body">' +
                '<p class="mb-3">' + escapeHtml(description) + '</p>' +
                '<div class="post-chips">' +
                '<span class="post-chip"><i class="bi bi-calendar-event"></i>' + escapeHtml(date) + '</span>' +
                '<span class="post-chip"><i class="bi bi-geo-alt"></i>' + escapeHtml(venue) + '</span>' +
                '<span class="post-chip"><i class="bi bi-people"></i>' + students + ' students</span>' +
                '<span class="post-chip"><i class="bi bi-cash"></i>' + money(fee) + ' contribution</span>' +
                '<span class="post-chip"><i class="bi bi-wallet2"></i>' + money(budget) + ' budget</span>' +
                '</div></div></div>';

            flash(preview.querySelector('.post-card'));
        }

        form.reset();
        showToast('Proposal posted — shown here as a preview only.');
    };

    FORM_ACTIONS['record-expense'] = function (form, data) {
        var select = form.querySelector('[name="event"]');
        var eventTitle = select && select.options[select.selectedIndex]
            ? select.options[select.selectedIndex].textContent.trim()
            : 'Event';
        var item = (data.get('item') || '').trim();
        var category = data.get('category') || '';
        var amount = parseFloat(data.get('amount')) || 0;

        if (amount <= 0) {
            showToast('Please enter an amount greater than zero.');
            return;
        }

        appendRow('expense-rows',
            '<td>' + escapeHtml(eventTitle) + '</td>' +
            '<td>' + escapeHtml(item) + '<div class="event-meta">Just now</div></td>' +
            '<td>' + escapeHtml(category) + '</td>' +
            '<td class="text-end">' + money(amount) + '</td>');

        updateStat('total-expenses', amount);
        updateStat('expense-records', 1);

        form.reset();
        showToast('Expense recorded.');
    };

    FORM_ACTIONS['create-user'] = function (form, data) {
        var name = (data.get('name') || '').trim();
        var email = (data.get('email') || '').trim();
        var role = data.get('role') || 'Student';
        var id = 'new-' + Date.now();

        var row = appendRow('user-rows',
            '<td><strong>' + escapeHtml(name) + '</strong><div class="event-meta">' + escapeHtml(email) + '</div></td>' +
            '<td>' + escapeHtml(role) + '</td>' +
            '<td><span class="badge-status active">Active</span></td>' +
            '<td class="text-end"><button class="btn btn-sm btn-outline-secondary" data-action="toggle-user" data-user="' + id + '">Deactivate</button></td>');

        if (row) {
            row.dataset.user = id;
        }

        updateStat('count-' + role.toLowerCase(), 1);

        form.reset();
        showToast('Account created.');
    };

    FORM_ACTIONS['post-announcement'] = function (form, data) {
        var message = (data.get('message') || '').trim();
        var audience = data.get('audience') || 'All';

        if (!message) {
            showToast('Please write an announcement.');
            return;
        }

        var item = document.createElement('div');
        item.className = 'note-item';
        item.innerHTML =
            '<i class="bi bi-megaphone"></i>' +
            '<div class="flex-grow-1">' +
            '<div>' + escapeHtml(message) + '</div>' +
            '<div class="d-flex justify-content-between">' +
            '<small class="text-muted">To: ' + escapeHtml(audience) + '</small>' +
            '<small class="text-muted">Just now</small>' +
            '</div></div>';

        var list = document.getElementById('announcement-list');
        if (list) {
            var emptyNote = list.querySelector('p.text-muted');
            if (emptyNote) {
                emptyNote.remove();
            }

            list.insertBefore(item, list.firstChild);
            flash(item);
        }

        var count = document.getElementById('notification-count');
        if (count) {
            count.textContent = parseInt(count.textContent || '0', 10) + 1;
        }

        form.reset();
        showToast('Announcement posted.');
    };

    /* ----------------------------------------------------------- listeners */
    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-action]');
        if (trigger) {
            event.preventDefault();

            var action = ACTIONS[trigger.dataset.action];
            if (!action) {
                showToast('That action is not available.');
                return;
            }

            var params = collectParams(trigger);

            if (trigger.dataset.confirm) {
                openModal({
                    title: trigger.dataset.modalTitle || 'Please confirm',
                    body: trigger.dataset.confirm,
                    confirmLabel: trigger.dataset.modalConfirm || 'Confirm',
                    action: function () {
                        action(trigger, params);
                    }
                });
                return;
            }

            if (trigger.dataset.modalForm && MODAL_FORMS[trigger.dataset.modalForm]) {
                openModal({
                    title: trigger.dataset.modalTitle || 'Edit',
                    html: MODAL_FORMS[trigger.dataset.modalForm](trigger),
                    confirmLabel: trigger.dataset.modalConfirm || 'Save changes',
                    action: function () {
                        action(trigger, params);
                    }
                });
                return;
            }

            action(trigger, params);
            return;
        }

        var demo = event.target.closest('[data-demo]');
        if (!demo) {
            return;
        }

        if (demo.tagName === 'A' && demo.getAttribute('href') && demo.getAttribute('href') !== '#') {
            return;
        }

        event.preventDefault();
        showToast(demo.dataset.demo || 'Done.');
    });

    document.addEventListener('submit', function (event) {
        var form = event.target.closest('form[data-action-form]');
        if (form) {
            event.preventDefault();

            var handler = FORM_ACTIONS[form.dataset.actionForm];
            if (handler) {
                handler(form, new FormData(form));
            } else {
                showToast('That action is not available.');
            }
            return;
        }

        var demoForm = event.target.closest('form[data-demo]');
        if (demoForm) {
            event.preventDefault();
            showToast(demoForm.dataset.demoMessage || 'Saved (demo only — nothing is stored).');

            if (demoForm.dataset.reset !== 'false') {
                demoForm.reset();
            }
        }
    });

    /* ------------------------------------------- payment amount + selects */
    document.querySelectorAll('form[data-action-form="submit-payment"]').forEach(function (form) {
        syncPaymentAmount(form);

        var select = form.querySelector('[name="event"]');
        if (select) {
            select.addEventListener('change', function () {
                syncPaymentAmount(form);
            });
        }
    });

    /* ---------------------------------------------------- image attachments */
    (function () {
        var input = document.getElementById('event-images');
        var preview = document.getElementById('image-preview');
        var countLabel = document.getElementById('image-count');
        var coverImage = document.getElementById('cover-preview-image');
        var coverFallback = document.getElementById('cover-preview-fallback');

        if (!input || !preview) {
            return;
        }

        var files = [];

        function formatSize(bytes) {
            if (bytes < 1024) {
                return bytes + ' B';
            }
            if (bytes < 1024 * 1024) {
                return (bytes / 1024).toFixed(1) + ' KB';
            }
            return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
        }

        function render() {
            preview.innerHTML = '';

            files.forEach(function (file, index) {
                var item = document.createElement('div');
                item.className = 'attachment-thumb';
                item.innerHTML =
                    '<img src="" alt="">' +
                    '<button class="attachment-remove" type="button" aria-label="Remove image">&times;</button>' +
                    '<div class="attachment-meta">' +
                    '<span class="attachment-name"></span>' +
                    '<small class="attachment-size"></small>' +
                    '</div>';

                item.querySelector('img').src = file.url;
                item.querySelector('img').alt = file.name;
                item.querySelector('.attachment-name').textContent = file.name;
                item.querySelector('.attachment-size').textContent =
                    formatSize(file.size) + (index === 0 ? ' · Cover' : '');

                item.querySelector('.attachment-remove').addEventListener('click', function () {
                    URL.revokeObjectURL(file.url);
                    files.splice(index, 1);
                    render();
                });

                preview.appendChild(item);
            });

            window.demoAttachments = files;

            if (countLabel) {
                countLabel.textContent = files.length
                    ? files.length + ' image' + (files.length > 1 ? 's' : '') + ' attached'
                    : 'No images attached yet';
            }

            if (coverImage && coverFallback) {
                if (files.length) {
                    coverImage.src = files[0].url;
                    coverImage.hidden = false;
                    coverFallback.hidden = true;
                } else {
                    coverImage.removeAttribute('src');
                    coverImage.hidden = true;
                    coverFallback.hidden = false;
                }
            }
        }

        input.addEventListener('change', function () {
            Array.prototype.forEach.call(input.files, function (file) {
                if (file.type.indexOf('image/') !== 0) {
                    return;
                }
                files.push({ name: file.name, size: file.size, url: URL.createObjectURL(file) });
            });

            input.value = '';
            render();
        });

        var form = input.closest('form');
        if (form) {
            form.addEventListener('reset', function () {
                files.forEach(function (file) {
                    URL.revokeObjectURL(file.url);
                });
                files = [];
                render();
            });
        }

        render();
    })();

    /* ------------------------------------------------------------- filters */
    document.querySelectorAll('[data-filter]').forEach(function (input) {
        input.addEventListener('input', function () {
            var query = input.value.toLowerCase().trim();
            document.querySelectorAll(input.dataset.filter + ' [data-filter-item]').forEach(function (item) {
                item.hidden = query !== '' && item.textContent.toLowerCase().indexOf(query) === -1;
            });
        });
    });
})();
