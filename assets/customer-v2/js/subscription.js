(function () {
  'use strict';

  const STORAGE_KEY = 'np.subscription';
  const plans = [
    {
      id: 'starter',
      name: 'Starter',
      price: 10,
      description: 'A simple way to get started with Printadors.',
      features: ['Manage your design projects', 'Standard project updates', 'Email support']
    },
    {
      id: 'growth',
      name: 'Growth',
      price: 29,
      description: 'More support for growing brands and busy teams.',
      features: ['Everything in Starter', 'Priority project support', 'Early access to new features']
    },
    {
      id: 'studio',
      name: 'Studio',
      price: 79,
      description: 'A more complete package for teams with bigger ambitions.',
      features: ['Everything in Growth', 'Dedicated account support', 'Team collaboration tools']
    }
  ];

  const $ = id => document.getElementById(id);
  const currency = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
  let selectedPlan = null;
  let subscription = { planId: 'starter', status: 'active' };

  function getSubscription() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (!saved) return subscription;
      const parsed = JSON.parse(saved);
      return {
        planId: plans.some(plan => plan.id === parsed.planId) ? parsed.planId : 'starter',
        status: parsed.status === 'canceled' ? 'canceled' : 'active'
      };
    } catch (error) {
      window.NPToast('Could not read the saved package; showing the Starter demo package.');
      return subscription;
    }
  }

  function saveSubscription(nextSubscription) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(nextSubscription));
    } catch (error) {
      window.NPToast('Could not save your package selection in this browser.');
      return false;
    }
    subscription = nextSubscription;
    return true;
  }

  function renderCurrentPlan(plan) {
    $('currentPlanName').textContent = plan.name;
    $('currentPlanDescription').textContent = plan.description;
    $('currentPlanPrice').textContent = currency.format(plan.price);
    $('currentPlanStatus').textContent = subscription.status === 'canceled' ? 'Canceled' : 'Active';
    $('currentPlanStatus').classList.toggle('is-canceled', subscription.status === 'canceled');
    $('currentNextRenewal').textContent = subscription.status === 'canceled' ? 'No upcoming renewal' : (plan.price ? 'November 27, 2026' : '—');
    $('cancelSubscription').hidden = subscription.status === 'canceled';
    $('cancelSubscription').textContent = 'Cancel subscription';
  }

  function renderPlans(currentPlan) {
    $('subscriptionPlans').innerHTML = plans.map((plan, index) => {
      const isCurrent = plan.id === currentPlan.id;
      const isFeatured = plan.id === 'growth';
      const button = isCurrent && subscription.status === 'active'
        ? '<button type="button" class="np-btn np-btn-ghost" disabled aria-current="true">Current package</button>'
        : isCurrent
          ? `<button type="button" class="np-btn ${isFeatured ? 'np-btn-primary' : 'np-btn-ghost'}" data-plan-id="${plan.id}">Reactivate package</button>`
        : `<button type="button" class="np-btn ${isFeatured ? 'np-btn-primary' : 'np-btn-ghost'}" data-plan-id="${plan.id}">${plan.price > currentPlan.price ? 'Upgrade package' : 'Choose package'}</button>`;
      return `
        <article class="subscription-plan${isCurrent ? ' is-current' : ''}${isFeatured ? ' is-featured' : ''}">
          ${isFeatured ? '<span class="subscription-popular">POPULAR</span>' : ''}
          <div class="subscription-plan-top">
            <span class="subscription-plan-number">0${index + 1}</span>
            ${isCurrent ? '<span class="subscription-plan-current">Your plan</span>' : ''}
          </div>
          <h3>${plan.name}</h3>
          <p class="subscription-plan-description">${plan.description}</p>
          <p class="subscription-plan-price"><strong>${currency.format(plan.price)}</strong><span>/ month</span></p>
          <ul>${plan.features.map(feature => `<li><span aria-hidden="true">✓</span>${feature}</li>`).join('')}</ul>
          ${button}
        </article>`;
    }).join('');
  }

  function showUpgrade(plan) {
    selectedPlan = plan;
    const isReactivation = subscription.status === 'canceled' && plan.id === subscription.planId;
    $('upgradeTitle').textContent = isReactivation ? 'Reactivate your package?' : 'Upgrade your package?';
    $('upgradeDescription').textContent = `${isReactivation ? 'Reactivate' : 'Switch to'} the ${plan.name} package (${currency.format(plan.price)} per month)? This demo only updates your displayed package; no payment will be taken.`;
    $('upgradeDialog').showModal();
  }

  function applyUpgrade() {
    if (!selectedPlan) return;
    if (!saveSubscription({ planId: selectedPlan.id, status: 'active' })) return;
    renderCurrentPlan(selectedPlan);
    renderPlans(selectedPlan);
    window.NPToast('Your displayed package has been updated.');
    selectedPlan = null;
  }

  function cancelSubscription() {
    $('cancelDescription').textContent = `Cancel the ${plans.find(plan => plan.id === subscription.planId).name} package? It will remain listed on your account, but it will have no upcoming renewal. This demo does not connect to billing.`;
    $('cancelDialog').showModal();
  }

  function applyCancellation() {
    const currentPlan = plans.find(plan => plan.id === subscription.planId);
    if (!currentPlan || subscription.status === 'canceled') return;
    if (!saveSubscription({ planId: currentPlan.id, status: 'canceled' })) return;
    renderCurrentPlan(currentPlan);
    renderPlans(currentPlan);
    window.NPToast('Your subscription has been canceled.');
  }

  $('subscriptionPlans').addEventListener('click', event => {
    const button = event.target.closest('[data-plan-id]');
    if (!button) return;
    const plan = plans.find(item => item.id === button.dataset.planId);
    if (plan) showUpgrade(plan);
  });

  $('upgradeDialog').addEventListener('close', () => {
    if ($('upgradeDialog').returnValue === 'confirm') applyUpgrade();
  });

  $('cancelSubscription').addEventListener('click', cancelSubscription);
  $('cancelDialog').addEventListener('close', () => {
    if ($('cancelDialog').returnValue === 'confirm') applyCancellation();
  });

  subscription = getSubscription();
  const currentPlan = plans.find(plan => plan.id === subscription.planId) || plans[0];
  if (subscription.status === 'canceled') $('upgradeTitle').textContent = 'Reactivate your package?';
  renderCurrentPlan(currentPlan);
  renderPlans(currentPlan);
})();
