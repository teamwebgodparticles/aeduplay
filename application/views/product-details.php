<section class="vs-product-wrapper product-details space-top space-extra-bottom">
    <div class="container">
        <div class="row gx-60">
            <div class="col-lg-6">
                <div class="product-big-img vs-carousel" data-slide-show="1" data-fade="true"
                    data-asnavfor=".product-thumb-slide">
                    <div class="img"><img
                            src="<?php echo base_url(); ?>assets/img/products/<?php echo $product['product_image']; ?>"
                            alt="Product Image"></div>
                </div>
            </div>
            <div class="col-lg-6 align-self-center">
                <div class="product-about">
                    <h2 class="product-title"><?php echo $product['product_name']; ?></h2>
                    <div class="actions">
                        <a href="https://api.whatsapp.com/send?phone=919500114932&amp;text=Hello%2C%20I%27d%20like%20to%20place%20an%20order%20for%20a%20<?php echo urlencode($product['product_name']); ?>.%20Could%20you%20please%20confirm%20the%20availability%20and%20the%20total%20cost%3F"
                            target="_blank" class="vs-btn">Get Quote</a>
                    </div>
                    <div class="product-getway">
                        <?php if (isset($product['specification']) && !empty($product['specification'])): ?>
                            <span class="getway-title">Specification:</span>
                            <?php
                            // Check if the specification is an image URL
                            if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $product['specification'])) {
                                // If it is an image, show the image tag
                                echo '<img src="' . base_url() . $product['specification'] . '" alt="Product Specification">';
                            } else {
                                // If it is not an image, show the HTML content
                                echo html_entity_decode($product['specification']);
                            }
                            ?>
                        <?php endif; ?>

                    </div>
                    <div class="product_meta">
                        <?php if (isset($product['sku']) && !empty($product['sku'])): ?>
                            <span class="sku_wrapper">SKU: <span class="sku"><?php echo $product['sku']; ?></span></span>
                        <?php endif; ?>
                        <?php if (isset($product['color']) && !empty($product['color'])): ?>
                            <span class="sku_wrapper">Color: <span
                                    class="sku"><?php echo $product['color']; ?></span></span>
                        <?php endif; ?>
                        <?php if (isset($product['sizes']) && !empty($product['sizes'])): ?>
                            <span class="sku_wrapper">Size: <span class="sku"><?php echo $product['sizes']; ?></span></span>
                        <?php endif; ?>
                        <span class="posted_in">Category: <a href="#"
                                rel="tag"><?php echo $product['category_id']; ?></a></span>
                    </div>
                </div>
            </div>
        </div>
        <?php if (isset($product['description']) && !empty($product['description'])): ?>
            <div class="product-description">
                <h4>Description</h4>
                <div class="title-divider1"></div>
                <div class="description">
                    <p style="font-size: 22px"><?php echo nl2br($product['description']); ?></p>
                </div>
            </div>
        <?php endif; ?>
        <?php if (isset($product['features']) && !empty($product['features'])): ?>
            <div class="product-description">
                <h4>Features</h4>
                <div class="title-divider1"></div>
                <div class="description">
                    <p style="font-size: 22px"><?php echo nl2br($product['features']); ?></p>
                </div>
            </div>
        <?php endif; ?>
        <?php if (isset($product['material']) && !empty($product['material'])): ?>
            <div class="product-description">
                <h4>Material</h4>
                <div class="title-divider1"></div>
                <div class="description">
                    <p style="font-size: 22px"><?php echo nl2br($product['material']); ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>