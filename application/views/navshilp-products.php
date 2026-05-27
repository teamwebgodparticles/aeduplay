<?php $this->load->view('page-title'); ?>
<section class="bg-smoke mbl-padding" style="padding: 70px 0px 0px">
    <div class="container">
        <div class="row">
            <div class="col-xl-auto col-xxl-6">
                <div class="img-box6">
                    <div class="img-1 mega-hover"><img src="<?= base_url(); ?>assets/img/bg/about-navshilp.png"
                            alt="image"></div>
                    <div class="img-2 mega-hover"><img src="<?= base_url(); ?>assets/img/bg/about-navshilp-2.png"
                            alt="image"></div>
                </div>
            </div>
            <div class="col-xl col-xxl-6 align-self-center">
                <h2 class="sec-title">Welcome to Navshilp: Shaping Educational Environments Since 1999</h2>
                <p class="sec-text mb-4 pb-2">Welcome to Navshilp, a pioneering company in educational infrastructure
                    and supplies since 1999. With a profound commitment to excellence and a passion for fostering
                    learning environments, Navshilp has emerged as a trusted name in the manufacturing of writing and
                    display boards, notice boards, stands, and suppliers of interactive display boards, furniture,
                    indoor and outdoor play materials, and wooden educational toys. Our dedication to quality and
                    service satisfaction has enabled us to expand our reach across South India, serving reputed schools,
                    colleges, IT industries, MNCs, hospitals, and factories.
                </p>
                <p class="sec-text mb-4 pb-2">Navshilp is more than just a manufacturer and trader; we are enablers of
                    learning and growth. As an ISO 9001:2015 certified company, we strive to shape a brighter future for
                    the learners of today and the leaders of tomorrow. Together, let's continue to create exceptional
                    learning environments that inspire and nurture the next generation.</p>
            </div>
        </div>
    </div>
</section>

<div class="vs-wave-shape style2 bg-smoke">
    <svg viewBox="0 0 1920 150" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path class="wave-path" fill-rule="evenodd" clip-rule="evenodd"
            d="M1920 295V202.758C1906.48 131.342 1843.63 77.168 1768.34 77.168C1739.37 77.168 1711.54 85.1814 1687.4 100.128C1650.68 38.4074 1584.56 0 1511.11 0C1412.1 0 1329.2 70.2842 1309.68 163.577C1294.03 136.928 1265.08 119 1232 119C1215.11 119 1198.88 123.673 1184.8 132.389C1163.39 96.397 1124.83 74 1082 74C1022.17 74 972.422 118.018 963.444 175.369C947.459 160.855 926.246 152 903 152C886.11 152 869.88 156.673 855.803 165.389C834.387 129.397 795.832 107 753 107C710.158 107 672.487 129.569 651.251 163.442C635.542 150.075 615.199 142 593 142C576.11 142 559.88 146.673 545.803 155.389C524.387 119.397 485.832 97 443 97C400.012 97 362.23 119.723 341.034 153.789C324.552 132.631 298.841 119 270 119C253.11 119 236.88 123.673 222.803 132.389C201.387 96.397 162.832 74 120 74C53.8333 74 0.000244141 127.833 0.000244141 194C0.000244141 194.41 0.000244141 194.835 0.0152435 195.245L0.000244141 195.248V295H1920Z" />
    </svg>
</div>

<section class="vs-product-wrapper" style="padding: 0px 0px 75px">
    <div class="container">
        <div class="title-area text-center">
            <div class="sec-bubble">
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
            </div>
            <h2 class="sec-title">Navshilp Products.</h2>
        </div>
        <div class="row justify-content-center">
            <div class="row d-flex flex-wrap">
                <?php
                // Comparison function to sort by 'sorting'
                function sortBySorting($a, $b)
                {
                    return $a['sorting'] - $b['sorting'];
                }

                // Sort the $categories array by 'sorting'
                usort($categories, 'sortBySorting');
                ?>
                <style>
                    .product-style1 {
                        border: 3px solid #2d2d84;
                    }
                </style>
                <?php foreach ($categories as $category): ?>
                    <?php if ($category['brand'] === 'navshilp'): ?>
                        <div class="col-md-6 col-lg-4 col-xl-3 text-center d-flex">
                            <div class="vs-product product-style1 d-flex flex-column">
                                <div class="product-img">
                                    <img src="<?= base_url(); ?>assets/img/category/<?php echo $category['category_image']; ?>"
                                        style="border-top-right-radius: 30px;border-top-left-radius: 30px;" alt="Image"
                                        class="w-100">
                                </div>
                                <div class="product-content mt-auto">
                                    <h3 class="product-title"><a class="text-inherit" href="#"></a></h3>
                                    <div class="actions">
                                        <a href="<?php echo site_url('welcome/category/' . $category['id']); ?>" class="vs-btn">
                                            <?php echo $category['name']; ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>