(function () {
  'use strict';

  const $ = id => document.getElementById(id);
  const filters = [
    { value: '', label: 'All requests' },
    { value: 'requested', label: 'Awaiting final file' },
    { value: 'received', label: 'Received' }
  ];
  let requests = {};
  let requestsUnavailable = false;
  let readErrorShown = false;
  let activeFilter = '';

  function esc(value) {
    return String(value == null ? '' : value).replace(/[&<>"']/g, char => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[char]);
  }
  function showToast(message) {
    const toast = $('toast');
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => toast.classList.remove('show'), 3200);
  }
  function loadRequests() {
    try {
      requests = window.FinalFileRequests.list();
      requestsUnavailable = false;
    } catch (error) {
      requestsUnavailable = true;
      if (!readErrorShown) {
        showToast('Final-file requests could not be loaded.');
        readErrorShown = true;
      }
    }
  }
  function formatDate(value) {
    const date = new Date(value);
    return Number.isFinite(date.getTime()) ? date.toLocaleString() : '—';
  }
  function renderFilters(allRequests) {
    $('finalFileRequestFilters').innerHTML = filters.map(filter => {
      const count = filter.value
        ? allRequests.filter(request => request.status === filter.value).length
        : allRequests.length;
      return `<button type="button" class="od-pill" data-final-file-filter="${esc(filter.value)}"
        aria-pressed="${activeFilter === filter.value}">
        ${esc(filter.label)}<span class="n">${count}</span>
      </button>`;
    }).join('');
  }
  function render() {
    if (requestsUnavailable) {
      $('finalFileRequestsCount').textContent = 'Unavailable';
      $('finalFileRequestFilters').innerHTML = '';
      $('finalFileRequestList').innerHTML = '<p class="od-request-list-empty">The final-file request list is unavailable. Try reloading this page.</p>';
      return;
    }

    const allRequests = Object.keys(requests)
      .map(orderNumber => Object.assign({ orderNumber: orderNumber }, requests[orderNumber]))
      .filter(request => request.status === 'requested' || request.status === 'received')
      .sort((a, b) => b.updatedAt.localeCompare(a.updatedAt));
    const visibleRequests = activeFilter
      ? allRequests.filter(request => request.status === activeFilter)
      : allRequests;

    $('finalFileRequestsCount').textContent = allRequests.length + (allRequests.length === 1 ? ' request' : ' requests');
    renderFilters(allRequests);
    if (!visibleRequests.length) {
      $('finalFileRequestList').innerHTML = allRequests.length
        ? '<p class="od-request-list-empty">No requests match this filter.</p>'
        : '<p class="od-request-list-empty">No final files have been requested yet. Select an order on the <a href="orders.html">Orders page</a> or open an order’s details.</p>';
      return;
    }

    $('finalFileRequestList').innerHTML = `<div class="od-request-table-scroll"><table class="od-request-table">
      <thead><tr><th scope="col">Order</th><th scope="col">Request status</th><th scope="col">Last updated</th></tr></thead>
      <tbody>${visibleRequests.map(request => {
        const status = request.status === 'requested' ? 'Requested - awaiting final file' : 'Received';
        const href = 'view-project.html?order=' + encodeURIComponent(request.orderNumber);
        return `<tr>
          <td><a href="${esc(href)}">${esc(request.orderNumber)}</a></td>
          <td><span class="od-file-status od-file-status-${request.status}">${status}</span></td>
          <td>${esc(formatDate(request.updatedAt))}</td>
        </tr>`;
      }).join('')}</tbody>
    </table></div>`;
  }

  $('finalFileRequestFilters').addEventListener('click', event => {
    const button = event.target.closest('[data-final-file-filter]');
    if (!button) return;
    activeFilter = button.dataset.finalFileFilter;
    render();
  });
  window.addEventListener('storage', event => {
    if (!event.key || event.key === window.FinalFileRequests.key) {
      loadRequests();
      render();
    }
  });
  window.addEventListener('np:final-file-requests', () => {
    loadRequests();
    render();
  });

  const panel = $('mobilePanel');
  const scrim = $('scrim');
  const menuBtn = $('menuBtn');
  function toggleMenu(open) {
    panel.classList.toggle('open', open);
    scrim.classList.toggle('show', open);
    menuBtn.setAttribute('aria-expanded', String(open));
  }
  menuBtn.addEventListener('click', () => toggleMenu(!panel.classList.contains('open')));
  scrim.addEventListener('click', () => toggleMenu(false));
  panel.addEventListener('click', event => {
    if (event.target.closest('a')) toggleMenu(false);
  });

  loadRequests();
  render();
})();
