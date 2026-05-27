<section class="vs-hero-wrapper ">
    <div class="vs-hero-carousel" data-height="720" data-container="1900" data-slidertype="responsive"
        data-navbuttons="true">
        <?php foreach ($banners as $banner): ?>
            <div class="ls-slide" data-ls="duration:12000; transition2d:5; kenburnszoom:in; kenburnsscale:1.1;">
                <img width="1920" height="720" src="<?= base_url(); ?>assets/img/banner/<?= $banner['image']; ?>"
                    class="ls-bg" alt="bg" decoding="async">
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="mbl-padding bg-smoke" style="padding: 70px 0px 0px;">
    <div class="container">
        <div class="title-area text-center">
            <div class="sec-bubble">
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
            </div>
            <h2 class="sec-title">Navshilp & Aeduplay</h2>
            <p class="sec-text">Where Fun meets Learning</p>
        </div>
        <div class="row align-items-center">
            <div class="d-flex flex-wrap">
                <div class="col-sm-6 d-flex">
                    <div class="team-style1 layout2 flex-grow-1"
                        style="border-radius: 30px 30px 30px 210px; margin:10px">
                        <div class="team-img">
                            <img src="<?= base_url(); ?>assets/img/logo/navshilp.png" alt="navshilp" width="320px" />
                        </div>
                        <div class="team-content">
                            <!-- <h3 class="team-name h2">Navshilp</h3> -->
                            <p class="team-degi">To discover the best quality writing boards available on the market.
                            </p>
                            <a href="<?= base_url(); ?>navshilp-products" class="team-number vs-btn text-white">Click
                                here..</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 d-flex">
                    <div class="team-style1 layout2 flex-grow-1" style="margin:10px">
                        <div class="team-img">
                            <img src="<?= base_url(); ?>assets/img/logo/aeduplay.png" alt="aeduplay" width="320px" />
                        </div>
                        <div class="team-content">
                            <!-- <h3 class="team-name h2">Aeduplay</h3> -->
                            <p class="team-degi">Considering opening a new play school or upgrading your existing one?
                            </p>
                            <a href="<?= base_url(); ?>aeduplay-products" class="team-number vs-btn text-white">Click
                                here..</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="vs-wave-shape style2 bg-smoke">
    <svg viewBox="0 0 1920 295" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path class="wave-path" fill-rule="evenodd" clip-rule="evenodd"
            d="M1920 295V202.758C1906.48 131.342 1843.63 77.168 1768.34 77.168C1739.37 77.168 1711.54 85.1814 1687.4 100.128C1650.68 38.4074 1584.56 0 1511.11 0C1412.1 0 1329.2 70.2842 1309.68 163.577C1294.03 136.928 1265.08 119 1232 119C1215.11 119 1198.88 123.673 1184.8 132.389C1163.39 96.397 1124.83 74 1082 74C1022.17 74 972.422 118.018 963.444 175.369C947.459 160.855 926.246 152 903 152C886.11 152 869.88 156.673 855.803 165.389C834.387 129.397 795.832 107 753 107C710.158 107 672.487 129.569 651.251 163.442C635.542 150.075 615.199 142 593 142C576.11 142 559.88 146.673 545.803 155.389C524.387 119.397 485.832 97 443 97C400.012 97 362.23 119.723 341.034 153.789C324.552 132.631 298.841 119 270 119C253.11 119 236.88 123.673 222.803 132.389C201.387 96.397 162.832 74 120 74C53.8333 74 0.000244141 127.833 0.000244141 194C0.000244141 194.41 0.000244141 194.835 0.0152435 195.245L0.000244141 195.248V295H1920Z" />
    </svg>
</div>

