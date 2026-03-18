// Main JS - Buddu CBS PEWOSA Sacco
'use strict';

document.addEventListener('DOMContentLoaded', function () {

  // Navbar scroll effect
  var navbar = document.getElementById('mainNav');
  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.classList.toggle('scrolled', window.scrollY > 60);
    });
  }

  // Back to top button
  var btn = document.getElementById('backToTop');
  if (btn) {
    window.addEventListener('scroll', function () {
      btn.classList.toggle('visible', window.scrollY > 300);
    });
    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Toast notifications
  window.showToast = function (message, type) {
    type = type || 'success';
    var colors = { success: '#198754', error: '#dc3545', warning: '#ffc107', info: '#0dcaf0' };
    var toast = document.createElement('div');
    toast.style.cssText = [
      'position:fixed;top:24px;right:24px;z-index:99999',
      'padding:14px 22px;border-radius:12px',
      'background:' + (colors[type] || colors.info),
      'color:#fff;font-weight:600;font-size:14px',
      'box-shadow:0 8px 30px rgba(0,0,0,.2)',
      'animation:slideIn .3s ease;max-width:360px'
    ].join(';');
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(function () { toast.remove(); }, 4000);
  };

  // Hero loan calculator
  window.heroCalc = function () {
    var amount = parseFloat(document.getElementById('hl-amount').value) || 0;
    var period = parseInt(document.getElementById('hl-period').value) || 12;
    var rate   = 12 / 100 / 12;
    var result = document.getElementById('hl-result');
    if (amount < 100000) {
      result.className = 'alert rounded-3 mb-3';
      result.style.background = 'rgba(220,53,69,.15)';
      result.style.border = '1px solid rgba(220,53,69,.3)';
      result.style.color = '#fff';
      result.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Minimum loan amount is UGX 100,000';
      result.classList.remove('d-none');
      return;
    }
    var monthly = (amount * rate) / (1 - Math.pow(1 + rate, -period));
    var total   = monthly * period;
    var interest = total - amount;
    result.className = 'alert rounded-3 mb-3';
    result.style.background = 'rgba(245,166,35,.15)';
    result.style.border = '1px solid rgba(245,166,35,.3)';
    result.style.color = '#fff';
    result.innerHTML =
      '<div class="fw-700 mb-1">📊 Loan Estimate</div>' +
      '<div>Monthly Payment: <strong>UGX ' + formatNum(Math.round(monthly)) + '</strong></div>' +
      '<div>Total Repayment: <strong>UGX ' + formatNum(Math.round(total)) + '</strong></div>' +
      '<div style="font-size:12px;opacity:.8;margin-top:4px">Total Interest: UGX ' + formatNum(Math.round(interest)) + ' | Rate: 12% p.a.</div>';
    result.classList.remove('d-none');
  };

  function formatNum(n) {
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }

  // Full loan calculator page
  window.fullCalc = function () {
    var amount = parseFloat(document.getElementById('fc-amount').value) || 0;
    var period = parseInt(document.getElementById('fc-period').value) || 12;
    var rate   = 12 / 100 / 12;
    if (amount < 100000) { showToast('Minimum loan amount is UGX 100,000', 'error'); return; }
    var monthly = (amount * rate) / (1 - Math.pow(1 + rate, -period));
    var total   = monthly * period;
    var interest = total - amount;
    document.getElementById('fc-monthly').textContent  = 'UGX ' + formatNum(Math.round(monthly));
    document.getElementById('fc-total').textContent    = 'UGX ' + formatNum(Math.round(total));
    document.getElementById('fc-interest').textContent = 'UGX ' + formatNum(Math.round(interest));
    document.getElementById('calc-result-box').classList.remove('d-none');
  };

  // AJAX form submitter helper
  window.bcpsSubmit = function (formId, url, callback) {
    var form = document.getElementById(formId);
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('[type=submit]');
      var origText = btn ? btn.innerHTML : '';
      if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Please wait...'; }
      var fd = new FormData(form);
      fetch(url, { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (btn) { btn.disabled = false; btn.innerHTML = origText; }
          if (typeof callback === 'function') callback(d);
        })
        .catch(function () {
          if (btn) { btn.disabled = false; btn.innerHTML = origText; }
          showToast('An error occurred. Please try again.', 'error');
        });
    });
  };

  // Contact form
  bcpsSubmit('contact-form', window._baseUrl + '?action=contact', function (d) {
    if (d.status === 'success') {
      showToast(d.msg || 'Message sent successfully!', 'success');
      document.getElementById('contact-form').reset();
    } else {
      showToast(d.msg || 'Error. Please try again.', 'error');
    }
  });

  // Admin AJAX helper
  window.adminPost = function (url, data, callback) {
    var fd = new FormData();
    Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
    fetch(url, { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(callback)
      .catch(function () { showToast('Network error. Please try again.', 'error'); });
  };

  // Confirm delete dialogs
  document.querySelectorAll('[data-confirm-delete]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
        e.preventDefault();
        e.stopImmediatePropagation();
      }
    });
  });

  // Add CSS animation for toast
  var style = document.createElement('style');
  style.textContent = '@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}';
  document.head.appendChild(style);

});

// Make base URL available globally
var _baseUrl = (typeof base_url !== 'undefined') ? base_url : '/budducbspewosacco/';
