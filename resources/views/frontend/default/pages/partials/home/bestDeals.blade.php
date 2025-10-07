<section class="pb-120 position-relative z-1 pt-120">
    <div class="container">
        <div class="row g-4 align-items-center justify-content-center">
            <div class="col-xxl-4 col-xl-5 order-2 order-xxl-1 d-none d-xl-block d-none-1399">
                <a href="{{ getSetting('best_deal_banner_link') }}">
                    <img src="{{ uploadedAsset(getSetting('best_deal_banner')) }}" alt="" class="img-fluid">
                </a>
            </div>
            <div class="col-xxl-8 order-1 order-xxl-2">
                <div
                    class="timing-box d-flex align-items-center justify-content-center justify-content-sm-between rounded-3 flex-wrap gap-3">
                    <h4 class="mb-0">{{ localize('Recommend For You') }}</h4>
                    @php
                        $best_deal_end_date = getSetting('best_deal_end_date');
                        if (!is_null($best_deal_end_date)) {
                            $best_deal_end_date = date('m/d/Y H:i:s', strtotime($best_deal_end_date));
                        }
                    @endphp

                    <ul class="timing-countdown countdown-timer d-flex align-items-center gap-2"
                        data-date="{{ $best_deal_end_date }}">
                        <li
                            class="position-relative z-1 d-flex align-items-center justify-content-center flex-column rounded-2">
                            <h5 class="mb-0 days">00</h5>
                            <span class="gshop-subtitle fs-xxs d-block">{{ localize('Days') }}</span>
                        </li>
                        <li
                            class="position-relative z-1 d-flex align-items-center justify-content-center flex-column rounded-2">
                            <h5 class="mb-0 hours">00</h5>
                            <span class="gshop-subtitle fs-xxs d-block">{{ localize('Hours') }}</span>
                        </li>
                        <li
                            class="position-relative z-1 d-flex align-items-center justify-content-center flex-column rounded-2">
                            <h5 class="mb-0 minutes">00</h5>
                            <span class="gshop-subtitle fs-xxs d-block">{{ localize('Min') }}</span>
                        </li>
                        <li
                            class="position-relative z-1 d-flex align-items-center justify-content-center flex-column rounded-2">
                            <h5 class="mb-0 seconds">00</h5>
                            <span class="gshop-subtitle fs-xxs d-block">{{ localize('Sec') }}</span>
                        </li>
                    </ul>
                </div>
                <div class="mt-4">
                    <div class="row g-4">
                        @php
                            $weekly_best_deals = getSetting('weekly_best_deals') != null ? json_decode(getSetting('weekly_best_deals')) : [];
                            $products = \App\Models\Product::whereIn('id', $weekly_best_deals)->get();
                        @endphp

                        @foreach ($products as $product)
                            <div class="col-lg-4">
                                @include(
                                    'frontend.default.pages.partials.products.horizontal-product-card',
                                    [
                                        'product' => $product,
                                    ]
                                )
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- <section class="Delivery">
    <div class="container">
    <div class="row">
        <div class="col-md-2 fgg">
            <p><spna><i class="fa fa-truck" aria-hidden="true"></i>
</spna>  Free Delivery</p>
            
            </div>
        <div class="col-md-2 fgg">
            <p><spna><i class="fa fa-credit-card-alt" aria-hidden="true"></i>
</spna>  Free Return
</p>
           
            </div>
        <div class="col-md-2 fgg">
            <p><spna><i class="fa fa-certificate" aria-hidden="true"></i>
</spna>  Assured Quality
</p>
           
        </div>
        <div class="col-md-2 fgg">
            <p><spna><i class="fa fa-credit-card" aria-hidden="true"></i>
</spna>  Secure Payment
</p>
           
        </div>
        <div class="col-md-2">
            <p><spna><i class="fa fa-inr" aria-hidden="true"></i>
</spna> Payment Method
</p>
           
        </div>
    </div>
    </div>
</section> -->



<!-- <section class="ABHINANDAN">
    <div class="container ">
    <div class="row ">
         <div class="col-md-12">
             <h5>ABHINANDAN: WEAVING TRADITIONAL STYLES WITH TRENDS</h5>
             <p>The universe of Indian ethnic wear is as versatile as our Indian culture! Taking the homage from Rajasthan, ABHINANDAN is a one-stop destination for lovers of art and artistic fashion wear. Our designs, prints, and patterns are inspired by traditional folktales.</p>
             <p>Fashion grows as you nurture it and ethnic wear is timeless. We at ABHINANDAN, adapt to the on-growing trends and focus on curating a style top-notch and trendy. From suit sets, sarees, lehenga sets, nightwear, and beyond, every single product is handcrafted with traditional methods of dyeing and tailoring.
</p>
<p>Experiments are extremely important! Our products are a perfect blend of contemporary and traditional styles. We see the ethnic in everyday style with our comfortable co-ord sets and jumpsuits as we as suit sets!
</p>
<h5>BLOCK PRINTS: THE SIGNATURE STYLE
</h5>
<p>It’s all in the details! Carving nature’s beauty on wooden blocks, the heart of every outfit is hand block prints. From floral motifs to tropical, ABHINANDAN and block print range is endless in terms of trends and styles.
</p>
<p>Every motif is a melange of different layers of colors and patterns. From single motifs to multiple motifs, you can get all in one and every outfit! Fall in love with prints featured on ethnic dresses, suit sets, and even nightwear.
</p>
<p>Happiness comes in sets! Explore the premium range of our bed linens that feature a soothing and calming look for your home interiors. Now, dream and snooze in style with block printed bedsheets sets and the luxurious range of nightwear!
</p>
<h5>WIDE RANGE OF FABRICS AND WORKS
</h5>
<p>When it comes to style, comfort is our top priority! The treasure of our fabrics is endless. Starting from soothing cotton, chanderi, and kota doria to shining silk, chiffon, and organza, our products feature mesmerizing silhouettes.
</p>
<p>From the fine thread work in machine embroidered outfits and juttis to beautiful floral handpainted sarees, dresses, and suit sets, ABHINANDAN has got all your fashion-related trends covered! Every single set is crafted by keeping in mind the trends hence you don’t have to worry about the hassle to mix and match.
</p>
<p>Comfort and effortlessness are our best friends! We keep the best and the most rich-looking fabrics for our products. Every outfit narrates the ideal styling tips according to different occasions and events.
</p>
         </div>
    </div>
    </div>
</section>








 -->
