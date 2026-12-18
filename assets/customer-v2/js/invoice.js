(function () {
  'use strict';
  const B = window.NPBilling;
  const $ = id => document.getElementById(id);

  const esc = s => String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  const money = n => '$' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const fmtDate = iso => { const [y, m, d] = iso.split('-').map(Number); return new Date(y, m - 1, d).toLocaleDateString('en-US'); };
  const STATUS_CLASS = { Unpaid: 'todo', Overdue: 'bad', Paid: 'ready', Refunded: 'vp-chip' };
  const PAY_CLASS = { Succeeded: 'ready', Pending: 'todo', Failed: 'bad', Refunded: 'vp-chip' };

  const params = new URLSearchParams(location.search);
  const id = params.get('id');
  const inv = id ? B.invoices.find(i => i.id === id) : B.invoices[0];

  if (!inv) {
    $('invLayout').hidden = true;
    $('notFound').hidden = false;
    document.title = 'Invoice not found';
    return;
  }

  const pays = B.payments.filter(p => p.invoiceId === inv.id);
  const paid = pays.filter(p => p.status === 'Succeeded').reduce((s, p) => s + p.amount, 0);
  const refunded = pays.filter(p => p.status === 'Refunded').reduce((s, p) => s + p.amount, 0);
  const balance = (inv.status === 'Unpaid' || inv.status === 'Overdue') ? inv.amount - paid : 0;

  document.title = inv.id + ' | Invoice';
  $('invTitle').textContent = inv.id;
  $('invMeta').innerHTML =
    `<span class="np-chip ${STATUS_CLASS[inv.status] || 'vp-chip'}">${esc(inv.status)}</span>` +
    `<span><span class="k">Issued</span> ${fmtDate(inv.issuedAt)}</span>` +
    `<span><span class="k">Due</span> ${fmtDate(inv.dueAt)}</span>`;

  /* ---- parties (Bill to comes from the saved profile) ---- */
  const p = window.NPProfile ? window.NPProfile.get() : { name: '', email: '', company: '', address: {} };
  const a = p.address || {};
  const cityLine = [a.city, [a.state, a.zip].filter(Boolean).join(' ')].filter(Boolean).join(', ');
  const billTo = [p.company, a.line1, a.line2, cityLine, a.country].filter(Boolean).map(esc).join('<br>');
  $('invParties').innerHTML = `
    <div><h3>From</h3><p><b>${esc(B.ISSUER.name)}</b><br>${B.ISSUER.lines.map(esc).join('<br>')}<br>${esc(B.ISSUER.email)}</p></div>
    <div><h3>Bill to</h3><p><b>${esc(p.name || 'Your account')}</b>${billTo ? '<br>' + billTo : ''}${p.email ? '<br>' + esc(p.email) : ''}</p></div>
    <div><h3>Project</h3><p><a href="view-project.html?order=${encodeURIComponent(inv.orderNumber)}">${esc(inv.projectName)}</a><br>${esc(inv.orderNumber)}</p></div>`;

  $('invLines').innerHTML = inv.lines.map(l => `<tr><td>${esc(l.description)}</td><td class="num">${money(l.amount)}</td></tr>`).join('');

  const rows = [['Subtotal', money(inv.amount)]];
  if (paid) rows.push(['Amount paid', '\u2212' + money(paid)]);
  if (refunded) rows.push(['Refunded', money(refunded)]);
  $('invTotals').innerHTML = rows.map(r => `<div><dt>${r[0]}</dt><dd>${r[1]}</dd></div>`).join('') +
    `<div class="total"><dt>Balance due</dt><dd>${money(balance)}</dd></div>`;

  /* ---- side summary ---- */
  $('invBalance').textContent = money(balance);
  $('invBalanceNote').textContent = balance > 0
    ? (inv.status === 'Overdue' ? 'Overdue since ' + fmtDate(inv.dueAt) : 'Due ' + fmtDate(inv.dueAt))
    : (inv.status === 'Refunded' ? 'This invoice was refunded.' : 'Paid in full. Nothing is due.');
  $('payNow').hidden = balance <= 0;
  $('projectLink').href = 'view-project.html?order=' + encodeURIComponent(inv.orderNumber);

  $('invHistory').innerHTML = pays.length
    ? '<li><h3>Payments</h3></li>' + pays.map(x => `
        <li>
          <span>${esc(x.method)}<small>${fmtDate(x.date)}</small></span>
          <span class="amt">${money(x.amount)}<span class="np-chip ${PAY_CLASS[x.status] || 'vp-chip'}">${esc(x.status)}</span></span>
        </li>`).join('')
    : '<li><small>No payments yet.</small></li>';

  $('payNow').addEventListener('click', () => {
    // TODO: start your payment flow for this invoice.
    window.NPToast('Online payment is not connected yet.');
  });
  $('printBtn').addEventListener('click', () => window.print());
  if (params.get('print') === '1') setTimeout(() => window.print(), 400);
})();
