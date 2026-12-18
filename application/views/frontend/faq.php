<!DOCTYPE html>
<html lang="en">


<head>
    <?php 
      $data['title'] = 'Printadors - Unlimited Graphic Design Solution';
      $this->load->view('frontend/includes/head',$data); 
    ?>
    <style>
      .accordion-body p{
        padding-bottom: 15px;

      }
      .faq__list .accordion-body, .faq__list-6 .accordion-body, .faq__list-3 .accordion-body {
    padding-left: 0;
    min-height: 25px; 
}
    </style>
</head>
<body>
  <?php
    $this->load->view('google_analytics_body_tag'); 
  ?>
  <!-- Header area start -->
      <?php 
        $this->load->view('frontend/includes/header',$data); 
      ?>
  
  <!-- Header area end -->
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>

         <section class="faq__area-6">
          <div class="container g-0  pt-130 pb-140">
            <div class="row">
              <div class="col-xxl-12">
                <div class="sec-title-wrapper">
                  <h2 class="sec-title-2 animation__char_come">FAQ</h2>
                  <p class="">Frequently asked question (FAQ)</p>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-xxl-12">
                <div class="faq__list-6">
                  <div class="accordion" id="accordionExample">
                    <!-- <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button " type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                         In which nations does Printadors provide its services?
                        </button>
                      </h2>
                      <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors caters to clients globally! Our team collaborates with you remotely, ensuring that regardless of your location – be it a fixed workspace or a mobile setting – we handle your design needs effectively.</p>
                        </div>
                      </div>
                    </div> -->

                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                          Who can benefit from Printadors services?
                        </button>
                      </h2>
                      <div id="collapseTwo" class="accordion-collapse collapse show" aria-labelledby="headingTwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                         <ul>
                           <li>• Service Centres</li>
                           <li>• Spas & Salons</li>
                           <li>• Printing Companies</li>
                           <li>• Churches</li>
                           <li>• Not-For-Profits</li>
                           <li>• Charities</li>
                           <li>• E-Commerce and Retail Shops</li>
                           <li>• Affiliate Marketers </li>
                           <li>• Restaurants</li>
                           <li>• Law Firms</li>
                           <li>• Educational Institutions</li>
                           <li>• Real Estate Agents</li>
                           <li>• Mortgage Agents</li>
                           <li>• Insurance Agents</li>
                           <li>• Marketing Agencies</li>
                           <li>• Social Media Managers</li>
                           <li>• Business Development Managers</li>
                           <li>• Amazon & Other Ecommerce Merchants</li>
                         </ul>
                         <p>
                           Printadors is suitable for startups, SMEs, marketers, creative agencies, freelancers, and entrepreneurs – essentially, anyone seeking affordable and high-quality graphic design services on a continuous basis. Utilizing Printadors gives you the experience of having an in-house designer without the substantial cost.
                         </p>
                        </div>
                      </div>
                    </div>

                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                          What does the term "unlimited" encompass?
                        </button>
                      </h2>
                      <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors unlimited graphic design service encompasses limitless design requests and revisions. This means you can submit as many requests as needed, and our team will work through them promptly. Upon receiving your requests, your dedicated Project Manager will review them for necessary details before assigning them to your design team.</p>
                          <p>By default, requests are completed in the order they are submitted. However, if you wish to change the order, prioritize specific tasks, or make adjustments, simply inform our Project Manager.</p>
                          <p>We operate on a first-come, first-served basis, entering requests into your design team’s queue based on the order of receipt. The team then works diligently to deliver them.</p>
                          <p>On average, designs or revisions are delivered within 24 - 48 hours with the Printadors Graphics subscription (applicable to designs like social media posts, web banners, and single-sided print designs). For the Printadors Video subscription, expect to receive one 30-60 second video every 2-4 business days on average. Complex tasks will be estimated accordingly upon request.</p>
                          <p>As our collaboration progresses and we gain a better understanding of your brand(s) and vision, the review and revision process becomes more efficient. This allows you to accomplish an increasing number of design projects, all covered by our flat or monthly or yearly fee.</p>
                        </div>
                      </div>
                    </div>

                    <!-- <div class="accordion-item">
                      <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                          What is Printadors?
                      </button>
                      </h2>
                      <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors is a subscription-based service providing limitless design options, covering both graphic and video design without any restrictions.</p>
                          <p>
                            With Printadors, individuals and entities such as marketers, startups, and SMEs can collaborate with a Dedicated Design Team to handle and oversee all their design projects conveniently in one centralized platform.
                          </p>
                          <p>Printadors makes customized design accessible and adaptable, ensuring affordability and flexibility. Our client base spans the globe, serving individuals and businesses in countries
                          </p>
                        </div>
                      </div>
                    </div> -->

                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                          What's included with my monthly subscription fee?
                        </button>
                      </h2>
                      <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors subscription comes with features designed to simplify the process of creating and overseeing your design requests.</p>
                          <p>Printadors Graphics, our comprehensive graphic design subscription, stands out from the rest. In contrast to companies offering multiple service tiers and limited standard subscriptions, Printadors provides a single graphic design subscription encompassing ALL your design requirements, eliminating the need for additional premiums. Whether it's everyday marketing materials, custom illustrations (including intricate brand mascots), landing page designs, or GIFs for distinctive campaigns, our subscription covers it all. Recognizing the diverse and evolving nature of your design needs, we have crafted a versatile subscription capable of handling any design request.</p>
                          <p>Printadors video design and motion graphics, empowers you to enhance existing video footage or images, or we can create and animate from scratch. Acknowledging the dynamic nature of your video content requirements, whether for websites, email campaigns, social media, or other platforms, we offer a diverse range of video solutions to meet your needs.</p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                          Are there any hidden fees?
                        </button>
                      </h2>
                      <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Absolutely no hidden fees exist. Your sole payment obligation is the flat monthly / Yearly fee. This fee encompasses all taxes and any other associated charges, leaving no surprises beyond the transparent flat rate.
                          </p>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="accordion-item">
                      <h2 class="accordion-header" id="headingSeven">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                          Which method of payment can I use?
                        </button>
                      </h2>
                      <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>We accept all types of payments.
                          </p>
                        </div>
                      </div>
                    </div> -->
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingEight">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                          Am I in a long-term contract with you?
                        </button>
                      </h2>
                      <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Certainly not. We provide a monthly / Yearly subscription and Pay as you go precisely to offer you the flexibility to cancel at any time without any hassle.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingNeine">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseNeine" aria-expanded="false" aria-controls="collapseNeine">
                          What does my billing cycle look like and when will I be billed?
                        </button>
                      </h2>
                      <div id="collapseNeine" class="accordion-collapse collapse" aria-labelledby="headingNeine"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Billing operates on monthly or yearly cycle. While your subscription remains active, recurring billing will occur on the same day that your initial full subscription started. 
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                          How hard is it to cancel the subscription?
                        </button>
                      </h2>
                      <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Canceling is a straightforward process at Printadors – no complexity involved. No extensive documentation or complicated procedures. You have the freedom to cancel at any time. Simply log in to your Printador account and with just a few clicks, your cancellation is done. Alternatively, reach out to your dedicated Project Manager for support. We only have one request: share your feedback by answering the question, "What could we have done better?" because your input is valuable to us.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingEleven">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
                          Can I pause my account if I don't have a lot of requests to make?
                        </button>
                      </h2>
                      <div id="collapseEleven" class="accordion-collapse collapse" aria-labelledby="headingEleven"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>No We do not have any options as such
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwelve">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwelve" aria-expanded="false" aria-controls="collapseTwelve">
                          How can I cancel my subscription?
                        </button>
                      </h2>
                      <div id="collapseTwelve" class="accordion-collapse collapse" aria-labelledby="headingTwelve"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Canceling is easy – just log in to your Printadors account at www.printadors.com and complete the process with a few clicks. Alternatively, seek assistance from your dedicated Project Manager. We only have one request: share your thoughts on "What could we have done better?" as we highly value your feedback.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirteen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirteen" aria-expanded="false" aria-controls="collapseThirteen">
                          Can I get a refund if I haven't used my account recently?
                        </button>
                      </h2>
                      <div id="collapseThirteen" class="accordion-collapse collapse" aria-labelledby="headingThirteen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>We acknowledge that your workflow may evolve, and that's why we allow you the flexibility to cancel at any time. Given that Printadors operates on a monthly / Yearly subscription model with the option to cancel at your convenience, please note that we do not offer refunds for periods of inactivity.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingFourteen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseFourteen" aria-expanded="false" aria-controls="collapseFourteen">
                          What file formats for design does Printadors support?
                        </button>
                      </h2>
                      <div id="collapseFourteen" class="accordion-collapse collapse" aria-labelledby="headingFourteen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>For video requests, kindly furnish any video files requiring editing or enhancement in either MOV or MP4 format. The cumulative size of your video files should not exceed 5GB.Graphic design tasks are executed in Photoshop, PSD and JPG files will be default. For tasks completed in Illustrator, AI and JPG files will be provided. Figma Files will be given for Figma-based tasks, Adobe XD files for Adobe XD tasks, and INDD and PDF files for InDesign tasks.
                          </p>
                          <p>Video requests will be delivered in either MP4 or JPEG (for thumbnails) format, depending on the request type. If you have specific format requirements (including MOV or GIF), simply inform your Project Manager when making a request, and they will accommodate your preferences.

                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingFifteen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseFifteen" aria-expanded="false" aria-controls="collapseFifteen">
                         Which countries does Printadors extend its services to?
                        </button>
                      </h2>
                      <div id="collapseFifteen" class="accordion-collapse collapse" aria-labelledby="headingFifteen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors caters to clients globally! Our team collaborates with you remotely, ensuring that regardless of your location – be it a fixed workspace or a mobile setting – we handle your design needs effectively.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingSixteen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseSixteen" aria-expanded="false" aria-controls="collapseSixteen">
                          Can you explain the operation of the Subscription?
                        </button>
                      </h2>
                      <div id="collapseSixteen" class="accordion-collapse collapse" aria-labelledby="headingSixteen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>We prioritize your requests based on a first-come, first-served system, entering them into your design team's queue in the order of their reception. Your dedicated team then proceeds to fulfill these requests.
                          </p>
                          <p>
                            On average, you can anticipate receiving graphic designs or revisions within 24 hours (applicable to designs such as social media posts, web banners, and single-sided print designs). For videos lasting 30-60 seconds, the average delivery time is every 2-4 business days. Should you have more intricate tasks, inform us, and we will provide an estimated timeframe.
                          </p>
                          <p>
                            Given the distinct workflows and specific turnaround times for graphic designs and videos, the completion of one does not impede the other.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingHeigteen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseHeigteen" aria-expanded="false" aria-controls="collapseHeigteen">
                          What is the daily task allocation for my team?
                        </button>
                      </h2>
                      <div id="collapseHeigteen" class="accordion-collapse collapse" aria-labelledby="headingHeigteen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Under the Printadors subscription or Pay as Go, your Dedicated Design Team will actively handle two tasks simultaneously, dedicating 2-2.5 hours each business day to fulfill your requests and an equivalent time frame for your video design requirements.</p>
                          <p>For those seeking a heightened volume of outputs and expedited turnarounds, additional Designers can be added. Each supplemental subscription brings an extra 2-2.5 hours devoted to completing your requests. For example, with two Designers, you'll benefit from 4-5 hours allocated to your requests, and so forth.</p>
                          <p>As your team progresses through tasks, you'll observe the transition from "Pending Design" to "Work in Progress," while new requests commence promptly.

                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingSeventeen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseSeventeen" aria-expanded="false" aria-controls="collapseSeventeen">
                          How do I determine the most suitable Printadors Subscription for my business?
                        </button>
                      </h2>
                      <div id="collapseSeventeen" class="accordion-collapse collapse" aria-labelledby="headingSeventeen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors provides two distinct subscription options: Printadors “Pay as you Go” and “Subscription”. Here's a breakdown of their differences:</p>
                          <p>Printadors Pay as you Go:</p>
                          <p>Pay-as-You-Go, there's no need to commit to a monthly / Yearly subscription. Enjoy the freedom to use our graphic designing services whenever you need them. It offers an extensive range of print and digital designs, catering to your day-to-day marketing requirements, all under a competitive fee. This subscription encompasses Custom Illustrations, Landing Pages, and Animated GIFs for comprehensive campaigns or special projects. Our pricing is transparent and straightforward. You only pay for the designs you request, making it a cost-effective solution for your specific design needs. Tailored for those specifically seeking video design services, independently for marketing videos providing a broader array of design options. </p>
                          <p>Printadors Subscription:</p>
                          <p>Subscription service, is your passport to hassle-free, unlimited design creativity! Whether you're a thriving business or an individual with consistent design needs, our subscription model offers a seamless and cost-effective solution tailored to your ongoing requirements.Subscription incorporates all features, offering a discounted flat monthly / Yearly fee. It's an ideal choice for those desiring a versatile and all-encompassing design solution.</p>
                          <p>Moreover, with any Printadors subscription, you have the flexibility to invite additional graphic Designer. Simply select your preferred subscription(s) during the checkout process.</p>
                          
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingNeinteen">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseNeinteen" aria-expanded="false" aria-controls="collapseNeinteen">
                          If I have multiple Graphic Designer subscriptions, will it expedite turnaround times?
                        </button>
                      </h2>
                      <div id="collapseNeinteen" class="accordion-collapse collapse" aria-labelledby="headingNeinteen"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Certainly! If you possess multiple graphic designer subscriptions, you will indeed experience an enhanced output. To illustrate, having 2 graphic design subscriptions translates to receiving twice the number of outputs compared to a single Graphic Design subscription.</p>
                          <p>It's essential to note that if you hold multiple graphic design subscription, their workflows and turnaround times operate independently. Each subscription features its own distinct turnaround times, dedicated design teams, and output quotas.</p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwenty">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwenty" aria-expanded="false" aria-controls="collapseTwenty">
                          What should I do if the signup link is not functioning?
                        </button>
                      </h2>
                      <div id="collapseTwenty" class="accordion-collapse collapse" aria-labelledby="headingTwenty"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>If you encounter difficulties signing up through the link provided in our advertisements, it may be due to the presence of an ad blocker on your browser. To address this issue, consider temporarily disabling your ad blocker or adding the Printadors domain (www.Printadors.com) to your ad blocker's whitelist.</p>
                          <p>If the problem persists despite these steps, please don't hesitate to contact us through support at www.Printadors.com. Our team is readily available to assist you!</p>

                          </p>
                          <ul>
                            <li>
                              
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentyone">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentyone" aria-expanded="false" aria-controls="collapseTwentyone">
                          Can you provide more information about the location of your team?
                        </button>
                      </h2>
                      <div id="collapseTwentyone" class="accordion-collapse collapse" aria-labelledby="headingTwentyone"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors is headquartered in Houston, Texas, USA, operating in the Central Standard Time (CT) zone. Our dedicated design team consists designers based in offices across different time zones. This strategic arrangement ensures prompt responses to client inquiries and efficient handling of design requests, reflecting our commitment to meeting client timelines.</p>
                          <p>Central to Printadors' operations is our policy of not outsourcing work or engaging freelancers. This decision underscores our dedication to consistently delivering high-quality designs. We prioritize building strong internal teams and nurturing environments where team members can thrive creatively. This approach aligns with our philosophy of empowering our team to exceed expectations in graphic design.

                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentytwo">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentytwo" aria-expanded="false" aria-controls="collapseTwentytwo">
                          Is Printadors equipped to handle the growth of my expanding business?
                        </button>
                      </h2>
                      <div id="collapseTwentytwo" class="accordion-collapse collapse" aria-labelledby="headingTwentytwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Certainly. If your design needs surpass the capacity of a single Designer subscription, you have the flexibility to add extra Designer subscriptions at your convenience. </p>
                          <p> Each added Designer subscription not only increases the quantity of designs you receive but also accelerates the speed of their delivery. For instance, introducing one more designer subscription will effectively double the number of designs completed for you each business day.</p>

                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentythree">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentythree" aria-expanded="false" aria-controls="collapseTwentythree">
                          What is the cost associated with your service?
                        </button>
                      </h2>
                      <div id="collapseTwentythree" class="accordion-collapse collapse" aria-labelledby="headingTwentythree"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Printadors offers two pricing options: a subscription plan at $582 USD per month or $6402* USD per year (*One month free on the annual package), and a “Pay as you Go” option. There are no setup fees, no minimum terms, and no cancellation penalties. We pride ourselves on not requiring any contracts, ensuring flexibility for our clients.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentyfour">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentyfour" aria-expanded="false" aria-controls="collapseTwentyfour">
                          How should I handle an urgent design request?
                        </button>
                      </h2>
                      <div id="collapseTwentyfour" class="accordion-collapse collapse" aria-labelledby="headingTwentyfour"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>If your request is time-sensitive, please mark as “Rush Order” of it when providing the details. We will make every effort to prioritize it in the queue and inform you of the expected delivery time.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentyfive">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentyfive" aria-expanded="false" aria-controls="collapseTwentyfive">
                          Is there a limit to the number of requests I can submit concurrently?
                        </button>
                      </h2>
                      <div id="collapseTwentyfive" class="accordion-collapse collapse" aria-labelledby="headingTwentyfive"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Feel free to submit an unlimited number of requests. Our dedicated Design Manager will review them to ensure we have all the necessary details and then assign them to your design team. By default, requests are completed in the order of submission. However, if you need to alter the order, prioritize specific tasks, or make changes, simply edit the order or inform our Design Manager. We understand that priorities and deadlines can shift, and we are here to be as flexible as possible to assist you in meeting your goals.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentysix">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentysix" aria-expanded="false" aria-controls="collapseTwentysix">
                          Who is responsible for fulfilling my design requests?
                        </button>
                      </h2>
                      <div id="collapseTwentysix" class="accordion-collapse collapse" aria-labelledby="headingTwentysix"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Your dedicated design team, consisting of Design Manager and specialized designers, takes care of it! The Design Manager evaluates your needs and assigns the request to the most suitable designer. Once a request is completed, we proceed to address your next one.</p>
                          <p>We handle your requests in pairs, following a first-requested, first-fulfilled approach. This ensures that you receive what you need swiftly. Should the priority of your requests change after submission, inform your Design Manager. They can pause ongoing requests and prioritize tasks that have become more time-sensitive.
                          </p>

                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentyseven">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentyseven" aria-expanded="false" aria-controls="collapseTwentyseven">
                          What specific details should be included in a design request?
                        </button>
                      </h2>
                      <div id="collapseTwentyseven" class="accordion-collapse collapse" aria-labelledby="headingTwentyseven"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>For optimal results, consistently provide the following details: size, orientation, format (print, digital, or video), preferred colors, inspiration designs, and text copy. In the case of video requests, also include your preferred style of background music.</p>
                          <p>Being as descriptive as possible reduces the need for multiple revisions and ensures that we can best meet your expectations.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentyeight">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentyeight" aria-expanded="false" aria-controls="collapseTwentyeight">
                          What is the process for submitting and managing design requests? Is there a restriction on the number of brands for which I can submit requests?
                        </button>
                      </h2>
                      <div id="collapseTwentyeight" class="accordion-collapse collapse" aria-labelledby="headingTwentyeight"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>You can submit your Orders through our application, www.printadors.com. There is no limit. We are pleased to assist you with any number of designs you require.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingTwentynine">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseTwentynine" aria-expanded="false" aria-controls="collapseTwentynine">
                          How can I request revisions to the designs?
                        </button>
                      </h2>
                      <div id="collapseTwentynine" class="accordion-collapse collapse" aria-labelledby="headingTwentynine"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Your committed design team will handle your design from the initial draft to the final product, including all the revisions you may need. Simply communicate the details of the revisions by adding a comment when you decline the order when sent for approval.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirty">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirty" aria-expanded="false" aria-controls="collapseThirty">
                         Is there a contractual agreement that needs to be signed?
                        </button>
                      </h2>
                      <div id="collapseThirty" class="accordion-collapse collapse" aria-labelledby="headingThirty"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>No, contracts are not part of our service. We operate on a month-to-month basis and Year-to-Year or Pay as you Go, charging a flat rate.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtyone">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtyone" aria-expanded="false" aria-controls="collapseThirtyone">
                          Are design templates utilized by Printadors?
                        </button>
                      </h2>
                      <div id="collapseThirtyone" class="accordion-collapse collapse" aria-labelledby="headingThirtyone"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>At Printadors, we provide tailor-made designs crafted either entirely from scratch or by combining custom design elements with customized stock components, based on what best suits the client's requirements.
                          </p>
                          <p>
                            When incorporating stock elements, we ensure they are properly licensed for your use as the end-user, excluding resale.
                          </p>
                          <p>
                            For clients seeking designs intended for resale, we exclusively deliver fully custom designs. Please inform your Design Manager about the intended use of your designs when submitting your requests.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtytwo">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtytwo" aria-expanded="false" aria-controls="collapseThirtytwo">
                          Is it permissible to resell any designs created by Printadors?
                        </button>
                      </h2>
                      <div id="collapseThirtytwo" class="accordion-collapse collapse" aria-labelledby="headingThirtytwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>If you intend to resell any designs created by your Printadors Team, kindly inform your Design Manager when submitting your design request. Your team will then generate the design from the ground up, granting you full rights for resale.</p>
                          <p>For other design requests, where you, as the end-user, won't be reselling the design, your team will craft it from scratch or incorporate stock elements or photos as necessary to align with your brief.</p>
                          <p>It's important to note that we meticulously verify every element and stock photo used to ensure proper licensing. Additionally, we assume that materials provided to us by you are duly licensed and owned. If unlicensed materials are supplied to Printadors, we cannot be held responsible for the rights associated with the final design.</p>

                        </div>
                      </div>
                    </div>
                    <!-- <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtythree">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtythree" aria-expanded="false" aria-controls="collapseThirtythree">
                          What is the source of Printdors stock photos, videos, animations, fonts, icons, and elements?
                        </button>
                      </h2>
                      <div id="collapseThirtythree" class="accordion-collapse collapse" aria-labelledby="headingThirtythree"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>We meticulously search the internet to find the finest fonts, photos, icons, videos, animations, and elements, often utilizing reputable free resources. Moreover, each Printadors Subscription / Pay as you Go comes with an additional benefit – 80 stock photos incorporated into your designs from premium stock photo sites, an $120 value every month of your subscription!</p>
                          <p>With a Pay as you go subscription, your designs will feature up to 50 premium stock images, totaling a $80 value each month of your subscription.</p>
                          <p>Regardless of the source, we guarantee that each element is accompanied by the appropriate license for your use as the end-user within your design. If, however, you plan to use your design for resale, kindly inform us, and we will ensure that your design only includes elements suitable for that purpose.</p>
                        </div>
                      </div>
                    </div> -->
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtyfour">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtyfour" aria-expanded="false" aria-controls="collapseThirtyfour">
                          How is confidentiality maintained by Printadors?
                        </button>
                      </h2>
                      <div id="collapseThirtyfour" class="accordion-collapse collapse" aria-labelledby="headingThirtyfour"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>We maintain strict confidentiality regarding our clients' details and never disclose such information. However, we may showcase some of the designs we create for you in our portfolio. If you wish to exclude your designs from our samples, please inform us through our Support email at www.pintadors.com.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtyfive">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtyfive" aria-expanded="false" aria-controls="collapseThirtyfive">
                          Who retains ownership rights to the designs produced by Printadors?
                        </button>
                      </h2>
                      <div id="collapseThirtyfive" class="accordion-collapse collapse" aria-labelledby="headingThirtyfive"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>The ownership rights to all designs created by Printadors for you during your paid subscription belong to you. If you intend to resell any designs, please inform your Design Manager during the design request. Your team will then craft the design from scratch, ensuring you have full rights for resale.</p>
                          <p>For other design requests where you are the end-user and not reselling, your team will create the design from scratch or use stock elements/photos as needed.</p>
                          <p>It's important to note that we meticulously verify the licensing for every element and stock photo used, granting you the appropriate licenses as the end-user. We assume that materials provided by you are licensed and owned. However, if unlicensed materials are supplied to Printadors, we are not held liable for the rights of the final design.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtysix">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtysix" aria-expanded="false" aria-controls="collapseThirtysix">
                          What types of UI designs does Printadors specialize in?
                        </button>
                      </h2>
                      <div id="collapseThirtysix" class="accordion-collapse collapse" aria-labelledby="headingThirtysix"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>At Printadors, our expertise encompasses various UI design categories, including:</p>
                            <ul>
                              <li> • App Designs (clients are required to provide wireframes)</li>
                              <li> • Email Designs</li>
                              <li> • Landing Pages</li>
                              <li> • Website Design (clients are required to provide wireframes)</li>
                            </ul>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtyseven">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtyseven" aria-expanded="false" aria-controls="collapseThirtyseven">
                          Where does Printadors source stock photos, videos, animations, fonts, icons, and elements from?
                        </button>
                      </h2>
                      <div id="collapseThirtyseven" class="accordion-collapse collapse" aria-labelledby="headingThirtyseven"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>We meticulously search the internet for the finest fonts, photos, icons, videos, animations, and elements, leveraging numerous reputable free resources. </p>
                          <p>Regardless of the origin, we guarantee that each element comes with the appropriate license for your use as the end-user. If you intend to use your design for resale, kindly inform us, and we will ensure that your design only incorporates elements suitable for that purpose.

                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtyeight">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtyeight" aria-expanded="false" aria-controls="collapseThirtyeight">
                          Can Printadors generate print-ready designs?
                        </button>
                      </h2>
                      <div id="collapseThirtyeight" class="accordion-collapse collapse" aria-labelledby="headingThirtyeight"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Certainly Yes!
                          </p>
                          <p>
                            When submitting your print requests, please ensure to include the following details:
                          </p>
                           <ul>
                              <li> • Indicate whether you require the addition of crop/trim marks.</li>
                              <li> • Specify the preferred bleed size if you or your printer has a preference. If not, feel free to request the Printadors team to recommend and apply a bleed based on the design dimensions.</li>
                              <li>• Upon receiving your files, it's crucial to double-check that all the requirements outlined in your brief and your printer's specifications have been met before proceeding with the printing process.</li>
                              <li>• We strongly advise conducting a test print to ensure that all design elements, including components like QR codes, are presented with the clarity necessary for their intended use.</li>
                              <li>• If you or your printer identify any necessary changes to enhance the print output, please inform us promptly, and we'll expedite those edits to meet your requirements.</li>
                            </ul>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingThirtynine">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapseThirtynine" aria-expanded="false" aria-controls="collapseThirtynine">
                          What is the pricing structure for the service?
                        </button>
                      </h2>
                      <div id="collapseThirtynine" class="accordion-collapse collapse" aria-labelledby="headingThirtynine"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Our pay-as-you-go pricing model allows you the flexibility to pay only for the services you use. There are no fixed monthly fees or subscription commitments. Simply engage with our services as needed, and you will be billed accordingly.</p>
                          <p>$582 USD per month or $6402 USD per Year Subscriptions. There are no set-up fees, no minimum terms, no cancellation penalties, and absolutely no contracts.

                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourty">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourty" aria-expanded="false" aria-controls="collapsefourty">
                          What should I do if I have an urgent request?
                        </button>
                      </h2>
                      <div id="collapsefourty" class="accordion-collapse collapse" aria-labelledby="headingfourty"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>For urgent requests, you can expedite the process by checking the "Rush Order" box. Please note that this service incurs an additional cost. This option ensures prioritized attention to your request, delivering results within an accelerated timeframe. Your urgent needs will be promptly addressed, but do keep in mind the associated extra cost for this expedited service.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourtytwo">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourtytwo" aria-expanded="false" aria-controls="collapsefourtytwo">
                          Is there a limit to the number of requests I can submit simultaneously?
                        </button>
                      </h2>
                      <div id="collapsefourtytwo" class="accordion-collapse collapse" aria-labelledby="headingfourtytwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Feel free to submit an unlimited number of requests. Our dedicated Design Manager will review them to ensure we have all the necessary details and then assign them to your design team. By default, requests are completed in the order of submission. However, if you need to alter the order, prioritize specific tasks, or make changes, simply edit the order or inform our Design Manager. We understand that priorities and deadlines can shift, and we are here to be as flexible as possible to assist you in meeting your goals.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourtyfour">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourtyfour" aria-expanded="false" aria-controls="collapsefourtyfour">
                          Who is responsible for working on my requests?
                        </button>
                      </h2>
                      <div id="collapsefourtyfour" class="accordion-collapse collapse" aria-labelledby="headingfourtyfour"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Your dedicated design team, consisting of Design Manager and specialized designers, takes care of it! The Design Manager evaluates your needs and assigns the request to the most suitable designer. Once a request is completed, we proceed to address your next one.</p>
                          <p>We handle your requests in pairs, following a first-requested, first-fulfilled approach. This ensures that you receive what you need swiftly. Should the priority of your requests change after submission, inform your Design Manager. They can pause ongoing requests and prioritize tasks that have become more time-sensitive.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourtyfive">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourtyfive" aria-expanded="false" aria-controls="collapsefourtyfive">
                          What specific details should be included in my design request?
                        </button>
                      </h2>
                      <div id="collapsefourtyfive" class="accordion-collapse collapse" aria-labelledby="headingfourtyfive"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>For optimal results, consistently provide the following details: size, orientation, format (print, digital, or video), preferred colors, inspiration designs, and text copy. In the case of video requests, also include your preferred style of background music. Being as descriptive as possible reduces the need for multiple revisions and ensures that we can best meet your expectations.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourtysix">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourtysix" aria-expanded="false" aria-controls="collapsefourtysix">
                          Can I submit requests for multiple brands?
                        </button>
                      </h2>
                      <div id="collapsefourtysix" class="accordion-collapse collapse" aria-labelledby="headingfourtysix"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>There is no limit; feel free to request as many designs as you require. We are here to assist you with an unlimited number of designs to meet your needs.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourtyseven">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourtyseven" aria-expanded="false" aria-controls="collapsefourtyseven">
                          What is the process for requesting and implementing revisions?
                        </button>
                      </h2>
                      <div id="collapsefourtyseven" class="accordion-collapse collapse" aria-labelledby="headingfourtyseven"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>From the initial draft to the final product, your dedicated design team will manage your design along with any necessary revisions. Simply communicate the details of the revisions by adding notes to your order in Printadors application, and they will ensure your requirements are met.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourtyeight">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourtyeight" aria-expanded="false" aria-controls="collapsefourtyeight">
                          Is there a maximum duration for Printadors Video designs?
                        </button>
                      </h2>
                      <div id="collapsefourtyeight" class="accordion-collapse collapse" aria-labelledby="headingfourtyeight"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>For subscriptions, outputs for all video categories, excluding Audiograms and Video Editing, are restricted to a maximum duration of 120 seconds.</p>
                          <p>Audiogram outputs can extend up to 1 hour; however, it's important to provide the SRT file.</p>
                          <p>In the case of Video Editing, outputs are limited to 15 minutes in length. Additionally, source files for Video Editing can be up to 30 minutes per file, allowing you to combine multiple files as needed.
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfourtynine">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefourtynine" aria-expanded="false" aria-controls="collapsefourtynine">
                          When making Printadors Video requests, What all needs to be included?
                        </button>
                      </h2>
                      <div id="collapsefourtynine" class="accordion-collapse collapse" aria-labelledby="headingfourtynine"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>When submitting a Printadors Video request, please ensure to provide the following details:
                          </p>
                          <ul>
                              <li> •  Describe the type of video you're seeking and its intended placement (e.g., Facebook ad).</li>
                              <li> •  Attach any brand assets to be incorporated into the video, such as logos, images, or elements. Provide guidelines on their usage if applicable.</li>
                              <li>•  Submit video files for editing or enhancement in MOV or MP4 format, ensuring the total file size does not exceed 5GB.</li>
                              <li>•  For audiograms, include the SRT file.</li>
                              <li>• If stock images or footage are required, specify any preferences you may have.</li>
                              <li>• Indicate the dimensions of the video.</li>
                              <li>• Include text copy, covering elements like headlines, calls-to-action, and contact information.</li>
                              <li>• Share your color preferences. </li>
                              <li>• Describe your industry and target audience.</li>
                              <li>• Provide references to designs or styles you find appealing.</li>
                              <li>• Specify your preferred style of background music. </li>
                          </ul>
                          <p>
                            By including these comprehensive details, you enable us to tailor the video to your specific needs and preferences effectively.
                          </p>

                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfifty">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefifty" aria-expanded="false" aria-controls="collapsefifty">
                          What is not included in Printadors videos?
                        </button>
                      </h2>
                      <div id="collapsefifty" class="accordion-collapse collapse" aria-labelledby="headingfifty"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>While we have the capability to handle a diverse array of design types, the following designs and/or services are not included in our offerings:
                          </p>
                          <ul>
                            <li> • Ad Development </li>
                            <li> • Advanced Animations </li>
                            <li> • Copywriting </li>
                            <li> • Graphic Design</li>
                            <li> • Marketing Strategy </li>
                            <li> • Video Shoots</li>
                            <li> • Storyboarding</li>
                            <li> • Transcribing Videos</li>
                            <li> • Whiteboard Videos</li>
                          </ul>
                          <p>Please note that these specific design types and services are not covered under our current scope of offerings.</p>
                        </div>
                      </div>
                    </div>
                     <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfiftyone">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefiftyone" aria-expanded="false" aria-controls="collapsefiftyone">
                          How long does printadors videos would be?
                        </button>
                      </h2>
                      <div id="collapsefiftyone" class="accordion-collapse collapse" aria-labelledby="headingfiftyone"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>Your Printadors Video requests can have varying durations depending on the category:
                          </p>
                          <p>•  For all categories except Audiograms and Video Editing, the maximum duration is 120 seconds.</p>
                          <p>•  Audiogram outputs can extend up to 1 hour, with the client required to provide the SRT file.</p>
                          <p>•  Video Editing outputs are limited to 15 minutes in length, and source files for Video Editing can be up to 30 minutes long per file, allowing for the combination of multiple files.</p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfiftythree">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefiftythree" aria-expanded="false" aria-controls="collapsefiftythree">
                          What types of videos can I request in Printadors?
                        </button>
                      </h2>
                      <div id="collapsefiftythree" class="accordion-collapse collapse" aria-labelledby="headingfiftythree"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                           <p>Under a video, you have the flexibility to request the following:
                          </p>
                          <ul>
                            <li> • Animated Static Designs </li>
                            <li> • Animated Typography </li>
                            <li> • Animated Video Ads </li>
                            <li> • Audiograms</li>
                            <li> • Cinemagraphs </li>
                            <li> • Demo Videos</li>
                            <li> • Digital Display Loops</li>
                            <li> • FAQ Videos</li>
                            <li> • GIFs</li>
                            <li> • Logo Animations</li>
                            <li> • Social Media Videos</li>
                            <li> • Template Customization</li>
                            <li> • Testimonial Videos</li>
                            <li> • Text Overlays</li>
                            <li> • UI/UX Animations</li>
                            <li> • Video Editing</li>

                          </ul>
                          <p>Feel free to explore and request any of these video-related services as part of your subscription.</p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfiftytwo">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefiftytwo" aria-expanded="false" aria-controls="collapsefiftytwo">
                          How can I control notification settings?
                        </button>
                      </h2>
                      <div id="collapsefiftytwo" class="accordion-collapse collapse" aria-labelledby="headingfiftytwo"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>No, we don’t have an option control notifications
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfiftyfour">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefiftyfour" aria-expanded="false" aria-controls="collapsefiftyfour">
                          If you've identified a bug in Printadors, how can you report it?
                        </button>
                      </h2>
                      <div id="collapsefiftyfour" class="accordion-collapse collapse" aria-labelledby="headingfiftyfour"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>As we consistently introduce new features and updates to Printadors, there might be occasions where these changes affect the functionality of existing features.
                          </p>
                          <p>If you observe any discrepancies or issues with the platform, kindly utilize the "Report a Bug" feature found in the footer of the Printadors application. Our team will promptly investigate and work towards a resolution. To report a bug, click on the "Report a Bug" button, where you can provide relevant details in the comment field and attach a screenshot or share a screen recording using the record button. Your feedback is valuable in ensuring a smooth user experience.</p>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfiftyfive">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefiftyfive" aria-expanded="false" aria-controls="collapsefiftyfive">
                          In Design request Description, what all should be included?
                        </button>
                      </h2>
                      <div id="collapsefiftyfive" class="accordion-collapse collapse" aria-labelledby="headingfiftyfive"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>A thorough and detailed design request description greatly aids us in aligning with your vision. Here are some pointers on what to include:
                          </p>
                          <ul>
                            <li>• Design Type: Clearly state the type of design you are seeking.</li>
                            <li>• Style and Look: Specify any particular style or desired look and feel for the design.</li>
                            <li>• Design Goal: Outline the purpose or goal of the design.</li>
                            <li>• Emphasis Points: Highlight specific elements that should be emphasized in the design.</li>
                          </ul>
                        </div>
                      </div>
                    </div> -->

                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfiftyfive">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefiftyfive" aria-expanded="false" aria-controls="collapsefiftyfive">
                          Client Responsibilities and Rights Regarding Provided Files
                        </button>
                      </h2>
                      <div id="collapsefiftyfive" class="accordion-collapse collapse" aria-labelledby="headingfiftyfive"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p>By submitting any files, images, or collateral to Printadors for use in our services, you affirm that you have the necessary rights, permissions, and licenses for their use. Printadors assumes no responsibility for any copyright infringement or misuse of materials provided by clients.
                          </p>
                          <p><b>Terms of Service Agreement</b></p>
                          <p>
                          Using Printadors' services implies your acceptance of our terms and conditions. Please review these carefully before proceeding with any orders or submissions.
                        </p>
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingfiftysix">
                        <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#collapsefiftysix" aria-expanded="false" aria-controls="collapsefiftysix">
                          What are your working days?
                        </button>
                      </h2>
                      <div id="collapsefiftysix" class="accordion-collapse collapse" aria-labelledby="headingfiftysix"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <p><b>Our Commitment to Family and Balance</b></p>
                          <p>At Printadors, we deeply value the families of our employees, just like yours. We believe that time spent with loved ones is precious and essential for a fulfilling life. That's why we proudly close our doors on Saturdays, Sundays, and all federal holidays, ensuring our team can cherish these moments.
                          </p>
                          <p>Thank you for understanding and supporting our commitment to family and balance. We look forward to serving you during our regular business hours!</p>
                          <p>Business hours: 7:00 AM to 5:00 PM Central Time Monday through Friday.</p>
                        </div>
                      </div>
                    </div>

                   
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- Blog detail end -->

        <div class="cta__area-4">
          <div class="container g-0 pb-110">
            <!-- <div class="line-col-4">
              <div></div>
              <div></div>
              <div></div>
              <div></div>
            </div> -->

            <div class="cta__inner-4">
              <div class="row">
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="cta__content-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/4/bottomtop.png" alt="Cta Image">
                  </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="cta__content-4">
                    <h2 class="cta__title-4 title-anim">Let’s make something great together</h2>
                  </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="cta__content-4 text-anim">
                    <p>Unlock Unlimited Design Possibilities with Printadors. Join Us Today and Bring Your Vision to Life!</p>
                    <a class="btn-started" href="<?php echo base_url(); ?>register">Sign Up <span><i
                          class="fa-solid fa-arrow-right"></i></span></a>
                  </div>
                </div>
              </div>

              <img src="<?php echo base_url(); ?>assets/frontend/imgs/shape/21.png" alt="shape Image" class="cta-shape">
              <img src="<?php echo base_url(); ?>assets/frontend/imgs/shape/22.png" alt="shape Image" class="cta-shape-2">
            </div>
          </div>
        </div>
         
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


</body>


</html>