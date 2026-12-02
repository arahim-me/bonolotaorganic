<section class="slider-content position-relative">
    <div class="home-slider swiper" id="home-slider">
        <div class="swiper-wrapper">
            @forelse($section->sectionImages as $hero)
                <div class="swiper-slide">
                    <div class="bg-img d-flex flex-wrap text-center"
                        data-bgimg="{{ asset('uploads/section-images') }}/{{ $section->image ?? 'default.png' }}">
                        <div
                            class="col-12 col-lg-4 d-flex flex-column align-items-center justify-content-center section-ptb plr-15 plr-md-30 slider-content-info">
                            <div
                                class="slider-subtitle primary-color font-18 font-xl-20 meb-15 meb-sm-17 meb-xl-29 meb-xxl-33">
                                {{ $hero->sub_title ?? 'New season sale get up to 50% off' }}</div>
                            <h2 class="font-32 font-sm-48 font-xl-72 font-xxl-80 text-uppercase"><span
                                    class="fw-bolder">{{ $hero->title ?? 'Stylish fashion' }}</span></h2>
                            <a href=""
                                class="btn-style primary-btn mst-20 mst-sm-23 mst-xl-34 mst-xxl-38">{{ $hero->button ?? 'Shop collection' }}</a>
                        </div>
                        <div class="col-6 col-lg-4 order-lg-first">
                            <span class="d-inline-block slider-content-img1"><img
                                    src="{{ asset('uploads/section-images') }}/{{ $hero->image_left ?? 'default.png' }}"
                                    class="w-100 img-fluid" alt="slider-2.1"></span>
                        </div>
                        <div class="col-6 col-lg-4">
                            <span class="d-inline-block slider-content-img2"><img
                                    src="{{ asset('uploads/section-images') }}/{{ $hero->image_right ?? 'default.png' }}"
                                    class="w-100 img-fluid" alt="slider-2.2"></span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="swiper-slide">
                    <div class="bg-img d-flex flex-wrap text-center"
                        data-bgimg="{{ asset('frontend') }}/assets/image/index/slider-bgimg2.jpg">
                        <div
                            class="col-12 col-lg-4 d-flex flex-column align-items-center justify-content-center section-ptb plr-15 plr-md-30 slider-content-info">
                            <div
                                class="slider-subtitle primary-color font-18 font-xl-20 meb-15 meb-sm-17 meb-xl-29 meb-xxl-33">
                                New season sale get 50% off</div>
                            <h2 class="font-32 font-sm-48 font-xl-72 font-xxl-80 text-uppercase"><span
                                    class="fw-bolder">Stylish</span> fashion</h2>
                            <a href="collection.html"
                                class="btn-style primary-btn mst-20 mst-sm-23 mst-xl-34 mst-xxl-38">Shop
                                collection</a>
                        </div>
                        <div class="col-6 col-lg-4 order-lg-first">
                            <span class="d-inline-block slider-content-img1"><img
                                    src="{{ asset('frontend') }}/assets/image/index/slider-2.1.png"
                                    class="w-100 img-fluid" alt="slider-2.1"></span>
                        </div>
                        <div class="col-6 col-lg-4">
                            <span class="d-inline-block slider-content-img2"><img
                                    src="{{ asset('frontend') }}/assets/image/index/slider-2.2.png"
                                    class="w-100 img-fluid" alt="slider-2.2"></span>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
    <div class="swiper-buttons d-none">
        <div class="swiper-buttons-wrap">
            <button type="button"
                class="swiper-prev swiper-prev-homeslider icon-16 width-40 height-40 position-absolute top-50 translate-middle-y z-1"
                aria-label="Arrow previous"><i class="ri-arrow-left-line d-block lh-1"></i></button>
            <button type="button"
                class="swiper-next swiper-next-homeslider icon-16 width-40 height-40 position-absolute top-50 translate-middle-y z-1"
                aria-label="Arrow next"><i class="ri-arrow-right-line d-block lh-1"></i></button>
        </div>
    </div>
    <div class="swiper-dots d-none position-absolute bottom-0 start-50 translate-middle-x z-1 meb-15 meb-md-30">
        <div class="swiper-pagination swiper-pagination-homeslider d-flex flex-wrap"></div>
    </div>
</section>
