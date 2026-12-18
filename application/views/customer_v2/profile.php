<?php
/**
 * Profile settings (v2 design). Rendered by Customer::_profile_v2().
 *
 * @var object $customer_details   customers row
 * @var array  $address            address1, address2, zipcode, country/state/city => [slug, name]
 * @var array  $contact_details    contacts rows (additional contacts)
 * @var array  $cards              credit_card rows
 * @var bool   $can_add_card       customer has a Stripe customer id (required by customer/card_management)
 * @var string $stripe_publishable_key
 *
 * Every form posts to the existing handlers with the same field names:
 * customer/profile_settings, customer/password_settings, customer/manage_additional_contact,
 * customer/card_management (Stripe Checkout token); AJAX: customer/make_default,
 * customer/make_default_credit_card, customer/delete_credit_card, welcome/fetch_country|state|city.
 */
$base = base_url();
$c = $customer_details;
$v = function ($field) use ($c) { return html_escape(isset($c->$field) ? (string) $c->$field : ''); };

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$data = array('title' => 'Profile settings | Printadors', 'page_css' => array('new-project', 'billing'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('customer_v2/partials/head', $data); ?>
</head>
<body class="dash">
<?php $this->load->view('google_analytics_body_tag'); ?>
<?php $this->load->view('customer_v2/partials/topnav'); ?>

<div class="main">
  <div class="np">

    <h1 class="bl-h1">Profile settings</h1>
    <p class="bl-lede">Manage your details, contacts, saved cards and password.</p>

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo html_escape(!empty($message) ? $message : 'Saved.'); ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo html_escape(!empty($message) ? $message : 'Something went wrong. Please try again.'); ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <div class="pf-layout">

      <nav class="pf-nav" id="pfNav" aria-label="Settings sections">
        <a href="#profile">Profile</a>
        <a href="#address">Billing address</a>
        <a href="#contacts">Contacts</a>
        <a href="#cards">Payment methods</a>
        <a href="#security">Password</a>
        <a href="<?php echo $base; ?>customer/upgrade_package">Subscription</a>
      </nav>

      <div class="pf-main">

        <!-- Profile + billing address: one form, as the handler saves both together -->
        <form class="v2-contents" id="profileForm" method="post" action="<?php echo $base; ?>customer/profile_settings" novalidate autocomplete="off">

          <section class="pf-card" id="profile" aria-labelledby="h-profile">
            <div class="pf-head">
              <h2 id="h-profile">Profile</h2>
              <p>Your name and contact details appear on your orders and invoices.</p>
            </div>
            <div class="pf-body">
              <div class="pf-grid">
                <div class="np-field" data-v="name">
                  <label class="np-label" for="pfFirst">First name<span class="np-req" aria-hidden="true">*</span></label>
                  <input type="text" id="pfFirst" name="first_name" class="np-control" value="<?php echo $v('first_name'); ?>" autocomplete="given-name" maxlength="50" required>
                  <p class="np-err">Use 2–50 letters, like John.</p>
                </div>
                <div class="np-field" data-v="name">
                  <label class="np-label" for="pfLast">Last name<span class="np-req" aria-hidden="true">*</span></label>
                  <input type="text" id="pfLast" name="last_name" class="np-control" value="<?php echo $v('last_name'); ?>" autocomplete="family-name" maxlength="50" required>
                  <p class="np-err">Use 2–50 letters, like Doe.</p>
                </div>
                <div class="np-field" data-v="email">
                  <label class="np-label" for="pfEmail">Email<span class="np-req" aria-hidden="true">*</span></label>
                  <input type="email" id="pfEmail" name="email_id" class="np-control" value="<?php echo $v('email_id'); ?>" autocomplete="email" required>
                  <p class="np-err">Enter a valid email address.</p>
                </div>
                <div class="np-field" data-v="phone">
                  <label class="np-label" for="pfPhone">Phone number<span class="np-req" aria-hidden="true">*</span></label>
                  <input type="tel" id="pfPhone" name="user_phone" class="np-control" value="<?php echo $v('phone_no'); ?>" placeholder="+1 555 123 4567" autocomplete="tel" required>
                  <p class="np-err">Enter a phone number with its country code, like +1 555 123 4567.</p>
                </div>
                <div class="np-field full">
                  <label class="np-label" for="pfCompany">Company</label>
                  <input type="text" id="pfCompany" name="company_name" class="np-control" value="<?php echo $v('company_name'); ?>" autocomplete="organization" maxlength="100">
                </div>
              </div>
            </div>
            <div class="pf-foot"><button type="submit" class="np-btn np-btn-primary">Save profile</button></div>
          </section>

          <section class="pf-card" id="address" aria-labelledby="h-address">
            <div class="pf-head">
              <h2 id="h-address">Billing address</h2>
              <p>Shown in the "Bill to" section of your invoices.</p>
            </div>
            <div class="pf-body">
              <div class="pf-grid">
                <div class="np-field full">
                  <label class="np-label" for="adLine1">Address line 1</label>
                  <input type="text" id="adLine1" name="address1" class="np-control" value="<?php echo html_escape($address['address1']); ?>" placeholder="Street address" autocomplete="address-line1" maxlength="100">
                </div>
                <div class="np-field full">
                  <label class="np-label" for="adLine2">Address line 2</label>
                  <input type="text" id="adLine2" name="address2" class="np-control" value="<?php echo html_escape($address['address2']); ?>" placeholder="Apartment, suite, unit" autocomplete="address-line2" maxlength="100">
                </div>
                <div class="np-field">
                  <label class="np-label" for="adCountry">Country</label>
                  <select id="adCountry" name="country" class="np-control" data-loc="country">
                    <option value="">Select a country</option>
                    <?php if ($address['country']['slug'] !== '') { ?><option value="<?php echo html_escape($address['country']['slug']); ?>" selected><?php echo html_escape($address['country']['name']); ?></option><?php } ?>
                  </select>
                </div>
                <div class="np-field">
                  <label class="np-label" for="adState">State</label>
                  <select id="adState" name="state" class="np-control" data-loc="state">
                    <option value="">Select a state</option>
                    <?php if ($address['state']['slug'] !== '') { ?><option value="<?php echo html_escape($address['state']['slug']); ?>" selected><?php echo html_escape($address['state']['name']); ?></option><?php } ?>
                  </select>
                </div>
                <div class="np-field">
                  <label class="np-label" for="adCity">City</label>
                  <select id="adCity" name="city" class="np-control" data-loc="city">
                    <option value="">Select a city</option>
                    <?php if ($address['city']['slug'] !== '') { ?><option value="<?php echo html_escape($address['city']['slug']); ?>" selected><?php echo html_escape($address['city']['name']); ?></option><?php } ?>
                  </select>
                </div>
                <div class="np-field">
                  <label class="np-label" for="adZip">Zip code</label>
                  <input type="text" id="adZip" name="zipcode" class="np-control" value="<?php echo html_escape($address['zipcode']); ?>" autocomplete="postal-code" maxlength="20">
                </div>
              </div>
            </div>
            <div class="pf-foot"><button type="submit" class="np-btn np-btn-primary">Save address</button></div>
          </section>
        </form>

        <!-- Additional contacts -->
        <section class="pf-card" id="contacts" aria-labelledby="h-contacts">
          <div class="pf-head v2-pf-head-row">
            <div>
              <h2 id="h-contacts">Contacts</h2>
              <p>People we can reach about your orders. The primary contact's details are used on your account and orders.</p>
            </div>
            <button type="button" class="np-btn np-btn-ghost np-sm" id="addContact">Add contact</button>
          </div>
          <div class="pf-body">
            <?php if ($contact_details) { ?>
              <ul class="v2-list">
                <?php foreach ($contact_details as $ct) {
                  $full = trim($ct->first_name . ' ' . $ct->last_name); ?>
                  <li class="v2-list-row">
                    <span class="v2-list-main">
                      <b><?php echo html_escape($full !== '' ? $full : 'Contact'); ?></b>
                      <span><?php echo html_escape(implode(' · ', array_filter(array((string) $ct->email, (string) $ct->phone_no)))); ?></span>
                    </span>
                    <span class="v2-actions">
                      <?php if (!empty($ct->is_default)) { ?>
                        <span class="np-chip ready">Primary</span>
                      <?php } else { ?>
                        <button type="button" class="np-btn np-btn-ghost np-sm" data-primary-contact="<?php echo (int) $ct->id; ?>" data-name="<?php echo html_escape($full); ?>">Make primary</button>
                      <?php } ?>
                      <button type="button" class="np-btn np-btn-ghost np-sm" data-edit-contact="<?php echo (int) $ct->id; ?>"
                        data-first="<?php echo html_escape($ct->first_name); ?>" data-last="<?php echo html_escape($ct->last_name); ?>"
                        data-email="<?php echo html_escape($ct->email); ?>" data-phone="<?php echo html_escape($ct->phone_no); ?>">Edit</button>
                    </span>
                  </li>
                <?php } ?>
              </ul>
            <?php } else { ?>
              <div class="bl-nomethods">No additional contacts yet.</div>
            <?php } ?>
          </div>
        </section>

        <!-- Saved cards -->
        <section class="pf-card" id="cards" aria-labelledby="h-cards">
          <div class="pf-head v2-pf-head-row">
            <div>
              <h2 id="h-cards">Payment methods</h2>
              <p>Cards saved with Stripe for your subscription and orders. The default card is charged first.</p>
            </div>
            <?php if ($can_add_card) { ?>
              <button type="button" class="np-btn np-btn-ghost np-sm" id="addCard">Add card</button>
            <?php } ?>
          </div>
          <div class="pf-body">
            <?php if ($cards) { ?>
              <div class="bl-methods">
                <?php foreach ($cards as $cd) { $default = !empty($cd->is_default); ?>
                  <article class="bl-card<?php echo $default ? ' is-default' : ''; ?>">
                    <div class="bl-card-top">
                      <span class="bl-brand" aria-hidden="true"><?php echo html_escape(substr((string) $cd->brand, 0, 4)); ?></span>
                      <span class="bl-card-main">
                        <b><?php echo html_escape($cd->brand ? $cd->brand : 'Card'); ?> ending <?php echo html_escape($cd->number); ?></b>
                        <span>Expires <?php echo html_escape(str_pad((string) $cd->expiry_month, 2, '0', STR_PAD_LEFT) . '/' . $cd->expiry_year); ?><?php echo $cd->country ? ' · ' . html_escape($cd->country) : ''; ?></span>
                      </span>
                      <?php if ($default) { ?><span class="np-chip ready">Default</span><?php } ?>
                    </div>
                    <?php if (!$default) { ?>
                      <div class="bl-card-actions">
                        <button type="button" class="np-btn np-btn-ghost np-sm" data-card-action="default" data-card="<?php echo (int) $cd->id; ?>" data-src="<?php echo html_escape($cd->stripe_card_id); ?>">Make default</button>
                        <button type="button" class="np-btn np-btn-ghost np-sm" data-card-action="remove" data-card="<?php echo (int) $cd->id; ?>" data-src="<?php echo html_escape($cd->stripe_card_id); ?>" data-label="<?php echo html_escape(($cd->brand ? $cd->brand : 'Card') . ' ending ' . $cd->number); ?>">Remove</button>
                      </div>
                    <?php } ?>
                  </article>
                <?php } ?>
              </div>
            <?php } else { ?>
              <div class="bl-nomethods"><?php echo $can_add_card ? 'No saved cards yet.' : 'No saved cards yet. Your card is saved when you subscribe or pay for an order.'; ?></div>
            <?php } ?>
          </div>
          <?php if ($can_add_card) { ?>
            <form id="cardForm" method="post" action="<?php echo $base; ?>customer/card_management" hidden>
              <input type="hidden" name="stripeToken" value="">
              <input type="hidden" name="stripeEmail" value="">
            </form>
          <?php } ?>
        </section>

        <!-- Password -->
        <form class="pf-card" id="security" method="post" action="<?php echo $base; ?>customer/password_settings" novalidate autocomplete="off" aria-labelledby="h-security">
          <div class="pf-head">
            <h2 id="h-security">Password</h2>
            <p>Use a password you do not use anywhere else.</p>
          </div>
          <div class="pf-body">
            <div class="pf-grid">
              <div class="np-field full" data-v="current">
                <label class="np-label" for="pwCurrent">Current password<span class="np-req" aria-hidden="true">*</span></label>
                <input type="password" id="pwCurrent" name="oldpassword" class="np-control" autocomplete="current-password" required>
                <p class="np-err" id="pwCurrentErr">Enter your current password.</p>
              </div>
              <div class="np-field" data-v="min6">
                <label class="np-label" for="pwNew">New password<span class="np-req" aria-hidden="true">*</span></label>
                <input type="password" id="pwNew" name="password" class="np-control" placeholder="At least 6 characters" autocomplete="new-password" required>
                <p class="np-err">Use at least 6 characters.</p>
              </div>
              <div class="np-field" data-v="match">
                <label class="np-label" for="pwConfirm">Confirm new password<span class="np-req" aria-hidden="true">*</span></label>
                <input type="password" id="pwConfirm" name="repassword" class="np-control" autocomplete="new-password" required>
                <p class="np-err">The passwords do not match.</p>
              </div>
            </div>
            <div class="pf-strength" aria-hidden="true"><span id="pwBar"></span></div>
            <p class="pf-hint">A longer password with a mix of letters, numbers and symbols is stronger.</p>
          </div>
          <div class="pf-foot"><button type="submit" class="np-btn np-btn-primary">Update password</button></div>
        </form>

      </div>
    </div>
  </div>
</div>

<!-- Add / edit contact (customer/manage_additional_contact, same field names as before) -->
<dialog class="bl-dialog v2-dialog-wide" id="contactDialog" aria-labelledby="contactTitle">
  <form id="contactForm" method="post" action="<?php echo $base; ?>customer/manage_additional_contact" novalidate autocomplete="off">
    <h3 id="contactTitle">Add contact</h3>
    <input type="hidden" name="contact_id" value="">
    <input type="hidden" name="users_id" value="<?php echo $v('user_id'); ?>">
    <input type="hidden" name="additional_contact_phone" value="">
    <div class="pf-grid v2-dialog-grid">
      <div class="np-field" data-v="name">
        <label class="np-label" for="ctFirst">First name<span class="np-req" aria-hidden="true">*</span></label>
        <input type="text" id="ctFirst" name="additional_first_name" class="np-control" maxlength="50">
        <p class="np-err">Use 2–50 letters.</p>
      </div>
      <div class="np-field" data-v="name">
        <label class="np-label" for="ctLast">Last name<span class="np-req" aria-hidden="true">*</span></label>
        <input type="text" id="ctLast" name="additional_last_name" class="np-control" maxlength="50">
        <p class="np-err">Use 2–50 letters.</p>
      </div>
      <div class="np-field full" data-v="email">
        <label class="np-label" for="ctEmail">Email<span class="np-req" aria-hidden="true">*</span></label>
        <input type="email" id="ctEmail" name="additional_email" class="np-control">
        <p class="np-err">Enter a valid email address.</p>
      </div>
      <div class="np-field full" data-v="phone">
        <label class="np-label" for="ctPhone">Phone number<span class="np-req" aria-hidden="true">*</span></label>
        <input type="tel" id="ctPhone" name="additional_country_phone" class="np-control" placeholder="+1 555 123 4567">
        <p class="np-err">Enter a phone number with its country code.</p>
      </div>
    </div>
    <div class="bl-dialog-actions">
      <button type="button" class="np-btn np-btn-ghost" data-close-dialog>Cancel</button>
      <button type="submit" class="np-btn np-btn-primary" id="contactSubmit">Save contact</button>
    </div>
  </form>
</dialog>

<!-- Confirm (make primary / make default card / remove card) -->
<dialog class="bl-dialog" id="confirmDialog" aria-labelledby="confirmTitle">
  <form method="dialog">
    <h3 id="confirmTitle">Are you sure?</h3>
    <p id="confirmText"></p>
    <div class="bl-dialog-actions">
      <button type="submit" value="cancel" class="np-btn np-btn-ghost">Cancel</button>
      <button type="submit" value="confirm" class="np-btn np-btn-primary" id="confirmOk">Confirm</button>
    </div>
  </form>
</dialog>

<script>
  window.PROFILE_V2 = {
    base: <?php echo json_encode($base); ?>,
    stripeKey: <?php echo json_encode($can_add_card ? (string) $stripe_publishable_key : ''); ?>,
    email: <?php echo json_encode(!empty($c->email_id) ? (string) $c->email_id : ''); ?>
  };
</script>
<?php if ($can_add_card) { ?><script src="https://checkout.stripe.com/checkout.js"></script><?php } ?>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('profile-settings'))); ?>
</body>
</html>
