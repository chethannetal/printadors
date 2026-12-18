(function () {
  'use strict';

  const $ = id => document.getElementById(id);
  const projects = [
    { order: 'PRJ-1042', name: 'Test', category: 'Test Category 1 · Test Category 2', status: 'In progress', icon: '✎' },
    { order: 'PRJ-1040', name: 'Restaurant signage', category: 'Character Or Mascot · Brand Kit', status: 'Awaiting payment', icon: '✦' },
    { order: 'PRJ-1041', name: 'Wedding invitation suite', category: 'Intro Animation', status: 'Completed', icon: '▤' }
  ];
  const esc = value => String(value).replace(/[&<>"']/g, char => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  })[char]);

  function renderGreeting() {
    const profile = window.NPProfile && window.NPProfile.get();
    const firstName = profile && profile.name ? profile.name.trim().split(/\s+/)[0] : 'there';
    $('welcomeTitle').textContent = 'Welcome back, ' + (firstName || 'there');
  }

  function renderStats() {
    const stats = [
      { label: 'In progress', value: projects.filter(p => p.status === 'In progress').length, icon: '◷', tone: '' },
      { label: 'Awaiting payment', value: projects.filter(p => p.status === 'Awaiting payment').length, icon: '$', tone: 'waiting' },
      { label: 'Completed', value: projects.filter(p => p.status === 'Completed').length, icon: '✓', tone: 'done' }
    ];
    $('customerStats').innerHTML = stats.map(stat => `
      <article class="customer-stat">
        <span class="stat-icon ${stat.tone}" aria-hidden="true">${stat.icon}</span>
        <span class="stat-copy"><span>${stat.label}</span><b>${stat.value}</b></span>
      </article>`).join('');
  }

  function renderProjects() {
    $('projectList').innerHTML = projects.map(project => {
      const statusClass = project.status === 'Awaiting payment' ? 'awaiting' :
        project.status === 'Completed' ? 'completed' : '';
      const href = project.status === 'Awaiting payment' ? 'payments.html' :
        'view-project.html?order=' + encodeURIComponent(project.order);
      const action = project.status === 'Awaiting payment' ? 'Complete payment' :
        project.status === 'Completed' ? 'View project' : 'View project details';

      return `
        <article class="project-row">
          <div class="project-main">
            <span class="project-mark" aria-hidden="true">${project.icon}</span>
            <div class="project-info">
              <h3>${esc(project.name)}</h3>
              <p>${esc(project.order)} <span aria-hidden="true">·</span> ${esc(project.category)}</p>
            </div>
          </div>
          <span class="project-status ${statusClass}">${esc(project.status)}</span>
          <a class="project-action" href="${href}">${action} <span aria-hidden="true">→</span></a>
        </article>`;
    }).join('');
  }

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

  renderGreeting();
  renderStats();
  renderProjects();
})();
