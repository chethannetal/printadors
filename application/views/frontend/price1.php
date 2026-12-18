<!DOCTYPE html>
<html lang="en">


<head>
    <?php 
      $data['title'] = 'Printadors :: How it Works';
      $this->load->view('frontend/includes/head',$data); 
    ?>
      <style type="text/css">
    /* Responsive pricing table CSS */

/* 
- make mobile switch sticky
*/

article {
  width:100%;
  max-width:1000px;
  margin:0 auto;
  position:relative;
}
.newprice ul {
  display:flex;
  top:0px;
  z-index:10;
  padding-bottom:14px;
}
.newprice li {
  list-style:none;
  flex:1;
}
.newprice li:last-child {
  border-right:1px solid #DDD;
}

.newprice li.active button {
  background:#F5F5F5;
  color:#000;
}
.newprice button {
  width:100% !important;
  border: 1px solid #DDD;
  border-right:0;
  border-top:0;
  padding: 10px;
  background:#FFF;
  font-size:14px;
  font-weight:bold;
  height:60px;
  color:#999
}
table { border-collapse:collapse; table-layout:fixed; width:100%; }
th { background:#FFF; display:none; }
td, th {
  height:53px
}
td,th { border:1px solid #DDD; padding:10px; empty-cells:show; }
td,th {
  text-align:left;
}
td+td, th+th {
  text-align:center;
  display:none;
}
td.default {
  display:table-cell;
}
.bg-grey {
  border-top:3px solid #5E6A71;
  border-bottom:1px solid #fff;  
  background-color:#fff;
}
.bg-ltpurple {
  border-top:3px solid #b197b7;
  border-bottom:1px solid #f4eef6;    
  background-color:#f4eef6
}
.bg-purple {
  border-top:3px solid #714e71;  
  border-bottom:1px solid #e2cee3;  
  background-color:#e2cee3;
}
.bg-membership {
  Height:10px !important;
  border-top:3px solid #0097CF;
}
.sep {
  background:#55499f;
  font-weight:bold;
  color:white;
  font-size:16px;
  border-top:1px solid #55499f;
}
td.short{
   height:20px !important;
   border-bottom:1px solid #fff;    
   background-color:#fff;
}
td.shortltpurple{
   height:20px !important;
   border-bottom:1px solid #f4eef6;    
   background-color:#f4eef6;
}
td.shortpurple{
   height:20px !important;
   border-bottom:1px solid #e2cee3;  
   background-color:#e2cee3;
   display:table-cell;
}
td.price{
   height:20px !important;
   border-top:0px;
   border-bottom:0px;
   text-align:center;
}
td.priceltpurple{
   height:20px !important;
   border-top:0px;
   border-bottom:0px;
   text-align:center;
   background-color:#f4eef6;  
}
td.pricepurple{
   height:20px !important;
   border-top:0px;
   border-bottom:0px;
   text-align:center;
   background-color:#e2cee3;
   display:table-cell;  
}
td.priceheader{
   height:20px !important;
   border:0;
   font-size:25px;
   font-weight:bold;
}
td.description{
   height:20px !important;
   border-top:0px;
   text-align:center;
   border-bottom:0px;
}
td.descriptionltpurple{
   height:20px !important;
   border-top:0px;
   text-align:center;
   background-color:#f4eef6;  
   border-bottom:0px;  
}
td.descriptionpurple{
   height:20px !important;
   border-top:0px;
   text-align:center;
   background-color:#e2cee3;  
   border-bottom:0px;  
   display:table-cell;  
}
td.grey{
   background-color:#fff;   
   color:#5e6a71;
}
td.ltpurple{
   background-color:#f4eef6;   
   display:table-cell;
   color:#8e258d;
}
td.purple{
   background-color:#e2cee3;
   color: #8e258d;
}
.txt-l { font-size:28px; font-weight:bold; }
/*--.txt-top { position:relative; top:-9px; left:-15px; }--*/
.txt-top { position:relative; top:15px; }
.tick { font-size:18px; color:#5e6a71; }
.tickltpurple { font-size:18px; color:#b079b1; }
.tickltpurplesmallfont { font-size:16px; color:#b079b1; }
.tickpurple { font-size:18px; color:#8e258d; }
.donotshow {
  border:0;
  background:none;
}
.hidetop {
  border-top:1px solid #ddd;
  border-bottom:0px;
  background:none;
}

@media (min-width: 640px) {
 .newprice ul {
    display:none;
  }
  td,th {
    display:table-cell !important;
  }
  td,th {
    width: 280px;
  
  }
  td+td, th+th {
    width: auto;
  }
}
  </style>
</head>


<body>

  <!-- Header area start -->
      <?php 
        $this->load->view('frontend/includes/header',$data); 
      ?>
  
  <!-- Header area end -->


  <!-- Offcanvas area start -->
  
  <!-- Offcanvas area end -->


  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>
        <section class="faq__area pt-110 pb-150">
          <div class="container">
       <article class="pt-140 newprice">

  <ul>
    <li class="bg-grey">
      <button>Pay As You Go</button>
    </li>
    <li class="bg-ltpurple">
      <button>Premium</button>
    </li>
    <li class="bg-purple active">
      <button>Web Premium</button>
    </li>
  </ul>
  <table>
    <thead>
      <tr>
        <th class="donotshow"></th>
        <th class="bg-grey">Pay As You Go</th>
        <th class="bg-ltpurple">Premium</th>
        <th class="bg-purple default">Web Premium</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="donotshow"></td>
        <td class="short"><span class="txt-top">Starting At</span></td>
        <td class="shortltpurple"><span class="txt-top">Starting At</span></td>
        <td class="shortpurple"><span class="txt-top">Starting At</span></td>
      </tr>
      <tr>
        <td class="priceheader">OUR SERVICES</td>
        <td class="price"><span class="txt-l">$95/hr</span></td>
        <td class="priceltpurple"><span class="txt-l">$99/monthly</span></td>
        <td class="pricepurple"><span class="txt-l">$699/Yearly</span></td>
      </tr>
      <tr>
        <td class="donotshow"></td>
        <td class="description">An ideal choice for special events, conferences, holiday parties, and more</td>
        <td class="descriptionltpurple">For companies looking for the easiest way to bring the benefits of massage into the office</td>
        <td class="descriptionpurple">The perfect choice for organizations who need a more customized option</td>
      </tr>
      <tr>
        <td colspan="4" class="sep">Volume Discounts</td>
      </tr>
      <tr>
        <td>2-10 hr/mo</td>
        <td class="grey"><strong>$95</strong> /hr</td>
        <td class="ltpurple"><strong>$80</strong> /hr</td>
        <td class="purple"><strong>---</strong></td>
      </tr>
      <tr>
        <td>11-30 hr/mo</td>
        <td class="grey"><strong>$90</strong> /hr</td>
        <td class="ltpurple"><strong>$75</strong> /hr</td>
        <td class="purple"><strong>$80</strong> /hr</td>
      </tr>
      <tr>
        <td>31+ hr/mo</td>
        <td class="grey"><strong>$85</strong> /hr</td>
        <td class="ltpurple"><strong>$70</strong> /hr</td>
        <td class="purple"><strong>$75</strong> /hr</td>
      </tr>
      <tr>
        <td colspan="4" class="sep">Relaxing Participant Experience</td>
      </tr>
      <tr>
        <td>Aromatheraphy (on request)</td>
        <td><span class="tick">&#10004;</span></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Certified, Expert Massage Therapists</td>
        <td><span class="tick">&#10004;</span></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Soothing Music</td>
        <td><span class="tick">&#10004;</span></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td colspan="4" class="sep">Stress-Free Scheduling</td>
      </tr>
      <tr>
        <td>Online Scheduling for Participants</td>
        <td><span class="tick">&#10004;</span></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Manager Calendar Integration</td>
        <td><span class="tick">&#10004;</span></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Priority Customer Support</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Participant Calendar Integration</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurplesmallfont">Coming Soon</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Participant Scheduling Mobile App</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurplesmallfont">Coming Soon</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Participant Technical Support</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <td colspan="4" class="sep">Simplified Account Management</td>
      </tr>
      <tr>
        <td>Multi-Location Management</td>
        <td><span class="tick">&#10004;</span></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>License, Insurance, & Legal Compliance</td>
        <td><span class="tick">&#10004;</span></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Dedicated Account Manager</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Automated Billing</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td colspan="4" class="sep">Increased Engagement through Utilization Support</td>
      </tr>
      <tr>
        <td>Marketing Campaigns to Participants</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Additional Marketing Collateral Available</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Utilization Assistance and Support</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Massage Therapist Selection</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Manager Schedule Support</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple">&#10004;</span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Text or Email Appt. Reminders</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td colspan="4" class="sep">Customization to Fit Your Massage Needs</td>
      </tr>
      <tr>
        <td>Custom Scheduling Control</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Booking Restrictions</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Customized Membership Set Up</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Participant Upgrade Option</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Subsidized Membership Option</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Online Participant Payment Portal</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td colspan="4" class="sep">Reporting and Analytics</td>
      </tr>
      <tr>
        <td>Utilization Reports</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
      <tr>
        <td>Utilization Improvement Consultation</td>
        <td></td>
        <td class="ltpurple"><span class="tickltpurple"></span></td>
        <td class="purple"><span class="tickpurple">&#10004;</span></td>
      </tr>
    </tbody>
  </table>

</article>
</div>
</section>
       
         
      </main>


      <!-- Footer area start -->
      	<?php
            $this->load->view('frontend/includes/footer'); 
      	?>
      <!-- Footer area end -->

    </div>
  </div>



  <!-- All JS files -->
  	<?php
      $this->load->view('frontend/includes/foot'); 
    ?>
<script type="text/javascript">
// Responsive pricing table JS

$("ul").on("click", "li", function() {
  var pos = $(this).index() + 2;
  $("tr")
    .find("td:not(:eq(0))")
    .hide();
  $("td:nth-child(" + pos + ")").css("display", "table-cell");
  $("tr")
    .find("th:not(:eq(0))")
    .hide();
  $("li").removeClass("active");
  $(this).addClass("active");
});

// Initialize the media query
var mediaQuery = window.matchMedia("(min-width: 640px)");

// Add a listen event
mediaQuery.addListener(doSomething);

// Function to do something with the media query
function doSomething(mediaQuery) {
  if (mediaQuery.matches) {
    $(".sep").attr("colspan", 4);
  } else {
    $(".sep").attr("colspan", 2);
  }
}

// On load
doSomething(mediaQuery);
</script>

</body>


</html>