<!-- About section -->
<section style="padding: 0px 0px 70px">
    <div class="container">
        <div class="row gx-70 align-items-center">

            <div class="col-lg-6">
                <div class="img-box1">
                    <div class="vs-circle"></div>
                    <a href="<?= base_url(); ?>welcome/category/1" target="_blank">
                        <div class="img-1 mega-hover"
                            style="background-color: teal;display: flex; align-items: center; justify-content: center; height:250px">
                            <h3 class="text-center text-white justify-content-center">Writing<br>Boards</h3>
                        </div>
                    </a>
                    <a href="<?= base_url(); ?>welcome/category/3" target="_blank">
                        <div class="img-2 mega-hover"
                            style="background-color: #2d2d84;display: flex; align-items: center; justify-content: center; height:250px">
                            <h3 class="text-center text-white justify-content-center">Interactive displays</h3>
                        </div>
                    </a>
                    <a href="<?= base_url(); ?>welcome/category/5" target="_blank">
                        <div class="img-3 mega-hover"
                            style="background-color: red;display: flex; align-items: center; justify-content: center; height:250px">
                            <h3 class="text-center text-white justify-content-center">Classroom furniture </h3>
                        </div>
                    </a>
                    <a href="<?= base_url(); ?>welcome/category/8" target="_blank">
                        <div class="img-4 mega-hover"
                            style="background-color: teal;display: flex; align-items: center; justify-content: center; height:250px">
                            <h3 class="text-center text-white justify-content-center">Play School Equipment</h3>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-6 text-center text-lg-start">
                <span class="sec-subtitle">About Navshilp</span>
                <h2 class="sec-title">An Educational Play Store, A Unit of NAVSHILP</h2>
                <p class="sec-text pe-xl-5 mb-4 pb-xl-3"> Welcome to Navshilp, a pioneering company in the realm of
                    educational infrastructure and supplies since 1999.
                    With a profound commitment to excellence and a passion for fostering learning environments, Navshilp
                    has emerged as a trusted name in the manufacturing notice boards, writing boards, stands, and school
                    furniture and trading of pre-school kids play equipment's indoor or outdoor and educational aids.
                </p>
                <div class="sec-btns">
                    <a href="<?= base_url(); ?>about" class="vs-btn">Know More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our range of products  -->
<section class="feature-style5">
    <div class="container">
        <div class="title-area text-center">
            <div class="sec-bubble">
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
            </div>
            <h2 class="sec-title">Our range of products!</h2>
        </div>
        <div class="row vs-carousel dots-spacing-0" data-slide-show="4" data-ml-slide-show="4" data-lg-slide-show="3"
            data-md-slide-show="2" data-sm-slide-show="2" data-dots="true" data-xl-dots="true" data-ml-dots="true"
            data-lg-dots="true" data-md-dots="true" data-sm-dots="true" data-xs-dots="true">
                        <?php foreach ($categories as $category): ?>
                <?php if ($category['brand'] === 'navshilp'): ?>
                    <div class="col-lg-3 col-md-6 col col-sm-12" style="margin-bottom: 40px; background-color: white">
                        <div class="feature-box5">
                            <div class="feature-img5 mb-4">
                                <img src="<?= base_url(); ?>assets/img/category/<?php echo $category['category_image']; ?>"
                                    alt="" style="border-radius: 50px; border: 3px solid #D9D9D9;box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;">
                            </div>
                            <div class="feature-content5 text-center">
                                <h4 class="title text-black" style="font-size: 25px; font-weight: 500; ">
                                    <?php echo $category['name']; ?>
                                </h4>
                            </div>
                            <div class="service-bottom text-center">
                                <a href="<?php echo site_url('welcome/category/' . $category['id']); ?>" class="vs-btn">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="vs-wave-shape style3">
    <svg viewBox="0 0 1920 195" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path class="wave-path" fill-rule="evenodd" clip-rule="evenodd"
            d="M1920 295V202.758C1906.48 131.342 1843.63 77.168 1768.34 77.168C1739.37 77.168 1711.54 85.1814 1687.4 100.128C1650.68 38.4074 1584.56 0 1511.11 0C1412.1 0 1329.2 70.2842 1309.68 163.577C1294.03 136.928 1265.08 119 1232 119C1215.11 119 1198.88 123.673 1184.8 132.389C1163.39 96.397 1124.83 74 1082 74C1022.17 74 972.422 118.018 963.444 175.369C947.459 160.855 926.246 152 903 152C886.11 152 869.88 156.673 855.803 165.389C834.387 129.397 795.832 107 753 107C710.158 107 672.487 129.569 651.251 163.442C635.542 150.075 615.199 142 593 142C576.11 142 559.88 146.673 545.803 155.389C524.387 119.397 485.832 97 443 97C400.012 97 362.23 119.723 341.034 153.789C324.552 132.631 298.841 119 270 119C253.11 119 236.88 123.673 222.803 132.389C201.387 96.397 162.832 74 120 74C53.8333 74 0.000244141 127.833 0.000244141 194C0.000244141 194.41 0.000244141 194.835 0.0152435 195.245L0.000244141 195.248V295H1920Z" />
    </svg>
