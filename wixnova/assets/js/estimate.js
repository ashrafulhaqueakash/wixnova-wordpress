/* Wixnova — Estimate Calculator (v2.0.18).
 * Ported from the live redesign site (wixnova.store/redesign/estimate/),
 * refreshed to the live page's current state (checked 2026-12-07):
 * Tool A is a 3-step project-estimate wizard. Services are one-time OR
 * monthly, each with several quantity steppers and add-ons that are
 * either fixed-price checkboxes or per-unit steppers, each one-time or
 * monthly — the summary shows a Monthly total and/or a One-time total.
 * Tool B is a monthly package builder: budget slider $1,000–$12,000
 * with a live "best fit", plans (Essentials $2,495 / Growth $4,995 /
 * Full Growth Package Custom = $0), monthly + one-time add-ons, and a
 * 0/10/15% commitment discount on plan + monthly add-ons (both the
 * discount and the monthly total are rounded to whole dollars, as on
 * the live site). All prices come from the widget's Elementor controls
 * via data attributes / input values — nothing is hardcoded here.
 * The wizard form submits via admin-ajax (wixnovaEstimate.ajaxUrl) and
 * is stored as an `estimate_request` post. Works without GSAP/Lenis. */
(function () {
    'use strict';
    var w = window;

    function money(n) {
        return '$' + Number(n || 0).toLocaleString('en-US');
    }
    function qa(sel, scope) {
        return Array.prototype.slice.call((scope || document).querySelectorAll(sel));
    }
    function el(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) { n.className = cls; }
        if (text !== undefined && text !== null) { n.textContent = text; }
        return n;
    }

    /* ---------------- Tool A: Project Estimate wizard ---------------- */
    qa('[data-est-wizard]').forEach(function (wiz) {
        var panels = qa('[data-est-panel]', wiz);
        var dots = qa('[data-est-step-dot]', wiz);
        var summaryService = wiz.querySelector('[data-est-sum-service]');
        var summaryLines = wiz.querySelector('[data-est-sum-lines]');
        var monthlyRow = wiz.querySelector('[data-est-sum-monthly-row]');
        var monthlyTotal = wiz.querySelector('[data-est-sum-monthly]');
        var onetimeRow = wiz.querySelector('[data-est-sum-onetime-row]');
        var onetimeTotal = wiz.querySelector('[data-est-sum-onetime]');
        var formSummary = wiz.querySelector('[data-est-form-summary]');
        var formMsg = wiz.querySelector('[data-est-form-msg]');
        var form = wiz.querySelector('[data-est-form]');
        var step2Sub = wiz.querySelector('[data-est-step2-sub]');
        var optionsBox = wiz.querySelector('[data-est-options]');
        var step = 1;
        var service = null;      /* parsed config of the chosen service */
        var qtys = [];           /* counts, one per service quantity */
        var fixedAddons = {};    /* label -> { price, billing } */
        var qtyAddons = {};      /* label -> { count, price, billing } */

        function serviceCfg() {
            var checked = wiz.querySelector('input[data-est-service]:checked');
            if (!checked) { return null; }
            try { return JSON.parse(checked.getAttribute('data-est-service')); }
            catch (e) { return null; }
        }
        function calc() {
            if (!service) { return { monthly: 0, onetime: 0, lines: [] }; }
            var monthly = 0, onetime = 0;
            var lines = [];
            var baseLine = { label: service.name + ' (base)', price: service.base, billing: service.billing };
            lines.push(baseLine);
            if (service.billing === 'monthly') { monthly += service.base; } else { onetime += service.base; }
            (service.quantities || []).forEach(function (q, i) {
                var n = qtys[i] || 0;
                var price = n * q.price;
                lines.push({ label: q.label + ' × ' + n, price: price, billing: service.billing });
                if (service.billing === 'monthly') { monthly += price; } else { onetime += price; }
            });
            Object.keys(fixedAddons).forEach(function (label) {
                var a = fixedAddons[label];
                lines.push({ label: label, price: a.price, billing: a.billing });
                if (a.billing === 'monthly') { monthly += a.price; } else { onetime += a.price; }
            });
            Object.keys(qtyAddons).forEach(function (label) {
                var a = qtyAddons[label];
                var price = a.count * a.price;
                lines.push({ label: label + ' × ' + a.count, price: price, billing: a.billing });
                if (a.billing === 'monthly') { monthly += price; } else { onetime += price; }
            });
            return { monthly: monthly, onetime: onetime, lines: lines };
        }
        function renderSummary() {
            var c = calc();
            if (summaryService) { summaryService.textContent = service ? service.name : '—'; }
            if (summaryLines) {
                summaryLines.innerHTML = '';
                c.lines.forEach(function (l) {
                    var li = el('li');
                    li.appendChild(el('span', null, l.label));
                    li.appendChild(el('b', null, money(l.price) + (l.billing === 'monthly' ? '/mo' : '')));
                    summaryLines.appendChild(li);
                });
            }
            if (monthlyRow) { monthlyRow.style.display = c.monthly > 0 ? '' : 'none'; }
            if (monthlyTotal) { monthlyTotal.textContent = money(c.monthly) + '/mo'; }
            if (onetimeRow) { onetimeRow.style.display = c.onetime > 0 ? '' : 'none'; }
            if (onetimeTotal) { onetimeTotal.textContent = money(c.onetime); }
            if (formSummary && service) {
                var parts = [];
                (service.quantities || []).forEach(function (q, i) {
                    var n = qtys[i] || 0;
                    if (n > 0) { parts.push(n + ' ' + (q.unit || 'units') + ' (' + q.label + ')'); }
                });
                Object.keys(fixedAddons).forEach(function (label) { parts.push(label); });
                Object.keys(qtyAddons).forEach(function (label) {
                    if (qtyAddons[label].count > 0) { parts.push(qtyAddons[label].count + ' × ' + label); }
                });
                var totalText = '';
                if (c.monthly > 0) { totalText += money(c.monthly) + '/mo'; }
                if (c.onetime > 0) { totalText += (totalText ? ' + ' : '') + money(c.onetime) + ' one-time'; }
                formSummary.textContent = service.name + (parts.length ? ' — ' + parts.join(', ') : '') + ' — Estimated ' + totalText;
            }
        }
        function makeStepper(min, max, value, onChange) {
            var row = el('div', 'est-stepper');
            var minus = el('button', 'est-step-btn', '−');
            minus.type = 'button';
            minus.setAttribute('aria-label', 'Decrease');
            var input = el('input', 'est-step-val');
            input.type = 'text';
            input.inputMode = 'numeric';
            input.value = String(value);
            input.setAttribute('aria-label', 'Quantity');
            var plus = el('button', 'est-step-btn', '+');
            plus.type = 'button';
            plus.setAttribute('aria-label', 'Increase');
            function set(v) {
                v = Math.max(min, Math.min(max, isNaN(v) ? min : v));
                input.value = String(v);
                onChange(v);
            }
            minus.addEventListener('click', function () { set((parseInt(input.value, 10) || 0) - 1); });
            plus.addEventListener('click', function () { set((parseInt(input.value, 10) || 0) + 1); });
            input.addEventListener('change', function () { set(parseInt(input.value, 10)); });
            row.appendChild(minus); row.appendChild(input); row.appendChild(plus);
            return row;
        }
        function renderStep2() {
            if (!service || !optionsBox) { return; }
            optionsBox.innerHTML = '';
            if (step2Sub) {
                step2Sub.textContent = service.name + ' — base ' + money(service.base) +
                    (service.billing === 'monthly' ? '/mo' : ' one-time') + ' included.';
            }
            /* Quantity steppers. */
            (service.quantities || []).forEach(function (q, i) {
                var qWrap = el('div', 'est-qty');
                var left = el('div');
                var qLabel = el('span', 'est-field-label', q.label + ' — ' + money(q.price) + ' each' +
                    (service.billing === 'monthly' ? '/mo' : ''));
                left.appendChild(qLabel);
                if (q.note) { left.appendChild(el('span', 'est-qty-note', q.note)); }
                qWrap.appendChild(left);
                qWrap.appendChild(makeStepper(q.min, q.max, qtys[i] || 0, function (v) {
                    qtys[i] = v;
                    renderSummary();
                }));
                optionsBox.appendChild(qWrap);
            });
            /* Add-ons: fixed checkboxes and per-unit steppers. */
            var addons = service.addons || [];
            var fixed = addons.filter(function (a) { return a.kind !== 'qty'; });
            var qty = addons.filter(function (a) { return a.kind === 'qty'; });
            if (fixed.length) {
                optionsBox.appendChild(el('p', 'est-field-label wix-mt-6', 'Optional add-ons'));
                fixed.forEach(function (a) {
                    var lab = el('label', 'est-check');
                    var cb = document.createElement('input');
                    cb.type = 'checkbox';
                    cb.checked = !!fixedAddons[a.label];
                    var nm = el('span', 'est-check-name', a.label);
                    var pr = el('b', 'est-check-price', '+ ' + money(a.price) + (a.billing === 'monthly' ? '/mo' : ''));
                    cb.addEventListener('change', function () {
                        if (cb.checked) {
                            fixedAddons[a.label] = { price: a.price, billing: a.billing };
                            pr.textContent = 'Included';
                        } else {
                            delete fixedAddons[a.label];
                            pr.textContent = '+ ' + money(a.price) + (a.billing === 'monthly' ? '/mo' : '');
                        }
                        renderSummary();
                    });
                    if (cb.checked) { pr.textContent = 'Included'; }
                    lab.appendChild(cb); lab.appendChild(nm); lab.appendChild(pr);
                    optionsBox.appendChild(lab);
                });
            }
            qty.forEach(function (a) {
                var qWrap = el('div', 'est-qty');
                var left = el('div');
                left.appendChild(el('span', 'est-field-label', a.label + ' — ' + money(a.price) + ' each' +
                    (a.billing === 'monthly' ? '/mo' : '')));
                qWrap.appendChild(left);
                var current = qtyAddons[a.label] ? qtyAddons[a.label].count : (a.def || 0);
                qWrap.appendChild(makeStepper(0, 100, current, function (v) {
                    if (v > 0) { qtyAddons[a.label] = { count: v, price: a.price, billing: a.billing }; }
                    else { delete qtyAddons[a.label]; }
                    renderSummary();
                }));
                optionsBox.appendChild(qWrap);
            });
        }
        function goStep(n) {
            step = n;
            panels.forEach(function (p) {
                p.classList.toggle('is-active', Number(p.getAttribute('data-est-panel')) === n);
            });
            dots.forEach(function (d) {
                var dn = Number(d.getAttribute('data-est-step-dot'));
                d.classList.toggle('is-current', dn === n);
                d.classList.toggle('is-done', dn < n);
            });
            if (n === 2) { renderStep2(); }
            if (n === 3) { renderSummary(); }
            var active = wiz.querySelector('[data-est-panel].is-active');
            if (active && w.ScrollTrigger) { w.ScrollTrigger.refresh(); }
        }
        function selectService() {
            service = serviceCfg();
            if (!service) { return; }
            qtys = (service.quantities || []).map(function (q) { return q.def || 0; });
            fixedAddons = {};
            qtyAddons = {};
            (service.addons || []).forEach(function (a) {
                if (a.kind === 'qty' && (a.def || 0) > 0) {
                    qtyAddons[a.label] = { count: a.def, price: a.price, billing: a.billing };
                }
            });
            renderSummary();
        }
        qa('input[data-est-service]', wiz).forEach(function (r) {
            r.addEventListener('change', selectService);
        });
        qa('[data-est-next]', wiz).forEach(function (b) {
            b.addEventListener('click', function () {
                if (step === 1 && !service) { selectService(); }
                if (step < 3) { goStep(step + 1); }
            });
        });
        qa('[data-est-back]', wiz).forEach(function (b) {
            b.addEventListener('click', function () {
                if (step > 1) { goStep(step - 1); }
            });
        });
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!service) { return; }
                var c = calc();
                var data = new FormData(form);
                data.append('action', 'wixnova_estimate_request');
                var cfg = (w.wixnovaEstimate || {});
                data.append('nonce', cfg.nonce || '');
                data.append('service', service.name);
                data.append('summary', formSummary ? formSummary.textContent : '');
                data.append('monthly', String(c.monthly));
                data.append('onetime', String(c.onetime));
                data.append('total', String(c.monthly + c.onetime));
                var btn = form.querySelector('[type="submit"]');
                if (btn) { btn.disabled = true; }
                if (formMsg) { formMsg.textContent = 'Sending…'; formMsg.className = 'est-form-msg'; }
                fetch(cfg.ajaxUrl || '/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: data
                }).then(function (r) { return r.json(); }).then(function (res) {
                    if (res && res.success) {
                        if (formMsg) {
                            formMsg.textContent = res.data && res.data.message
                                ? res.data.message
                                : 'Thanks — your estimate request is in. We reply within one business day.';
                            formMsg.className = 'est-form-msg is-ok';
                        }
                        form.reset();
                        selectService();
                    } else {
                        if (formMsg) {
                            formMsg.textContent = (res && res.data && res.data.message)
                                ? res.data.message
                                : 'Please check the form — name and a valid email are required.';
                            formMsg.className = 'est-form-msg is-error';
                        }
                    }
                }).catch(function () {
                    if (formMsg) {
                        formMsg.textContent = 'Something went wrong sending your request — please try again or email us directly.';
                        formMsg.className = 'est-form-msg is-error';
                    }
                }).finally(function () {
                    if (btn) { btn.disabled = false; }
                });
            });
        }
        selectService();
        goStep(1);
    });

    /* ---------------- Tool B: Package Builder ---------------- */
    qa('[data-est-builder]').forEach(function (bd) {
        var budget = bd.querySelector('[data-est-budget]');
        var bestfit = bd.querySelector('[data-est-bestfit]');
        var outLines = bd.querySelector('[data-est-out-lines]');
        var outMonthly = bd.querySelector('[data-est-out-monthly]');
        var outDiscount = bd.querySelector('[data-est-out-discount]');
        var outOnetime = bd.querySelector('[data-est-out-onetime]');
        var bmin = Number(bd.getAttribute('data-budget-min')) || 1000;
        var bmax = Number(bd.getAttribute('data-budget-max')) || 12000;

        function plan() {
            var r = bd.querySelector('input[data-est-plan-name]:checked');
            if (!r) { return { name: '—', price: 0 }; }
            return { name: r.getAttribute('data-est-plan-name') || '—', price: Number(r.value) || 0 };
        }
        function commitment() {
            var r = bd.querySelector('input[data-est-commit-label]:checked');
            if (!r) { return { discount: 0, label: 'Month to month' }; }
            return { discount: Number(r.value) || 0, label: r.getAttribute('data-est-commit-label') || 'Month to month' };
        }
        function pricedPlans() {
            return qa('input[data-est-plan-name]', bd)
                .map(function (r) { return { name: r.getAttribute('data-est-plan-name'), price: Number(r.value) || 0 }; })
                .filter(function (p) { return p.price > 0; })
                .sort(function (a, b) { return a.price - b.price; });
        }
        function bestFit(amount) {
            var prices = pricedPlans();
            if (!prices.length) { return null; }
            if (amount < prices[0].price) { return null; }
            var fit = prices[0].name;
            prices.forEach(function (p) {
                if (amount >= p.price) { fit = p.name; }
            });
            return fit;
        }
        function update() {
            var amount = budget ? Number(budget.value) || bmin : bmin;
            var p = plan();
            var c = commitment();
            var monthlyAddons = 0;
            var monthlyLines = [];
            qa('input[type="checkbox"][data-est-monthly-name]', bd).forEach(function (cb) {
                if (cb.checked) {
                    monthlyAddons += Number(cb.value) || 0;
                    monthlyLines.push({ label: cb.getAttribute('data-est-monthly-name'), price: Number(cb.value) || 0, suffix: '/mo' });
                }
            });
            var one = 0;
            var oneLines = [];
            qa('input[type="checkbox"][data-est-onetime-name]', bd).forEach(function (cb) {
                if (cb.checked) {
                    one += Number(cb.value) || 0;
                    oneLines.push({ label: cb.getAttribute('data-est-onetime-name'), price: Number(cb.value) || 0, suffix: '' });
                }
            });
            /* Discount applies to plan + monthly add-ons; both the discount
             * and the monthly total are rounded to whole dollars. */
            var subtotal = p.price + monthlyAddons;
            var saved = Math.round(subtotal * c.discount / 100);
            var monthly = Math.round(subtotal * (1 - c.discount / 100));
            if (bestfit) {
                var fit = bestFit(amount);
                bestfit.textContent = fit
                    ? money(amount) + ' — Best fit: ' + fit + '. You can still change it below.'
                    : money(amount) + ' — Below our smallest plan — book a call and we\'ll scope a custom fit for you.';
            }
            if (outLines) {
                outLines.innerHTML = '';
                var planLi = el('li');
                planLi.appendChild(el('span', null, p.name));
                planLi.appendChild(el('b', null, p.price > 0 ? money(p.price) + '/mo' : 'Custom'));
                outLines.appendChild(planLi);
                monthlyLines.concat(oneLines).forEach(function (l) {
                    var li = el('li');
                    li.appendChild(el('span', null, l.label));
                    li.appendChild(el('b', null, money(l.price) + l.suffix));
                    outLines.appendChild(li);
                });
            }
            if (outMonthly) { outMonthly.textContent = money(monthly) + '/mo'; }
            if (outDiscount) {
                outDiscount.textContent = c.discount > 0
                    ? c.label + ' discount −' + money(saved) + ' /mo'
                    : '';
            }
            if (outOnetime) { outOnetime.textContent = money(one); }
        }
        if (budget) { budget.addEventListener('input', update); }
        qa('input', bd).forEach(function (i) {
            i.addEventListener('change', update);
        });
        update();
    });
})();
