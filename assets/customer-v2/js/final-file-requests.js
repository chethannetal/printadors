(function (global) {
  'use strict';

  const KEY = 'np.final-file-requests';
  const STATES = Object.freeze(['not-requested', 'requested', 'received']);
  const ORDER_NUMBER = /^[A-Za-z0-9-]{1,40}$/;

  function list() {
    const saved = localStorage.getItem(KEY);
    if (!saved) return {};

    const requests = JSON.parse(saved);
    if (!requests || typeof requests !== 'object' || Array.isArray(requests)) {
      throw new Error('Final-file requests are not an order map.');
    }
    Object.keys(requests).forEach(orderNumber => {
      const request = requests[orderNumber];
      if (!ORDER_NUMBER.test(orderNumber) || !request || !STATES.includes(request.status) ||
          typeof request.updatedAt !== 'string' || !Number.isFinite(Date.parse(request.updatedAt))) {
        throw new Error('A final-file request has invalid data.');
      }
    });
    return requests;
  }

  function get(orderNumber) {
    return list()[orderNumber] || { status: 'not-requested', updatedAt: '' };
  }

  function update(orderNumbers, status) {
    if (!Array.isArray(orderNumbers) || !orderNumbers.length || !STATES.includes(status)) {
      throw new Error('A valid order list and final-file status are required.');
    }
    const uniqueOrderNumbers = Array.from(new Set(orderNumbers));
    if (uniqueOrderNumbers.some(orderNumber => typeof orderNumber !== 'string' || !ORDER_NUMBER.test(orderNumber))) {
      throw new Error('A final-file request contains an invalid order number.');
    }

    const requests = Object.assign({}, list());
    const updatedAt = new Date().toISOString();
    uniqueOrderNumbers.forEach(orderNumber => {
      if (status === 'not-requested') delete requests[orderNumber];
      else requests[orderNumber] = { status: status, updatedAt: updatedAt };
    });
    localStorage.setItem(KEY, JSON.stringify(requests));
    global.dispatchEvent(new CustomEvent('np:final-file-requests', {
      detail: { orderNumbers: uniqueOrderNumbers, status: status }
    }));
    return requests;
  }

  global.FinalFileRequests = Object.freeze({ key: KEY, states: STATES, list: list, get: get, update: update });
})(window);