</div>


<section class="bg-smoke" style="padding:0px">
    <div class="container">
        <div class="row">
            <div class="col-xl-auto col-xxl-6">
                <div class="img-box6" style="margin: 0px !important">
                    <div class="img-1 mega-hover"><img src="<?= base_url(); ?>assets/img/home/why.webp" alt="image">
                    </div>
                </div>
            </div>
            <div class="col-xl col-xxl-6 align-self-center">
                <h2 class="sec-title mb-3">Why You Should Choose Us?</h2>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="list-style1">
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($why as $reason): ?>
                                    <li><?php echo $reason; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mbl-padding" style="padding: 70px 0px">
    <div class="container">
        <div class="title-area text-center">
            <div class="sec-bubble">
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
            </div>
            <h2 class="sec-title">Best Selling Boards</h2>
        </div>
        <div class="row gx-50 gy-gx">
            <?php
            $allowed_skus = ['NV-01', 'NV-02', 'NV-04', 'NV-05'];
            foreach ($products as $product):
                if (in_array($product['sku'], $allowed_skus)):
                    ?>
                    <div class="col-md-6">
                        <div class="class-style1">
                            <div class="class-img bg-smoke">
                                <img src="<?php echo base_url(); ?>assets/img/products/<?php echo $product['product_image']; ?>"
                                    style="width: 360px; height: 306px" alt="class">
                            </div>
                            <div class="class-content">
                                <h3 class="class-title"><?php echo $product['product_name']; ?></h3>
                                <p class="class-info">SKU: <span class="info"><?php echo $product['sku']; ?></span></p>
                                <p class="class-info">Material: <span class="info"><?php echo $product['material']; ?></span>
                                </p>
                                <a href="<?php echo base_url('welcome/product_details/' . $product['id']); ?>"
                                    class="class-btn"><i class="far fa-plus"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php
                endif;
            endforeach;
            ?>
        </div>
    </div>
</section>

<section class="bg-smoke" style="padding: 70px 0px">
    <div class="container">
        <div class="title-area text-center">
            <div class="sec-bubble">
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
            </div>
            <h2 class="sec-title">Our Clients Testimonials</h2>
        </div>
        <div class="row justify-content-between text-center text-md-end">
            <div class="align-self-end">
                <div class="sec-btns">
                    <button class="icon-btn" data-slick-prev=".testislide3"><i class="far fa-arrow-left"></i></button>
                    <button class="icon-btn" data-slick-next=".testislide3"><i class="far fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
        <div class="row vs-carousel testislide3" data-slide-show="2" data-md-slide-show="2">
            <?php foreach ($testimonials as $testi): ?>
                <div class="col-lg-6">
                    <div class="testi-style2">
                        <p class="testi-text"><?= $testi['testimonial']; ?></p>
                        <div class="testi-body">
                            <div class="testi-icon"><i class="fas fa-quote-left"></i></div>
                            <div class="media-body">
                                <h3 class="testi-name h4"><?= $testi['company']; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>