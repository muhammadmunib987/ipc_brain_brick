@extends('app')
@section('content')



      <main>
         <!-- banner area start  -->
         <section class="banner-area banner-area1 pos-rel">
            <div class="swiper-container slider__active">
               <div class="swiper-wrapper">
                  <div class="swiper-slide">
                        <div class="single-banner banner-overlay single-banner-1 banner-830">
                           <div class="banner-bg banner-bg1 banner-bg1-1" data-background="assets/img/slider/slider.png">
                           </div>
                           <div class="container pos-rel">
                              <div class="row align-items-center">
                                    <div class="col-lg-8">
                                       <div class="banner-content banner-content1 banner-content1-1">
                                          <div class="banner-meta-text" data-animation="fadeInUp" data-delay=".3s">
                                                <span>welcome to our cargo agency</span>
                                          </div>
                                          <h1 class="banner-title" data-animation="fadeInUp" data-delay=".5s">
                                                Transport Anything <br> From Anywhere.
                                          </h1>
                                          <div class="banner-btn" data-animation="fadeInUp" data-delay=".7s">
                                                <a href="contact.html" class="fill-btn clip-btn">get estimation</a>
                                                <a class="skew-btn" href="services.html">our services</a>
                                          </div>
                                       </div>
                                    </div>
                              </div>
                           </div>
                        </div>
                  </div>
                  <div class="swiper-slide">
                        <div class="single-banner banner-overlay single-banner-1 banner-830">
                           <div class="banner-bg banner-bg1 banner-bg1-1" data-background="assets/img/slider/slider-3.png">
                           </div>
                           <div class="container pos-rel">
                              <div class="row align-items-center">
                                    <div class="col-lg-8">
                                       <div class="banner-content banner-content1 banner-content1-1">
                                          <div class="banner-meta-text" data-animation="fadeInUp" data-delay=".3s">
                                                <span>welcome to our cargo agency</span>
                                          </div>
                                          <h1 class="banner-title" data-animation="fadeInUp" data-delay=".5s">
                                                Transport Business <br> is Movement.
                                          </h1>
                                          <div class="banner-btn" data-animation="fadeInUp" data-delay=".7s">
                                                <a href="contact.html" class="fill-btn clip-btn">get estimation</a>
                                                <a class="skew-btn" href="services.html">our services</a>
                                          </div>
                                       </div>
                                    </div>
                              </div>
                           </div>
                        </div>
                  </div>                
                  <div class="swiper-slide">
                        <div class="single-banner banner-overlay single-banner-1 banner-830">
                           <div class="banner-bg banner-bg1 banner-bg1-1" data-background="assets/img/slider/slider-5.jpg">
                           </div>
                           <div class="container pos-rel">
                              <div class="row align-items-center">
                                    <div class="col-lg-8">
                                       <div class="banner-content banner-content1 banner-content1-1">
                                          <div class="banner-meta-text" data-animation="fadeInUp" data-delay=".3s">
                                                <span>welcome to our cargo agency</span>
                                          </div>
                                          <h1 class="banner-title" data-animation="fadeInUp" data-delay=".5s">
                                                Transport Business <br> is Movement.
                                          </h1>
                                          <div class="banner-btn" data-animation="fadeInUp" data-delay=".7s">
                                                <a href="contact.html" class="fill-btn clip-btn">get estimation</a>
                                                <a class="skew-btn" href="services.html">our services</a>
                                          </div>
                                       </div>
                                    </div>
                              </div>
                           </div>
                        </div>
                  </div>
               </div>
            </div>
            <!-- If we need navigation buttons -->
            <div class="slider-nav d-none d-md-block">
               <div class="dp-nav-btn slider-button-prev"><i class="far fa-angle-left"></i></div>
               <div class="dp-nav-btn slider-button-next"><i class="far fa-angle-right"></i></div>
            </div>
            <!-- If we need pagination -->
            <div class="slider-pagination slider1-pagination"></div>
         </section>
         <!-- banner area end  -->

         <!-- Services Area Start Here  -->
         <section class="services__area pb-60">
            <div class="container">
               <div class="services-one">
                  <div class="services__box services__box--space wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
                     <div class="row">
                        <div class="col-lg-3 col-xl-3 col-md-6">
                           <div class="services__item text-center">
                              <div class="services__item-icon">
                                 <i class="flaticon-boat"></i>
                              </div>
                              <div class="services__item-content">
                                 <h3><a href="services-details.html">ocean <br> transportation</a></h3>
                                 <p>The quality data, best network building
                                    uptime, fastest output
                                 </p>
                                 <div class="services__item-btn">
                                    <a href="services-details.html">service details</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-xl-3 col-md-6">
                           <div class="services__item text-center">
                              <div class="services__item-icon">
                                 <i class="flaticon-plane"></i>
                              </div>
                              <div class="services__item-content">
                                 <h3><a href="services-details.html">airways <br>transportation</a></h3>
                                 <p>The quality data, best network building
                                    uptime, fastest output
                                 </p>
                                 <div class="services__item-btn">
                                    <a href="services-details.html">service details</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-xl-3 col-md-6">
                           <div class="services__item text-center">
                              <div class="services__item-icon">
                                 <i class="flaticon-frontal-truck"></i>
                              </div>
                              <div class="services__item-content">
                                 <h3><a href="services-details.html">road <br> transportation</a></h3>
                                 <p>The quality data, best network building
                                    uptime, fastest output
                                 </p>
                                 <div class="services__item-btn">
                                    <a href="services-details.html">service details</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-xl-3 col-md-6">
                           <div class="services__item text-center">
                              <div class="services__item-icon">
                                 <i class="flaticon-train"></i>
                              </div>
                              <div class="services__item-content">
                                 <h3><a href="services-details.html">train <br> transportation</a></h3>
                                 <p>The quality data, best network building
                                    uptime, fastest output
                                 </p>
                                 <div class="services__item-btn">
                                    <a href="services-details.html">service details</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- Services Area End Here  -->

         <!-- About Us Area Start Here  -->
         <section class="about__area about__area-padding pt-60 pb-60 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
            <div class="container">
               <div class="row align-items-center">
                  <div class="col-lg-6 col-xl-5">
                     <div class="about__img mb-60 p-relative wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay=".3s">
                        <img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/about/about-img.png" alt="About">
                        <div class="about__time-img p-absolute w-img vert-move">
                           <img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/about/about-time.png" alt="About Time Images">
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-6 col-xl-7">
                     <div class="about__content mb-60 wow fadeInRight" data-wow-duration="1.5s" data-wow-delay=".5s">
                        <div class="section__title mb-35">
                           <span class="sub-title">about us</span>
                           <h2 class="title">A company involved in <br> servicing, maintenance.</h2>
                        </div>
                        <div class="about__content-inner mb-35">
                           <p class="mb-15">From finance, retail, and travel, to social media, cybersecurity, adtech,
                              and more, market leaders are leveraging web data to maintain their transt
                              advantage. Discover how it can work for you.
                           </p>
                           <p>With over 60 years of experience, we understand what a vital role we
                              play for our customers. We strive to work seamlessly with our customers
                              as if we were an in-house department. Transport offers a host of logistic
                              management services and supply chain solutions.
                           </p>
                        </div>
                        <div class="about__btn">
                           <a class="fill-btn clip-btn" href="about-us.html">learn more</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- About Us Area End Here  -->

         <!-- Services Cta Area Start Here  -->
         <section class="services__cta">
            <div class="container-fluid container-lg">
               <div class="services__cta-box p-relative services__cta-overlay"
                  data-background="assets/img/services/services-cta-bg.png">
                  <div class="services__cta-wrapper">
                     <div class="services__cta-item t-right mb-15">
                        <h3>New to cargo service?</h3>
                     </div>
                     <div class="services__cta-item text-center mb-15">
                        <i class="flaticon-telephone-call"></i>
                     </div>
                     <div class="services__cta-item mb-15">
                        <h3>call us on <a href="tel:89900099988">899 000 999 88</a></h3>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- Services Cta Area End Here  -->

         <!-- Work Precess Start Here  -->
         <section class="work grey-bg mt--60">
            <div class="container">
               <div class="work__wrapper p-relative wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
                  <div class="row align-items-center align-items-xxl-end">
                     <div class="col-xl-5 col-lg-5">
                        <div class="work__content">
                           <div class="section__title mb-45">
                              <span class="sub-title">process</span>
                              <h2 class="title">company’s working process for grow</h2>
                           </div>
                           <div class="work__content-list pr-60">
                              <div class="work__item">
                                 <div class="work__item-num">
                                    <h5>01</h5>
                                 </div>
                                 <div class="work__item-text">
                                    <h4>make online order</h4>
                                    <p>From finance, retail, and travel, to social media,
                                       cybersecurity, adtech, and more.
                                    </p>
                                 </div>
                              </div>
                              <div class="work__item">
                                 <div class="work__item-num">
                                    <h5>02</h5>
                                 </div>
                                 <div class="work__item-text">
                                    <h4>bring your product</h4>
                                    <p>From finance, retail, and travel, to social media,
                                       cybersecurity, adtech, and more.
                                    </p>
                                 </div>
                              </div>
                              <div class="work__item">
                                 <div class="work__item-num">
                                    <h5>03</h5>
                                 </div>
                                 <div class="work__item-text">
                                    <h4>get transportation</h4>
                                    <p>From finance, retail, and travel, to social media,
                                       cybersecurity, adtech, and more.
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-7 col-lg-7">
                        <div class="work__img white-bg p-relative ml-30">
                           <img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/work/work-img.png" alt="Work">
                           <div class="work__btn">
                              <a href="https://www.youtube.com/watch?v=5Gsam6jyRI0"
                                 class="popup-video play-btn play-btn-white"><i class="fas fa-play"></i></a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- Work Precess End Here  -->

         <!-- testimonial-area-start -->
         <section class="testimonial-area testimonial-space pb-100 pt-120 bg-css"
            data-background="assets/img/testimonial/testimonial-bg.png">
            <div class="container">
               <div class="row justify-content-center wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
                  <div class="col-xl-5">
                     <div class="section__title text-center mb-35">
                        <span class="sub-title">testimonials</span>
                        <h2 class="title">user feedbacks</h2>
                     </div>
                  </div>
               </div>
               <!-- Slider main container -->
               <div class="testimonial-box wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".5s">
                  <div class="swiper-container testimonial-active testimonial-one">
                     <!-- Additional required wrapper -->
                     <div class="swiper-wrapper">
                        <!-- Slides -->
                        <div class="swiper-slide">
                           <div class="testimonial-shadow">
                              <div class="testimonial-items">
                                 <div class="testimonial__icon rate">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                 </div>
                                 <div class="testimonial__text">
                                    <p>“ It is a long established fact that a reader will be distracted by the readable
                                       content of a page when.”
                                    </p>
                                 </div>
                                 <div class="testimonial__auth">
                                    <div class="testimonial__auth-img f-left mr-20">
                                       <img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/testimonial/auth-1.png" alt="Testimonial">
                                    </div>
                                    <div class="testimonial__auth-text fix">
                                       <h4>Oliver D. Dummer</h4>
                                       <span>General manager</span>
                                    </div>
                                 </div>
                                 <div class="testimonial__quote-icon quote">
                                    <i class="fas fa-quote-left"></i>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="swiper-slide">
                           <div class="testimonial-shadow">
                              <div class="testimonial-items">
                                 <div class="testimonial__icon rate">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                 </div>
                                 <div class="testimonial__text">
                                    <p>“ more recently with desktop publishing software like Aldus PageMaker including
                                       versions of.”
                                    </p>
                                 </div>
                                 <div class="testimonial__auth">
                                    <div class="testimonial__auth-img f-left mr-20">
                                       <img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/testimonial/auth-2.png" alt="Testimonial">
                                    </div>
                                    <div class="testimonial__auth-text fix">
                                       <h4>Miranda Helson</h4>
                                       <span>Head Of Idea</span>
                                    </div>
                                 </div>
                                 <div class="testimonial__quote-icon quote">
                                    <i class="fas fa-quote-left"></i>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="swiper-slide">
                           <div class="testimonial-shadow">
                              <div class="testimonial-items">
                                 <div class="testimonial__icon rate">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                 </div>
                                 <div class="testimonial__text">
                                    <p>“Those who do not know how to pursu pleasure snall encounter consequence that are
                                       extre.”
                                    </p>
                                 </div>
                                 <div class="testimonial__auth">
                                    <div class="testimonial__auth-img f-left mr-20">
                                       <img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/testimonial/auth-3.png" alt="Testimonial">
                                    </div>
                                    <div class="testimonial__auth-text fix">
                                       <h4>Dewey M. Lewis</h4>
                                       <span>ceo</span>
                                    </div>
                                 </div>
                                 <div class="testimonial__quote-icon quote">
                                    <i class="fas fa-quote-left"></i>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- Testimonial Area End Here -->

         <!-- Brand Area Start Here  -->
         <div class="brand green-bg pt-35 pb-35">
            <div class="container">
               <div class="swiper-container brand-padd brand-active">
                  <!-- Additional required wrapper -->
                  <div class="swiper-wrapper wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
                        <!-- Slides -->
                        <div class="swiper-slide">
                           <div class="brand-items">
                              <a href="#"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/brand/db1.png" alt="Brand"></a>
                           </div>
                        </div>
                        <div class="swiper-slide">
                           <div class="brand-items">
                              <a href="#"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/brand/db2.png" alt="Brand"></a>
                           </div>
                        </div>
                        <div class="swiper-slide">
                           <div class="brand-items">
                              <a href="#"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/brand/db3.png" alt="Brand"></a>
                           </div>
                        </div>
                        <div class="swiper-slide">
                           <div class="brand-items">
                              <a href="#"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/brand/db4.png" alt="Brand"></a>
                           </div>
                        </div>
                        <div class="swiper-slide">
                           <div class="brand-items">
                              <a href="#"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/brand/db5.png" alt="Brand"></a>
                           </div>
                        </div>
                  </div>
               </div>
            </div>
         </div>
          <!-- Brand Area End Here  -->

         <!-- Price CTA Area Start Here  -->
         <section class="price__cta pt-120 bg-css"
            data-background="assets/img/price-cta/price-cta-bg.png">
            <div class="container">
               <div class="row justify-content-end">
                  <div class="col-xxl-7 col-xl-8">
                     <div class="price__cta-content-shadow">
                        <div class="price__cta-content">
                           <div class="section__title mb-55 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
                              <span class="sub-title">call to action</span>
                              <h2 class="title">price calculation</h2>
                           </div>
                           <div class="price__cta-form wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".5s">
                              <form>
                                 <div class="row">
                                    <div class="col-xl-6 col-lg-6">
                                       <div class="single-input-field">
                                          <input type="text" placeholder="Your Name">
                                          <i class="fas fa-user"></i>
                                       </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                       <div class="single-input-field">
                                          <input type="email" placeholder="Email address">
                                          <i class="fas fa-envelope"></i>
                                       </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                       <div class="single-input-field z-index-3">
                                          <select>
                                             <option selected>Freight Type</option>
                                             <option>Ocean Freight</option>
                                             <option>Air Freight</option>
                                             <option>Land Freight</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                       <div class="single-input-field z-index-3">
                                          <select>
                                             <option selected>Incoterms</option>
                                             <option>EXW</option>
                                             <option>FCA</option>
                                             <option>CPT</option>
                                             <option>CIP</option>
                                             <option>DAT</option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                       <div class="single-input-field">
                                          <input type="text" placeholder="Total weight">
                                          <i class="fad fa-weight"></i>
                                       </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                       <div class="single-input-field">
                                          <input type="text" placeholder="Dimension">
                                          <i class="fas fa-cube"></i>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lx-12">
                                    <div class="price__cta-btn">
                                       <a href="#" class="fill-btn clip-sm-btn d-block">Submit Now</a>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- Price CTA Area End Here  -->

         <!-- Gallery Section Start  -->
         <section class="dp-gallery-area-03 pt-120 pb-120 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
            <div class="container">
               <div class="row justify-content-center">
                  <div class="col-xl-7 col-lg-8 col-12">
                        <div class="section__title gallery-section-title mb-55 text-center">
                           <span class="sub-title">explore recent works</span>
                           <h2 class="title">Managing Logistics For World’s Best Companies.</h2>
                        </div>
                  </div>
               </div>
            </div>
            <div class="dp-gallery-slider-03 p-relative">
               <div class="dp-gallery-active-03 swiper-container">
                  <div class="swiper-wrapper">
                        <div class="dp-single-gallery-03 swiper-slide">
                           <div class="dp-single-gallery-thumb-03" data-background="assets/img/gallery/gallery-01.jpg"></div>
                           <div class="dp-gallery-content-03">
                              <h3 class="dp-gallery-title-03">
                                 <a href="portfolio-details.html">Rising Online Grocery Sales</a>
                              </h3>
                              <div class="dp-gallery-tag-03">
                                 <span>logistics</span>
                              </div>
                           </div>
                           <div class="dp-gallery-view-03">
                              <a href="assets/img/gallery/gallery-01.jpg" class="dp-gallery-plus-btn popup-image">
                                 <i class="fal fa-plus"></i>
                              </a>
                           </div>
                        </div>
                        <div class="dp-single-gallery-03 swiper-slide">
                           <div class="dp-single-gallery-thumb-03" data-background="assets/img/gallery/gallery-04.jpg"></div>
                           <div class="dp-gallery-content-03">
                              <h3 class="dp-gallery-title-03">
                                 <a href="portfolio-details.html">Manufacturing Cost Minimize</a>
                              </h3>
                              <div class="dp-gallery-tag-03">
                                 <span>logistics</span>
                              </div>
                           </div>
                           <div class="dp-gallery-view-03">
                              <a href="assets/img/gallery/gallery-04.jpg" class="dp-gallery-plus-btn popup-image">
                                 <i class="fal fa-plus"></i>
                              </a>
                           </div>
                        </div>
                        <div class="dp-single-gallery-03 swiper-slide">
                           <div class="dp-single-gallery-thumb-03" data-background="assets/img/gallery/gallery-05.jpg"></div>
                           <div class="dp-gallery-content-03">
                              <h3 class="dp-gallery-title-03">
                                 <a href="portfolio-details.html">Chemicals Documents</a>
                              </h3>
                              <div class="dp-gallery-tag-03">
                                 <span>logistics</span>
                              </div>
                           </div>
                           <div class="dp-gallery-view-03">
                              <a href="assets/img/gallery/gallery-05.jpg" class="dp-gallery-plus-btn popup-image">
                                 <i class="fal fa-plus"></i>
                              </a>
                           </div>
                        </div>                
                        <div class="dp-single-gallery-03 swiper-slide">
                           <div class="dp-single-gallery-thumb-03" data-background="assets/img/gallery/gallery-02.html"></div>
                           <div class="dp-gallery-content-03">
                              <h3 class="dp-gallery-title-03">
                                 <a href="portfolio-details.html">Lockdown Business Swell</a>
                              </h3>
                              <div class="dp-gallery-tag-03">
                                 <span>logistics</span>
                              </div>
                           </div>
                           <div class="dp-gallery-view-03">
                              <a href="assets/img/gallery/gallery-02.html" class="dp-gallery-plus-btn popup-image">
                                 <i class="fal fa-plus"></i>
                              </a>
                           </div>
                        </div>
                        <div class="dp-single-gallery-03 swiper-slide">
                           <div class="dp-single-gallery-thumb-03" data-background="assets/img/gallery/gallery-03.html"></div>
                           <div class="dp-gallery-content-03">
                              <h3 class="dp-gallery-title-03">
                                 <a href="portfolio-details.html">Warehouse Inventory</a>
                              </h3>
                              <div class="dp-gallery-tag-03">
                                 <span>logistics</span>
                              </div>
                           </div>
                           <div class="dp-gallery-view-03">
                              <a href="assets/img/gallery/gallery-03.html" class="dp-gallery-plus-btn popup-image">
                                 <i class="fal fa-plus"></i>
                              </a>
                           </div>
                        </div>
                        <div class="dp-single-gallery-03 swiper-slide">
                           <div class="dp-single-gallery-thumb-03" data-background="assets/img/gallery/gallery-02.html"></div>
                           <div class="dp-gallery-content-03">
                              <h3 class="dp-gallery-title-03">
                                 <a href="portfolio-details.html">Warehouse Inventory</a>
                              </h3>
                              <div class="dp-gallery-tag-03">
                                 <span>logistics</span>
                              </div>
                           </div>
                           <div class="dp-gallery-view-03">
                              <a href="assets/img/gallery/gallery-02.html" class="dp-gallery-plus-btn popup-image">
                                 <i class="fal fa-plus"></i>
                              </a>
                           </div>
                        </div>
                  </div>
               </div>
               <div class="dp-gallery-nav-03 d-none d-md-block">
                  <button type="button" class="dp-gallery-button-prev-03"><i class="far fa-arrow-left"></i></button>
                  <button type="button" class="dp-gallery-button-next-03"><i class="far fa-arrow-right"></i></button>
               </div>
            </div>
         </section>
         <!-- Gallery Section End  -->

         <!-- Funfact area start  -->
         <section class="dp-funfact-area dp-funfact-area-03 grey-bg p-relative pt-120 pb-90" data-background="assets/img/funfact/fact-bg-02-1.html">
            <div class="container wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
               <div class="row">
                  <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                     <div class="dp-funfact-wrapper dp-funfact-wrapper-03 mb-30">
                     <div class="dp-funfact-icon">
                           <i class="fal fa-globe"></i>
                     </div>
                     <div class="dp-funfact-content">
                           <h3 class="counter">19300</h3>
                           <p>Worldwide Clients</p>
                     </div>
                     </div>  
                  </div>
                  <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                     <div class="dp-funfact-wrapper dp-funfact-wrapper-03 mb-30">
                     <div class="dp-funfact-icon">
                           <i class="fal fa-users"></i>
                     </div>
                     <div class="dp-funfact-content">
                           <h3 class="counter">17083</h3>
                           <p>Company Staffs</p>
                     </div>
                     </div> 
                  </div>
                  <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                     <div class="dp-funfact-wrapper dp-funfact-wrapper-03 mb-30">
                     <div class="dp-funfact-icon">
                           <i class="fal fa-smile"></i>
                     </div>
                     <div class="dp-funfact-content">
                           <h3 class="counter">17227</h3>
                           <p>Satisfied Clients</p>
                     </div>
                     </div>
                  </div>
                  <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                     <div class="dp-funfact-wrapper dp-funfact-wrapper-03 mb-30">
                     <div class="dp-funfact-icon">
                           <i class="fal fa-truck"></i>
                     </div>
                     <div class="dp-funfact-content">
                           <h3 class="counter">18907</h3>
                           <p>Successful Delivery</p>
                     </div>
                     </div> 
                  </div>
               </div>
            </div>
         </section>
         <!-- Funfact area end  -->

         <!-- Blog Area Start Here  -->
         <section class="blog pt-120 blog__padding1 pb-55 white-bg">
            <div class="container">
               <div class="blog-section-title mb-55 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".3s">
                  <div class="d-flex align-items-center justify-content-between">
                        <div class="section__title">
                           <span class="sub-title">blog</span>
                           <h2 class="title">news & insights</h2>
                        </div>
                        <div class="blog__more-btn d-none d-sm-block t-right">
                           <a href="blog.html">more news <i class="fas fa-long-arrow-right"></i></a>
                        </div>
                  </div>
               </div>
               <div class="blog__box">
                  <div class="row">
                     <div class="col-xl-4 col-lg-4 col-md-6">
                        <article>
                           <div class="blog__item mb-60 w-img wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".6s">
                              <div class="blog__item-img mb-35">
                                 <a href="blog-details.html"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/blog/blog-page-img-1.html" alt="Blog"></a>
                              </div>
                              <div class="blog__item-date">
                                 <span><b>20 </b>JUN</span>
                              </div>
                              <div class="blog__item-content">
                                 <h2><a href="blog-details.html">Transportation is The Real Time Business </a></h2>
                                 <div class="blog__meta">
                                    <span><a href="blog-details.html"><i class="far fa-comment-alt"></i>5 comments</a></span>
                                    <span> <a href="#"><i class="fas fa-user"></i> Hunhu La.</a></span>
                                 </div>
                                 <div class="blog__item-text">
                                    <p>From finance, retail, and travel, to social media, cyber
                                       security, adtech, and more, market leaders are leverag
                                       ing web data to maintain their transt
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </article>
                     </div>
                     <div class="col-xl-4 col-lg-4 col-md-6">
                        <article>
                           <div class="blog__item mb-60 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay=".9s">
                              <div class="blog__item-img mb-35 w-img">
                                 <a href="blog-details.html"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/blog/blog-page-img-3.html" alt="Blog"></a>
                              </div>
                              <div class="blog__item-date">
                                 <span><b>15 </b>JUN</span>
                              </div>
                              <div class="blog__item-content">
                                 <h2><a href="blog-details.html">This schematic approach was later adopted</a></h2>
                                 <div class="blog__meta">
                                    <span><a href="blog-details.html"><i class="far fa-comment-alt"></i>5 comments</a></span>
                                    <span> <a href="#"><i class="fas fa-user"></i> Hunhu La.</a></span>
                                 </div>
                                 <div class="blog__item-text">
                                    <p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a
                                       piece of classical Latin literature from 45 BC, making it over
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </article>
                     </div>
                     <div class="col-xl-4 col-lg-4 col-md-6">
                        <article>
                           <div class="blog__item mb-60 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="1.12s">
                              <div class="blog__item-img mb-35 w-img">
                                 <a href="blog-details.html"><img src="https://codeskdhaka.com/html/delport-prv/delport/assets/img/blog/blog-page-img-2.html" alt="Blog"></a>
                              </div>
                              <div class="blog__item-date">
                                 <span><b>10 </b>JUN</span>
                              </div>
                              <div class="blog__item-content">
                                 <h2><a href="blog-details.html">Improving Your Team Members Communication In </a></h2>
                                 <div class="blog__meta">
                                    <span><a href="blog-details.html"><i class="far fa-comment-alt"></i>5 comments</a></span>
                                    <span> <a href="#"><i class="fas fa-user"></i> Hunhu La.</a></span>
                                 </div>
                                 <div class="blog__item-text">
                                    <p>There are many variations of passages of Lorem Ipsum available, but the majority
                                       have suffered alteration in some form, by. 
                                    </p>
                                 </div>
                              </div>
                           </div>
                        </article>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- Blog Area End Here  -->
      </main>
   

@endsection