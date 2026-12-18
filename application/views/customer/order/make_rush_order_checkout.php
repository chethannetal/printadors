<!doctype html>
<html lang="en">

    
    <head>
        
        <?php 
            $data['title'] = 'Customer :: Make Rush Order Checkout | Printadors';
            $this->load->view('customer/includes/head',$data); 
        ?>
        <script src="https://js.stripe.com/v3/"></script>


    </head>

    
    <body>

    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            
            <?php 
                $this->load->view('customer/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'orders';
                $this->load->view('customer/includes/sidebar',$data); 
            ?>
            <!-- Left Sidebar End -->
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Order Detail</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                            <li class="breadcrumb-item active">Order Detail</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="text-muted">
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Order Name:</h5>
                                                        <p><?php echo (isset($order_data->order_name) && !empty($order_data->order_name)) ? $order_data->order_name : ''; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted text-sm-end">
                                                    
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Order Date:</h5>
                                                        <p><?php echo (isset($order_data->date_added) && !empty($order_data->date_added)) ? date("m-d-Y", strtotime($order_data->date_added)) : ''; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">
                                                    <?php 
                                                        $category_details = $this->CommonModel->get_category_details($order_data->category);
                                                    ?>
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Category:</h5>
                                                        <p><?php echo ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : ''); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted text-sm-end">
                                                    <?php 
                                                        $sub_category_details = $this->CommonModel->get_sub_category_details($order_data->sub_category);
                                                    ?>
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Sub Category:</h5>
                                                        <p><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Medium:</h5>
                                                        <p><?php echo ((isset($order_data->medium) && !empty($order_data->medium)) ? $this->CommonModel->get_data_name_by_id($order_data->medium) : ''); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted text-sm-end">
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Output File:</h5>
                                                        <p><?php 
                                                                $selected_output_file  = (isset($order_data->output_file) && !empty($order_data->output_file)) ? (explode(', ', $order_data->output_file)) : '';
                                                                if($selected_output_file){
                                                                    foreach ($selected_output_file as $key => $value) {
                                                                        echo ((isset($value) && !empty($value)) ? strtoupper($this->CommonModel->get_data_name_by_id($value)).', ' : '');
                                                                    }
                                                                }
                                                            ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted">
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Paying Amount:</h5>
                                                        <h3><?php echo (!empty($this->aauth->get_system_var('rush_order_amount')) ? '$'.$this->aauth->get_system_var('rush_order_amount') : 0); ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <form id="payment-form" action="<?php echo base_url(); ?>customer/pay_as_go_checkout" method="POST" enctype="multipart/form-data">
                                            <div id="link-authentication-element">
                                            <!--Stripe.js injects the Link Authentication Element-->
                                            </div>
                                            <div id="payment-element" class="mt-4">
                                            <!--Stripe.js injects the Payment Element-->
                                            </div>
                                            <button id="submit" class="btn btn-primary mt-4">
                                                <div class="spinner hidden" id="spinner"></div>
                                                <span id="button-text">Pay now</span>
                                            </button>
                                            <div id="payment-message" class="hidden mt-2"></div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                <?php 
                    $this->load->view('customer/includes/footer'); 
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('customer/includes/foot'); 
        ?>

        <script type="text/javascript">
            let createPaymentUrl = '';
            let customerEmail = "<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : '' ); ?>";
            let customerId = "<?php echo ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''); ?>";
            let orderId = "<?php echo ((isset($order_id) && !empty($order_id)) ? $order_id : ''); ?>";
            let tempId = "<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>";
            let amount = "<?php echo ((isset($amount) && !empty($amount)) ? $amount : ''); ?>";

            let enctempId = "<?php echo ((isset($order_id) && !empty($order_id)) ? base64_encode($order_id) : ''); ?>";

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
                const { clientSecret } = await fetch("http://localhost/printadorsnew/customer/create_rush_order_payment", {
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
                        return_url: "http://localhost/printadorsnew/customer/update_rush_order_payment?order_id="+enctempId,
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
