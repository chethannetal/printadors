<div class="container g-0 line_4 pt-150 pb-140">
  <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card text-center justify-content-center shaodw-lg  card-1 border-0 bg-white px-sm-2">
                <div class="card-body show  ">
                    <div class="row">
                      <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                        <div class="service__left-6" style="text-align: center;">
                          <h3 class="sec-title-6 title-anim" >Please select the option below to continue!</h3>
                        </div>
                          <p>We are constantly rethinking the future by creating the next generation of products, <span>brands and services from a hybrid perspective.</span></p>
                      </div>
                    </div>

                    </div>
                    <div class="radio-group row justify-content-between px-3 text-center a">
                        <div class="col-auto mr-sm-2 mx-1 card-block  py-0 text-center radio  " data-value="pay_as_go">
                            <div class="flex-row">
                                <div class="col">
                                    <div class="pic"> <img class="irc_mut img-fluid" src="<?php echo base_url(); ?>assets/frontend/imgs/6r0XCez.png" width="100" height="100"> </div>
                                    <p>Pay As You Go</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto ml-sm-2 mx-1 card-block  py-0 text-center radio selected " data-value="subscription">
                            <div class="flex-row">
                                <div class="col">
                                    <div class="pic"> <img class="irc_mut img-fluid" src="<?php echo base_url(); ?>assets/frontend/imgs/bGCqROr.png"  width="100" height="100"> </div>
                                    <p>Subscription</p>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="register_type" value="subscription">
                    </div>
                    <div class="row subscription_package">
                      <?php
                        $no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
                      ?>
                      <div class="row justify-content-md-center mb-3">
                        <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                          <div id="dropdown" class="bg-light rounded border text-center" style=" padding-top: 10px;">
                            <p style="font-size: 12pt;">Please select number of designers</p>
                            <select name="no_of_designer" class="bg-light designer">
                              <!-- <option value="">Click here to select</option> -->
                              <option value="1" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '1')) ? 'selected="selected"' : ''); ?>>1</option>
                              <option value="2" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '2')) ? 'selected="selected"' : ''); ?>>2</option>
                              <option value="3" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '3')) ? 'selected="selected"' : ''); ?>>3</option>
                              <option value="4" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '4')) ? 'selected="selected"' : ''); ?>>4</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row designer_1">
                        <?php
                          // $no_of_designer = 1;
                          $time = '1';
                          $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,1);
                          if($monthly_packages){
                            $i = 0;
                            foreach ($monthly_packages as $key => $mpckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? '$'.$mpckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Month</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $mpckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $mpckage->name; ?>"
                                  data-packageid="<?php echo $mpckage->id; ?>"
                                  data-priceid="<?php echo $mpckage->price_id; ?>"
                                  data-pamount="<?php echo $mpckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                        <?php
                          $time = '12';
                          $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,1);
                          if($annual_packages){
                            $i = 0;
                            foreach ($annual_packages as $key => $apckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($apckage->price) && !empty($apckage->price)) ? '$'.$apckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Year</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $apckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $apckage->name; ?>"
                                  data-packageid="<?php echo $apckage->id; ?>"
                                  data-priceid="<?php echo $apckage->price_id; ?>"
                                  data-pamount="<?php echo $apckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($apckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                      </div>

                      <div class="row designer_2" style="display: none">
                        <?php
                          // $no_of_designer = 1;
                          $time = '1';
                          $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,2);
                          if($monthly_packages){
                            $i = 0;
                            foreach ($monthly_packages as $key => $mpckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? '$'.$mpckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Month</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $mpckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $mpckage->name; ?>"
                                  data-packageid="<?php echo $mpckage->id; ?>"
                                  data-priceid="<?php echo $mpckage->price_id; ?>"
                                  data-pamount="<?php echo $mpckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                        <?php
                          $time = '12';
                          $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,2);
                          if($annual_packages){
                            $i = 0;
                            foreach ($annual_packages as $key => $apckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($apckage->price) && !empty($apckage->price)) ? '$'.$apckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Year</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $apckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $apckage->name; ?>"
                                  data-packageid="<?php echo $apckage->id; ?>"
                                  data-priceid="<?php echo $apckage->price_id; ?>"
                                  data-pamount="<?php echo $apckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($apckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                      </div>

                      <div class="row designer_3" style="display: none">
                        <?php
                          // $no_of_designer = 1;
                          $time = '1';
                          $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,3);
                          if($monthly_packages){
                            $i = 0;
                            foreach ($monthly_packages as $key => $mpckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? '$'.$mpckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Month</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $mpckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $mpckage->name; ?>"
                                  data-packageid="<?php echo $mpckage->id; ?>"
                                  data-priceid="<?php echo $mpckage->price_id; ?>"
                                  data-pamount="<?php echo $mpckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                        <?php
                          $time = '12';
                          $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,3);
                          if($annual_packages){
                            $i = 0;
                            foreach ($annual_packages as $key => $apckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($apckage->price) && !empty($apckage->price)) ? '$'.$apckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Year</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $apckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $apckage->name; ?>"
                                  data-packageid="<?php echo $apckage->id; ?>"
                                  data-priceid="<?php echo $apckage->price_id; ?>"
                                  data-pamount="<?php echo $apckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($apckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                      </div>

                      <div class="row designer_4" style="display: none">
                        <?php
                          // $no_of_designer = 1;
                          $time = '1';
                          $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,4);
                          if($monthly_packages){
                            $i = 0;
                            foreach ($monthly_packages as $key => $mpckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? '$'.$mpckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Month</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $mpckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $mpckage->name; ?>"
                                  data-packageid="<?php echo $mpckage->id; ?>"
                                  data-priceid="<?php echo $mpckage->price_id; ?>"
                                  data-pamount="<?php echo $mpckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                        <?php
                          $time = '12';
                          $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,4);
                          if($annual_packages){
                            $i = 0;
                            foreach ($annual_packages as $key => $apckage) {
                        ?>
                          <div class="col-12 col-md-6">
                            <div class="card border-0 bg-transparent">
                              <div class="card-body p-4 p-xxl-5">
                                <h2 class="h4 mb-2"><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></h2>
                                <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                <hr class="my-4 border-dark-subtle">
                                <h4 class="display-3 fw-bold text-primary m-0"><?php echo (isset($apckage->price) && !empty($apckage->price)) ? '$'.$apckage->price : ''; ?></h4>
                                <p class="text-secondary m-0">USD / Year</p>
                                <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $apckage->price*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $apckage->name; ?>"
                                  data-packageid="<?php echo $apckage->id; ?>"
                                  data-priceid="<?php echo $apckage->price_id; ?>"
                                  data-pamount="<?php echo $apckage->price; ?>" />

                                  </script>
                                </div>
                                <ul class="list-group list-group-flush m-0">
                                <?php
                                  $services = $this->CommonModel->list_services();
                                  foreach($services as $serv){
                                    $check_pack = $this->CommonModel->check_package_service($apckage->id,$serv->id);
                                ?>
                                  <li class="list-group-item bg-transparent">
                                    <?php echo (isset($check_pack->id)) ? '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                      <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x text-danger" viewBox="0 0 16 16">
                                      <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                    </svg>'; ?>

                                    <span> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                  </li>
                                <?php
                                  }
                                ?>
                                </ul>
                              </div>
                            </div>
                          </div>
                        <?php
                            }
                          }
                        ?>
                      </div>
                    </div>

                    <div class="row pay_as_go" style="display: none;">
                      <div class="card-body col-lg-12 p-4">
                        <p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>
                      </div>
                      <div class="col mt-3 request_verification_code_button mb-3" style="/*text-align: left;*/">
                          <a id="register_verification_submit" class="btn btn-primary">Request a Verification Code</a>
                          <a id="resend" href="javascript:void(0);" class="btn btn-danger disabled" style="display: none;">Resend<span id="in"> in </span> <span id="timer">2.00<sapn></a>
                      </div>

                      <div class="form-group otp_data_wait mt-3 mb-3" style="display: none;/*text-align: left;*/">
                          <p><strong style='color:red'>Please Wait...<br></strong></p>
                      </div>

                      <div class="row form-group otp_data mt-4" style="display: none;text-align: center">
                          <p class="mb-3 mt-3" style="font-weight: bold;margin-bottom: 0px;/*text-align: left;*/"><u>OTP:</u></p>
                          <div class="col-sm-4">
                          </div>
                          <div class="col-sm-4">
                              <input type="text" class="form-control" name="otp_code" placeholder="Enter OTP" value="">
                              <a style="" class="btn btn-primary btn-sm verify_otp mt-3 mb-3" data-user="<?php //echo $user_id; ?>">Verify OTP</a>
                          </div>
                          <div class="col-sm-4">
                          </div>
                          <!-- <div class="col-sm-3 mt-4" style="text-align: left;">
                              <a style="" class="btn btn-primary btn-sm verify_otp" data-user="<?php //echo $user_id; ?>">Verify OTP</a>
                          </div> -->
                      </div>
                      <input type="hidden" name="updated_sent_otp" value="" class="form-control">
                      <input type="hidden" name="updated_otp_id" value="" class="form-control">

                      <div class="row pay_as_go_register" style="display: none;text-align: left;">
                          <div class="mt-3 text-end">
                              <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Register</button>
                          </div>
                      </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col">
                            <p class="text-muted">A "Single transcript" is something you would have retrived in this way</p>
                        </div>
                    </div>
                    <div class="row justify-content-between">
                        <div class="col-auto">
                           <a class="btn-started btn-outline-secondary back_to_form" href="javascript:void(0);">  <i class="fa fa-angle-left" aria-hidden="true"></i> Back <span>
                            </span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>