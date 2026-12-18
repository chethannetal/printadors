<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Checkout | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/new_project.css">
    <script src="https://js.stripe.com/v3/"></script>
    <style>
      #more {
        display: none;
      }
      #cover-spin {
            position:fixed;
            width:100%;
            left:0;right:0;top:0;bottom:0;
            background-color: rgba(255,255,255,0.7);
            z-index:9999;
            display:none;
        }

        @-webkit-keyframes spin {
            from {-webkit-transform:rotate(0deg);}
            to {-webkit-transform:rotate(360deg);}
        }

        @keyframes spin {
            from {transform:rotate(0deg);}
            to {transform:rotate(360deg);}
        }

        #cover-spin::after {
            content:'';
            display:block;
            position:absolute;
            left:48%;top:35%;
            width:40px;height:40px;
            border-style:solid;
            /*border-color:black;*/
            border-color: #bf1e2e;
            border-top-color:transparent;
            border-width: 4px;
            border-radius:50%;
            -webkit-animation: spin .8s linear infinite;
            animation: spin .8s linear infinite;
        }
        .loader_content{
            text-align: center;
            position: absolute;
            top: 45% !important;
            left: 37% !important;
            font-weight: bold;
            font-size: 20px;
        }
        .alert-danger{
            color: red !important;
        }
    </style>
  </head>
  <body>
    <?php
        $this->load->view('google_analytics_body_tag'); 
    ?>
    <!-- Preloader -->
    <div class="preloader">
      <div class="loading">
        <div class="bar bar1"></div>
        <div class="bar bar2"></div>
        <div class="bar bar3"></div>
        <div class="bar bar4"></div>
        <div class="bar bar5"></div>
        <div class="bar bar6"></div>
        <div class="bar bar7"></div>
        <div class="bar bar8"></div>
      </div>
    </div>
    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <?php
              $this->load->view('customernew/includes/header');
          ?>
          <!-- FAQ area start -->
          <section class="faq__area-6">
            <div class="container g-0 line pt-50 pb-50">
              <div class="line-3"></div>
              <div class="container-fluid">
                <div class="row justify-content-center">
                  <div class="col-md-12 text-center p-0 mt-3 mb-2">
                    <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                      <h2 id="heading">Post a new Project</h2>
                      <p>Please fill out all form fields to continue to the next step</p>
                      <div class=" col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-3">
                        <h2 class="fs-title" style="padding-right: 30px;">
                          <?php
                          $customer_details = $this->CustomerModel->get_customer_details();
                          if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                        ?>
                          <a href="<?php echo base_url(); ?>customer/pending_orders" class=" btn btn-sm btn-white m-b-10 p-l-5" style="float: right"><i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Orders List </a>
                        <?php
                          }else{
                        ?>
                          <a href="<?php echo base_url(); ?>customer/quotation" class=" btn btn-sm btn-white m-b-10 p-l-5" style="float: right"><i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Quotation List </a>
                        <?php
                          }
                        ?>
                        </h2>
                      </div>
                      <!-- <form id="msform"> -->
                        <!-- progressbar -->
                        <div class="progress">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <br>
                        <!-- fieldsets -->

                        <fieldset>
                          <div class="form-card">
                            <div class="row">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding-left: 50px; padding-right: 50px;">
                                <h2 class="fs-title">Payment Page 
                                    <!-- <a href="<?php //echo base_url(); ?>customer/pending_orders" class=" btn btn-sm btn-white m-b-10 p-l-5" style="float: right"><i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Orders List </a> -->
                                </h2>
                                <a href="#" class="ml-auto">why do we need this? </a>
                                <p>A new order payment page is required to ensure a smooth, secure, and professional transaction between the client and the designer. It formalizes the agreement, provides financial security, enhances operational efficiency, builds trust, offers legal protection, and ensures convenience for clients.<span id="dots">...</span><span id="more"> This structure ultimately benefits both parties, fostering a successful working relationship.</span> <a href="javascript:void(0);" onclick="myFunction()" id="myBtn" class="ml-auto">Read more</a></p>
                              </div>
                            </div>
                            <div class="invoice">
                              <div class="row">
                                <div class="col-md-2">

                                </div>
                                <div id="cover-spin">
                                    <div class="loader_content">
                                        <p>Please wait we are processing your payment!...</p>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                  <div class="woocomerce__cart-left checkout">
                                    <ul class="woocomerce__cart-payheaderup">
                                      <li class="woocomerce__cart-topamount">Amount to be Paid:$<?php echo  (isset($amount) && !empty($amount)) ? $amount : ((isset($order_temporary_data->grand_total) && !empty($order_temporary_data->grand_total)) ? $order_temporary_data->grand_total : ''); ?></li>

                                    </ul>
                                    <form id="payment-form" action="<?php echo base_url(); ?>customer/pay_as_go_checkout" method="POST" enctype="multipart/form-data">
                                        <div id="link-authentication-element">
                                        <!--Stripe.js injects the Link Authentication Element-->
                                        </div>
                                        <div id="payment-element" class="mt-4">
                                        <!--Stripe.js injects the Payment Element-->
                                        </div>
                                        <button id="submit" class="btn btn-primary mt-4">
                                            <div class="spinner hidden" id="spinner"></div>
                                            <span id="button-text">Pay</span>
                                        </button>
                                        <div id="payment-message" class="hidden mt-2"></div>
                                    </form>
                                  </div>
                                </div>
                                <div class="col-md-2">
                                </div>
                              </div>
                            </div>
                          </div>
                        </fieldset>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- FAQ area end -->
        </main>
        <?php
            $this->load->view('customernew/includes/footer');
        ?>
        <!-- /footer  -->
      </div>
    </div>
    <!-- All JS files -->
    <?php
        $this->load->view('customernew/includes/foot');
    ?>
    <script type="text/javascript">
      function myFunction() {
        var dots = document.getElementById("dots");
        var moreText = document.getElementById("more");
        var btnText = document.getElementById("myBtn");

        if (dots.style.display === "none") {
          dots.style.display = "inline";
          btnText.innerHTML = "Read more"; 
          moreText.style.display = "none";
        } else {
          dots.style.display = "none";
          btnText.innerHTML = "Read less"; 
          moreText.style.display = "inline";
        }
      }
    </script>
    <script type="text/javascript">
        let createPaymentUrl = '';
        let customerEmail = "<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : '' ); ?>";
        let customerId = "<?php echo ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''); ?>";
        let orderId = "<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>";
        let tempId = "<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>";
        let amount = "<?php echo  (isset($amount) && !empty($amount)) ? $amount : ((isset($order_temporary_data->grand_total) && !empty($order_temporary_data->grand_total)) ? $order_temporary_data->grand_total : ''); ?>";

        let enctempId = "<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? base64_encode($order_temporary_id) : ''); ?>";

        let publishableKey = "<?php echo $stripe_publishable_key; ?>";

        const stripe = Stripe(publishableKey);

        // The items the customer wants to buy
        const items = [{ email: customerEmail,  customer_id: customerId, order_id: orderId, amount: amount, temp_data_id: tempId}];

        let elements;

        initialize();
        checkStatus();

        document
        .querySelector("#payment-form")
        .addEventListener("submit", handleSubmit);

        let emailAddress = "<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : '' ); ?>";

        // Fetches a payment intent and captures the client secret
        var createPaymentUrll = "<?php echo base_url(); ?>customer/create_payment";
        async function initialize() {
            const { clientSecret } = await fetch("<?php echo base_url(); ?>customer/create_payment", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ items }),
            }).then((r) => r.json());



            elements = stripe.elements({ clientSecret });

            const linkAuthenticationOptions = {
                email: "sunilteststore@gmail.com",
            };

            // const linkAuthenticationElement = elements.create("linkAuthentication", linkAuthenticationOptions);
            const linkAuthenticationElement = elements.create("linkAuthentication", {defaultValues: {email: customerEmail}});

            linkAuthenticationElement.mount("#link-authentication-element");

            const paymentElementOptions = {
              layout: "tabs",
            };

            // const paymentElementOptions = elements.create('payment', {
            //     layout: {
            //       type: 'accordion',
            //       defaultCollapsed: false,
            //       radios: true,
            //       spacedAccordionItems: false
            //     }
            //   });

            const paymentElement = elements.create("payment", paymentElementOptions);
            paymentElement.mount("#payment-element");

            linkAuthenticationElement.on('change', function(event) {
                console.log(event.value);
                // alert(event.value)
                if (event.complete) {
                    // Handle change complete event
                }
            });
        }

        async function handleSubmit(e) {
            e.preventDefault();
            setLoading(true);
            // let card = $('input[name=number]').val();
            // let email = $('input[name=email]').val();
            // alert(card);
            // alert(email);

            // // console.log("stripe data = "+elements);
            // // let num = elements.getElement(CardCvcElement);
            // // alert(num);
            // die();
            // let returnUrl = "<?php echo base_url(); ?>customer/invoices";
            const { error } = await stripe.confirmPayment({
                elements,
                confirmParams: {
                    // Make sure to change this to your payment completion page
                    // return_url: "https://printafill.com/payment_status?store="+storeId,
                    return_url: "<?php echo base_url(); ?>customer/update_payment?order_temp_id="+enctempId,
                    receipt_email: emailAddress,
                },
            });

            // alert('error');
            // This point will only be reached if there is an immediate error when
            // confirming the payment. Otherwise, your customer will be redirected to
            // your `return_url`. For some payment methods like iDEAL, your customer will
            // be redirected to an intermediate site first to authorize the payment, then
            // redirected to the `return_url`.
            if (error.type === "card_error" || error.type === "validation_error") {
                showMessage("error",error.message);
            } else {
                showMessage("error","An unexpected error occurred.");
            }

            setLoading(false);
        }

        // Fetches the payment intent status after payment submission
        async function checkStatus() {
            const clientSecret = new URLSearchParams(window.location.search).get(
                    "payment_intent_client_secret"
            );

            if (!clientSecret) {
                return;
            }

            const { paymentIntent } = await stripe.retrievePaymentIntent(clientSecret);

            switch (paymentIntent.status) {
                case "succeeded":
                    showMessage('success',"Payment succeeded!");
                    break;
                case "processing":
                    showMessage("processing","Your payment is processing.");
                    break;
                case "requires_payment_method":
                    showMessage("error","Your payment was not successful, please try again.");
                    break;
                default:
                    showMessage("error","Something went wrong.");
                    break;
            }
        }

        // ------- UI helpers -------

        function showMessage(type,messageText) {
            const messageContainer = document.querySelector("#payment-message");

            messageContainer.classList.remove("hidden");
            if(type == 'success'){
                messageContainer.classList.add("alert-success");
            }
            if(type == 'error'){
                messageContainer.classList.add("alert-danger");
            }

            if(type == 'processing'){
                messageContainer.classList.add("alert-info");
            }

            messageContainer.textContent = messageText;

            setTimeout(function () {
                messageContainer.classList.add("hidden");
                messageContainer.textContent = "";
            }, 40000);
        }

        // Show a spinner on payment submission
        function setLoading(isLoading) {
            if (isLoading) {
                // Disable the button and show a spinner
                // $('#cover-spin').css("display", "block");
                document.querySelector("#submit").disabled = true;
                document.querySelector("#spinner").classList.remove("hidden");
                document.querySelector("#button-text").classList.add("hidden");
            } else {
                document.querySelector("#submit").disabled = false;
                document.querySelector("#spinner").classList.add("hidden");
                document.querySelector("#button-text").classList.remove("hidden");
            }
        }


  </script>
  </body>
</html>
