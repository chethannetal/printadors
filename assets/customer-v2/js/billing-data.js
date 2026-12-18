/* Sample billing data shared by the Invoices, Invoice, and Payments pages.
   Replace NPBilling.invoices / .payments / .methods with your API responses (same fields). */
(function () {
  'use strict';
  const REF_TODAY = '2026-10-13';
  const RUSH_FEE = 30;

  const ISSUER = {            // who the invoice is from
    name: 'Printadors',
    lines: ['9400 Harwin Dr. Suite F', 'Houston, TX 77036'],
    email: 'info@printadors.com'
  };
  const INVOICE_STATUSES = ['Unpaid', 'Overdue', 'Paid', 'Refunded'];
  const PAYMENT_STATUSES = ['Succeeded', 'Pending', 'Failed', 'Refunded'];

  function addDays(iso, n) {
    const [y, m, d] = iso.split('-').map(Number);
    const t = new Date(y, m - 1, d + n);
    return t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
  }

  const NAMES = ['Summer apparel drop', 'Spring catalog', 'Brand refresh', 'Holiday card set', 'Cafe menu redesign', 'Wedding invitation suite',
    'Product launch deck', 'Logo and brand kit', 'Trade show banners', 'Sticker pack', 'Newsletter illustrations', 'Restaurant signage',
    'Album cover art', 'Packaging mockups', 'Mascot design', 'Poster series', 'Business stationery', 'Social animation pack'];
  const CATS = ['Test Category 1', 'Test Category 2', 'Logo', 'Apparel Designs', 'Character Or Mascot', 'Pattern', 'Flyer', 'Business Card',
    'Invitation', 'Save the Date', 'Brand Kit', 'Packaging', 'Intro Animation', 'Other'];

  const methods = [
    { id: 'pm_1', brand: 'Visa', last4: '4242', exp: '08/2028', holder: 'Jane Doe', isDefault: true },
    { id: 'pm_2', brand: 'Mastercard', last4: '4444', exp: '11/2027', holder: 'Jane Doe', isDefault: false }
  ];
  const methodLabel = m => m.brand + ' \u2022\u2022\u2022\u2022 ' + m.last4;

  let seed = 11;
  const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;

  const invoices = [];
  const payments = [];
  let payN = 50321;

  for (let i = 0; i < 32; i++) {
    const first = i === 0;
    const wanted = first ? 1 : 1 + Math.floor(rnd() * 3);
    const cats = first ? ['Test Category 1'] : [];
    while (cats.length < wanted) {
      const c = CATS[Math.floor(rnd() * CATS.length)];
      if (cats.indexOf(c) === -1) cats.push(c);
    }
    const lines = cats.map(c => ({ description: 'Rush order charge: ' + c, amount: RUSH_FEE }));
    const amount = lines.length * RUSH_FEE;
    const issuedAt = addDays('2026-10-09', -Math.round(i * 2.1));
    const dueAt = addDays(issuedAt, 14);

    let status;
    if (i === 0 || i === 1) status = 'Unpaid';
    else if (i % 9 === 4) status = 'Refunded';
    else if (i % 4 === 0) status = dueAt < REF_TODAY ? 'Overdue' : 'Unpaid';
    else status = 'Paid';

    const inv = {
      id: 'INV-2026-' + String(108 - i).padStart(4, '0'),
      orderNumber: 'PRJ-' + (1042 - i),
      projectName: first ? 'Test' : NAMES[(i * 5) % NAMES.length],
      issuedAt, dueAt, status, lines, amount
    };
    invoices.push(inv);

    const method = i % 3 === 0 ? methods[1] : methods[0];
    if (status === 'Paid' || status === 'Refunded') {
      payments.push({ id: 'PAY-' + (payN++), invoiceId: inv.id, date: addDays(issuedAt, 1 + (i % 4)), method: methodLabel(method), amount, status: status === 'Refunded' ? 'Refunded' : 'Succeeded' });
      if (i % 6 === 1) payments.push({ id: 'PAY-' + (payN++), invoiceId: inv.id, date: issuedAt, method: methodLabel(methods[1]), amount, status: 'Failed' });
    } else if (status === 'Overdue') {
      payments.push({ id: 'PAY-' + (payN++), invoiceId: inv.id, date: addDays(issuedAt, 2), method: methodLabel(methods[1]), amount, status: 'Failed' });
    } else if (i === 1) {
      payments.push({ id: 'PAY-' + (payN++), invoiceId: inv.id, date: '2026-10-09', method: methodLabel(methods[0]), amount, status: 'Pending' });
    }
  }
  payments.sort((a, b) => b.date.localeCompare(a.date) || b.id.localeCompare(a.id));

  window.NPBilling = { REF_TODAY, ISSUER, INVOICE_STATUSES, PAYMENT_STATUSES, invoices, payments, methods, methodLabel };
})();
