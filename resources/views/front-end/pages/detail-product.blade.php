@extends('front-end.layouts.main')

@section('content')
    <!-- Page Title -->
    <section class="page-title">
        <div class="auto-container">
            <h2>Shop Detail</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="/homepage">Home</a></li>
                <li>Pages</li>
                <li>Shop Details</li>
            </ul>
        </div>
    </section>
    <!-- End Page Title -->

    <!-- Shop Detail Section -->
    <section class="shop-detail-section">
        <div class="auto-container">
            <!-- Upper Box -->
            <div class="upper-box">
                <div class="row clearfix">
                    <!-- Gallery Column -->
                    <div class="gallery-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <div class="carousel-outer">
                                <!-- Swiper -->
                                <div class="swiper-container content-carousel">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <figure class="image"><a href="images/resource/products/35.png"
                                                    class="lightbox-image"><img src="images/resource/products/35.png"
                                                        alt=""></a></figure>
                                        </div>
                                        <div class="swiper-slide">
                                            <figure class="image"><a href="images/resource/products/35.png"
                                                    class="lightbox-image"><img src="images/resource/products/35.png"
                                                        alt=""></a></figure>
                                        </div>
                                        <div class="swiper-slide">
                                            <figure class="image"><a href="images/resource/products/35.png"
                                                    class="lightbox-image"><img src="images/resource/products/35.png"
                                                        alt=""></a></figure>
                                        </div>
                                        <div class="swiper-slide">
                                            <figure class="image"><a href="images/resource/products/35.png"
                                                    class="lightbox-image"><img src="images/resource/products/35.png"
                                                        alt=""></a></figure>
                                        </div>
                                        <div class="swiper-slide">
                                            <figure class="image"><a href="images/resource/products/35.png"
                                                    class="lightbox-image"><img src="images/resource/products/35.png"
                                                        alt=""></a></figure>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-container thumbs-carousel">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <figure class="thumb"><img src="images/resource/products/36.png"
                                                    alt=""></figure>
                                        </div>
                                        <div class="swiper-slide">
                                            <figure class="thumb"><img src="images/resource/products/37.png"
                                                    alt=""></figure>
                                        </div>
                                        <div class="swiper-slide">
                                            <figure class="thumb"><img src="images/resource/products/38.png"
                                                    alt=""></figure>
                                        </div>
                                        <div class="swiper-slide">
                                            <figure class="thumb"><img src="images/resource/products/39.png"
                                                    alt=""></figure>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Content Column -->
                    <div class="content-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <h3>Elegance Meets Comfort</h3>
                            <!-- Rating -->
                            <div class="rating">
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="fa fa-star"></span>
                                <span class="light fa fa-star"></span>
                                <i>(4 customer review)</i>
                            </div>
                            <!-- Price -->
                            <div class="price">$16.00 <span>$32.00</span> <i>-34%</i></div>
                            <div class="text">Nikmati kenyamanan maksimal dengan kursi santai berdesain klasik ini. Dibalut dengan kain berkualitas tinggi dan kaki kayu kokoh, kursi ini memberikan sentuhan elegan untuk ruang tamu atau kantor Anda.</div>
                            <div class="d-flex flex-wrap">
                                <!-- Model -->
                                <div class="model">
                                    <span class="model-title">Model :</span>
                                </div>
                                <!-- Select Size -->
                                <div class="select-size-box clearfix">
                                    <div class="select-box"><input type="radio" name="payment-group" id="radio-one"
                                            checked><label for="radio-one">Classic</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group" id="radio-two"><label
                                            for="radio-two">ffd2</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-three"><label for="radio-three">Modern</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-four"><label for="radio-four">Luxury</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-five"><label for="radio-five">Minimalist</label></div>
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="categories"><span>Categories :</span> All, Furnitured, Home Decor, Living Room</div>

                            <!-- Tags -->
                            <div class="categories"><span>Tags :</span> Chair, Elegant, Comfortable, Stylish, £0.00 - £150.00</div>

                            <!-- Social Box -->
                            <ul class="social-box">
                                <li class="share">Share:</li>
                                <li><a href="https://www.facebook.com/" class="fa fa-facebook-f"></a></li>
                                <li><a href="https://www.twitter.com/" class="fa fa-twitter"></a></li>
                                <li><a href="https://dribbble.com/" class="fa fa-dribbble"></a></li>
                                <li><a href="https://www.linkedin.com/" class="fa fa-linkedin"></a></li>
                            </ul>

                            <div class="d-flex align-items-center flex-wrap">

                                <!-- Button Box -->
                                <div class="button-box">
                                    <a href="shop.html" class="theme-btn btn-style-one">
                                        Add to cart
                                    </a>
                                </div>

                                <!-- Quantity Box -->
                                <div class="quantity-box">
                                    <div class="item-quantity">
                                        <input class="qty-spinner" type="text" value="1" name="quantity">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Upper Box -->

            <!-- Lower Box -->
            <div class="lower-box">

                <!-- Product Info Tabs -->
                <div class="product-info-tabs">
                    <!-- Product Tabs -->
                    <div class="prod-tabs tabs-box">

                        <!-- Tab Btns -->
                        <ul class="tab-btns tab-buttons clearfix">
                            <li data-tab="#prod-details" class="tab-btn active-btn">Product Details</li>
                            <li data-tab="#prod-info" class="tab-btn">additional information</li>
                            <li data-tab="#prod-review" class="tab-btn">Review (02)</li>
                            <li data-tab="#prod-faq" class="tab-btn">Faq</li>
                        </ul>

                        <!-- Tabs Container -->
                        <div class="tabs-content">

                            <!-- Tab / Active Tab -->
                            <div class="tab active-tab" id="prod-details">
                                <div class="content">
                                    <h3>Kenyamanan dan Elegansi dalam Satu Kursi</h3>
                                    <p>Nikmati kenyamanan maksimal dengan kursi berdesain klasik yang menggabungkan gaya dan fungsi. Sandaran tinggi yang ergonomis memberikan dukungan optimal untuk punggung, sementara bantalan empuk memastikan relaksasi sempurna. Dengan rangka kayu kokoh dan finishing elegan, kursi ini menjadi pilihan ideal untuk ruang tamu, ruang baca, atau sudut bersantai favorit Anda.</p>
                                    <h5>More Details</h5>
                                    <div class="row clearfix">
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <ul class="list-one">
                                                <li>Desain klasik dengan sandaran sayap yang elegan</li>
                                                <li>Bantalan duduk yang empuk untuk kenyamanan ekstra</li>
                                                <li>Kaki kayu kokoh dengan tampilan alami yang mewah</li>
                                                <li>Cocok untuk berbagai ruangan, dari modern hingga vintage</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-6 col-md-12 col-sm-12">
                                            <ul class="list-two">
                                                <li>Desain klasik dengan sandaran sayap yang elegan</li>
                                                <li>Bantalan duduk yang empuk untuk kenyamanan ekstra</li>
                                                <li>Kaki kayu kokoh dengan tampilan alami yang mewah</li>
                                                <li>Cocok untuk berbagai ruangan, dari modern hingga vintage</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab -->
                            <div class="tab" id="prod-info">
                                <div class="content">
                                    <h3>Experience is over the world visit</h3>
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur vulputate
                                        vestibulum Phasellus rhoncus, dolor eget viverra pretium, dolor tellus aliquet nunc
                                        vitae ultricies erat elit eu lacus. Vestibulum non justo consectetur, cursus ante,
                                        tincidunt sapien. Nulla quis diam sit amet turpis interdum accumsan quis nec enim.
                                        Vivamus faucibus ex sed nibh egestas elementum. Mauris et bibendum dui. Aenean
                                        consequat pulvinar luctus</p>
                                </div>
                            </div>

                            <!--Tab-->
                            <div class="tab" id="prod-review">
                                <h2 class="title">2 Reviews For win Your Friends</h2>
                                <!--Reviews Container-->
                                <div class="comments-area">
                                    <!--Comment Box-->
                                    <div class="comment-box">
                                        <div class="comment">
                                            <div class="author-thumb"><img src="images/resource/author-1.jpg"
                                                    alt=""></div>
                                            <div class="comment-inner">
                                                <div class="comment-info clearfix">Steven Rich – March 17, 2022:</div>
                                                <div class="rating">
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star light"></span>
                                                </div>
                                                <div class="text">How all this mistaken idea of denouncing pleasure and
                                                    praising pain was born and I will give you a complete account of the
                                                    system, and expound the actual teachings.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--Comment Box-->
                                    <div class="comment-box reply-comment">
                                        <div class="comment">
                                            <div class="author-thumb"><img src="images/resource/author-2.jpg"
                                                    alt=""></div>
                                            <div class="comment-inner">
                                                <div class="comment-info clearfix">William Cobus – April 21, 2022:</div>
                                                <div class="rating">
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star"></span>
                                                    <span class="fa fa-star-half-empty"></span>
                                                </div>
                                                <div class="text">There anyone who loves or pursues or desires to obtain
                                                    pain itself, because it is pain sed, because occasionally circumstances
                                                    occur some great pleasure.</div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <!-- Comment Form -->
                                <div class="shop-comment-form">
                                    <h4>Add Your Comments</h4>
                                    <div class="rating-box">
                                        <div class="text"> Your Rating:</div>
                                        <div class="rating">
                                            <a href="#"><span class="fa fa-star"></span></a>
                                        </div>
                                        <div class="rating">
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                        </div>
                                        <div class="rating">
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                        </div>
                                        <div class="rating">
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                        </div>
                                        <div class="rating">
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                            <a href="#"><span class="fa fa-star"></span></a>
                                        </div>
                                    </div>
                                    <form method="post" action="contact.html">
                                        <div class="row clearfix">
                                            <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                                <label>First Name *</label>
                                                <input type="text" name="username" placeholder="" required>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-xs-12 form-group">
                                                <label>Last Name*</label>
                                                <input type="email" name="email" placeholder="" required>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-xs-12 form-group">
                                                <label>Email*</label>
                                                <input type="text" name="number" placeholder="" required>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                                                <label>Your Comments*</label>
                                                <textarea name="message" placeholder=""></textarea>
                                            </div>

                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                                                <button class="theme-btn btn-style-four">
                                                    Submit now
                                                </button>

                                            </div>

                                        </div>
                                    </form>

                                </div>

                            </div>

                            <!-- Tab -->
                            <div class="tab" id="prod-faq">
                                <div class="content">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur vulputate
                                        vestibulum Phasellus rhoncus, dolor eget viverra pretium, dolor tellus aliquet nunc,
                                        vitae ultricies erat elit eu lacus. Vestibulum non justo consectetur, cursus ante,
                                        tincidunt sapien. Nulla quis diam sit amet turpis interdum accumsan quis nec enim.
                                        Vivamus faucibus ex sed nibh egestas elementum. Mauris et bibendum dui. Aenean
                                        consequat pulvinar luctus. Suspendisse consectetur tristique tortor</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <!--End Product Info Tabs-->

            </div>
            <!-- End Lower Box -->

        </div>
    </section>
    <!-- End Shop Page Section -->

    <!-- Products Section Six -->
    <section class="products-section-six">
        <div class="auto-container">
            <!-- Sec Title -->
            <div class="sec-title">
                <h4><span>Populer</span> Products For You !</h4>
            </div>
            <div class="row clearfix">

                <!-- Shop Item Two -->
                <div class="shop-item-two col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="image">
                            <a href="shop-detail.html"><img src="images/resource/products/25.png" alt="" /></a>
                            <div class="options-box">
                                <ul class="option-list">
                                    <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content">
                            <h6><a href="shop-detail.html">masks 95 percent 0.3-μm <br> particles</a></h6>
                            <div class="lower-box">
                                <div class="price"><span>$239.52</span> $362.00</div>
                                <!-- Select Size -->
                                <div class="select-amount clearfix">
                                    <div class="select-box"><input type="radio" name="payment-group" id="radio-one"
                                            checked><label for="radio-one">32</label></div>
                                    <div class="select-box not-available"><label for="radio-two">34</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-three"><label for="radio-three">36</label></div>
                                </div>
                                <!-- Select Size -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shop Item Two -->
                <div class="shop-item-two col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="image">
                            <a href="shop-detail.html"><img src="images/resource/products/26.png" alt="" /></a>
                            <div class="options-box">
                                <ul class="option-list">
                                    <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content">
                            <h6><a href="shop-detail.html">masks 95 percent 0.3-μm <br> particles</a></h6>
                            <div class="lower-box">
                                <div class="price"><span>$239.52</span> $362.00</div>
                                <!-- Select Size -->
                                <div class="select-amount clearfix">
                                    <div class="select-box"><input type="radio" name="payment-group" id="radio-four"
                                            checked><label for="radio-four">32</label></div>
                                    <div class="select-box not-available"><label for="radio-five">34</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-six"><label for="radio-six">36</label></div>
                                </div>
                                <!-- Select Size -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shop Item Two -->
                <div class="shop-item-two col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="image">
                            <a href="shop-detail.html"><img src="images/resource/products/27.png" alt="" /></a>
                            <div class="options-box">
                                <ul class="option-list">
                                    <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content">
                            <h6><a href="shop-detail.html">masks 95 percent 0.3-μm <br> particles</a></h6>
                            <div class="lower-box">
                                <div class="price"><span>$239.52</span> $362.00</div>
                                <!-- Select Size -->
                                <div class="select-amount clearfix">
                                    <div class="select-box"><input type="radio" name="payment-group" id="radio-seven"
                                            checked><label for="radio-seven">32</label></div>
                                    <div class="select-box not-available"><label for="radio-eight">34</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-nine"><label for="radio-nine">36</label></div>
                                </div>
                                <!-- Select Size -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shop Item Two -->
                <div class="shop-item-two col-lg-3 col-md-6 col-sm-12">
                    <div class="inner-box">
                        <div class="image">
                            <a href="shop-detail.html"><img src="images/resource/products/28.png" alt="" /></a>
                            <div class="options-box">
                                <ul class="option-list">
                                    <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                    <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="content">
                            <h6><a href="shop-detail.html">masks 95 percent 0.3-μm <br> particles</a></h6>
                            <div class="lower-box">
                                <div class="price"><span>$239.52</span> $362.00</div>
                                <!-- Select Size -->
                                <div class="select-amount clearfix">
                                    <div class="select-box"><input type="radio" name="payment-group" id="radio-ten"
                                            checked><label for="radio-ten">32</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-eleven"><label for="radio-eleven">34</label></div>
                                    <div class="select-box"><input type="radio" name="payment-group"
                                            id="radio-twelve"><label for="radio-twelve">36</label></div>
                                </div>
                                <!-- Select Size -->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Products Section Six -->

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="outer-container">
            <div class="instagram-carousel owl-carousel owl-theme">

                <!-- Insta Gallery -->
                <div class="insta-gallery">
                    <img src="images/gallery/1.jpg" alt="" />
                    <div class="overlay-box">
                        <div class="overlay-inner">
                            <a class="lightbox-image icon flaticon-instagram" href="images/gallery/1.jpg"></a>
                        </div>
                    </div>
                </div>

                <!-- Insta Gallery -->
                <div class="insta-gallery">
                    <img src="images/gallery/5.jpg" alt="" />
                    <div class="overlay-box">
                        <div class="overlay-inner">
                            <a class="lightbox-image icon flaticon-instagram" href="images/gallery/1.jpg"></a>
                        </div>
                    </div>
                </div>

                <!-- Insta Gallery -->
                <div class="insta-gallery">
                    <img src="images/gallery/3.jpg" alt="" />
                    <div class="overlay-box">
                        <div class="overlay-inner">
                            <a class="lightbox-image icon flaticon-instagram" href="images/gallery/3.jpg"></a>
                        </div>
                    </div>
                </div>

                <!-- Insta Gallery -->
                <div class="insta-gallery">
                    <img src="images/gallery/4.jpg" alt="" />
                    <div class="overlay-box">
                        <div class="overlay-inner">
                            <a class="lightbox-image icon flaticon-instagram" href="images/gallery/4.jpg"></a>
                        </div>
                    </div>
                </div>

                <!-- Insta Gallery -->
                <div class="insta-gallery">
                    <img src="images/gallery/5.jpg" alt="" />
                    <div class="overlay-box">
                        <div class="overlay-inner">
                            <a class="lightbox-image icon flaticon-instagram" href="images/gallery/5.jpg"></a>
                        </div>
                    </div>
                </div>

                <!-- Insta Gallery -->
                <div class="insta-gallery">
                    <img src="images/gallery/6.jpg" alt="" />
                    <div class="overlay-box">
                        <div class="overlay-inner">
                            <a class="lightbox-image icon flaticon-instagram" href="images/gallery/6.jpg"></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Gallery Section -->
@endsection
