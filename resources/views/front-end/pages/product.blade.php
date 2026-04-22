@extends('front-end.layouts.main')

@section('content')
    <section class="page-title">
        <div class="auto-container">
            <h2>Shop Page</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="/homepage">Home</a></li>
                <li>Pages</li>
                <li>Product</li>
            </ul>
        </div>
    </section>
    <!-- End Page Title -->

    <!-- Sidebar Page Container -->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">

                <!-- Content Side -->
                <div class="content-side col-lg-9 col-md-12 col-sm-12">
                    <!-- Filter Box -->
                    <div class="filter-box">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <!-- Left Box -->
                            <div class="left-box d-flex align-items-center">
                                <div class="results">Showing 1–12 of 54 results</div>
                            </div>
                            <!-- Right Box -->
                            <div class="right-box d-flex">
                                <div class="form-group">
                                    <select name="currency" class="custom-select-box">
                                        <option>Recently Added</option>
                                        <option>Added 01</option>
                                        <option>Added 02</option>
                                        <option>Added 03</option>
                                        <option>Added 04</option>
                                    </select>
                                </div>
                                <ul class="pages-list">
                                    <li><a class="flaticon-list" href="#"></a></li>
                                    <li><a class="flaticon-menu-2" href="#"></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Filter Box -->

                    <div class="shops-outer">
                        <div class="row clearfix">

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="/detail-product"><img src="images/resource/products/1.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Meja Bundar Kaca <br> Meja</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/2.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Sofa Aurora <br> Sofa</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/3.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Kursi Kayu Legacy <br> Kursi</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                             <!-- Shop Item -->
                             <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="/detail-product"><img src="images/resource/products/1.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Meja Bundar Kaca <br> Meja</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/2.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Sofa Aurora <br> Sofa</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/3.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Kursi Kayu Legacy <br> Kursi</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                             <!-- Shop Item -->
                             <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="/detail-product"><img src="images/resource/products/1.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Meja Bundar Kaca <br> Meja</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/2.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Sofa Aurora <br> Sofa</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/3.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Kursi Kayu Legacy <br> Kursi</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="/detail-product"><img src="images/resource/products/1.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Meja Bundar Kaca <br> Meja</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/2.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Sofa Aurora <br> Sofa</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shop Item -->
                            <div class="shop-item col-lg-4 col-md-4 col-sm-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="shop-detail.html"><img src="images/resource/products/3.png"
                                                alt="" /></a>
                                        <div class="options-box">
                                            <ul class="option-list">
                                                <li><a class="flaticon-resize" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-heart" href="shop-detail.html"></a></li>
                                                <li><a class="flaticon-shopping-cart-2" href="shop-detail.html"></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-content">
                                        <div class="rating">
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="fa fa-star"></span>
                                            <span class="light fa fa-star"></span>
                                        </div>
                                        <h6><a href="shop-detail.html">Kursi Kayu Legacy <br> Kursi</a></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="price"><span>$239.52</span> $362.00</div>
                                            <!-- Quantity Box -->
                                            <div class="quantity-box">
                                                <div class="item-quantity">
                                                    <input class="qty-spinner" type="text" value="1"
                                                        name="quantity">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Styled Pagination -->
                        <ul class="styled-pagination text-center">
                            <li class="next"><a href="#"><span class="fa fa-angle-double-left"></span></a></li>
                            <li><a href="#" class="active">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li class="next"><a href="#"><span class="fa fa-angle-double-right"></span></a></li>
                        </ul>
                        <!-- End Styled Pagination -->

                    </div>

                </div>

                <!-- Sidebar Side -->
                <div class="sidebar-side col-lg-3 col-md-12 col-sm-12">
                    <aside class="sidebar sticky-top">

                        <!-- Category Widget -->
                        <div class="sidebar-widget category-widget">
                            <div class="widget-content">
                                <!-- Sidebar Title -->
                                <div class="sidebar-title">
                                    <h6>Product Catagories</h6>
                                </div>
                                <!-- Category List -->
                                <ul class="category-list">
                                    <li><a href="#">Sofas & Seating <span>(8)</span></a></li>
                                    <li><a href="#">Beds & Mattresses <span>(5)</span></a></li>
                                    <li><a href="#">Dining Tables <span>(7)</span></a></li>
                                    <li><a href="#">Chairs & Stools <span>(6)</span></a></li>
                                    <li><a href="#">Storage & Cabinets <span>(4)</span></a></li>
                                    <li><a href="#">Office Furniture <span>(5)</span></a></li>
                                    <li><a href="#">Outdoor Furniture <span>(3)</span></a></li>
                                    <li><a href="#">Lighting & Decor <span>(9)</span></a></li>
                                </ul>


                            </div>
                        </div>





                    </aside>
                </div>

            </div>
        </div>
    </div>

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
                    <img src="images/gallery/6.jpg" alt="" />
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
@endsection
