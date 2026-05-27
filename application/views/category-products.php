<?php $this->load->view('page-title'); ?>
<section class="vs-product-wrapper" style="padding : 75px 0px">
    <div class="container">
        <div class="row justify-content-center">
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-4 col-xl-3 text-center d-flex align-items-stretch">
                    <div class="vs-product product-style1 d-flex flex-column">
                        <div class="product-img">
                            <img src="<?php echo base_url(); ?>assets/img/products/<?php echo $product['product_image']; ?>"
                                style="border-top-right-radius: 30px;border-top-left-radius: 30px;" alt="Image"
                                class="w-100">
                        </div>
                        <div class="product-content">
                            <?php if (isset($product['sku']) && !empty($product['sku'])): ?>
                                <span class="product-price">SKU: <?php echo htmlspecialchars($product['sku']); ?></span>
                            <?php endif; ?>

                            <h3 class="product-title"><a class="text-inherit"
                                    href="<?php echo base_url('welcome/product_details/' . $product['id']); ?>"><?php echo $product['product_name']; ?></a>
                            </h3>
                            <div class="actions">
                                <a href="<?php echo base_url('welcome/product_details/' . $product['id']); ?>"
                                    class="vs-btn">
                                    <i class="far fa-shopping-cart"> More Details</i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>