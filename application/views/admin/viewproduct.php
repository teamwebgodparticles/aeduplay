<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>Product Details</h4>
            <h6>Full details of a product</h6>
        </div>

        <ul class="table-top-head">
            <li>
                <div class="page-btn">
                    <a href="<?= base_url(); ?>admin/productlist"><i data-feather="arrow-left" class="me-2"></i>Back to
                        Product</a>
                </div>
            </li>
            <li>
                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                        data-feather="chevron-up" class="feather-chevron-up"></i></a>
            </li>
        </ul>
    </div>

    <div class="row">
        <div class="col-lg-8 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="productdetails">
                        <ul class="product-bar">
                            <li>
                                <h4>Product Name</h4>
                                <h6>
                                    <?php if (!empty($product['product_name'])): ?>
                                        <?php echo $product['product_name']; ?>
                                    <?php endif; ?>
                                </h6>
                            </li>
                            <li>
                                <h4>SKU</h4>
                                <h6><?php echo $product['sku']; ?></h6>
                            </li>
                            <li>
                                <h4>Specification</h4>
                                <?php if (!empty($product['specification'])): ?>
                                    <img src="<?= base_url(); ?><?php echo $product['specification']; ?>" />
                                <?php endif; ?>
                            </li>
                            <li>
                                <h4>Description</h4>
                                <h6><?php echo $product['description']; ?></h6>
                            </li>
                            <li>
                                <h4>Features</h4>
                                <h6><?php echo $product['features']; ?></h6>
                            </li>
                            <li>
                                <h4>Color</h4>
                                <h6><?php echo $product['color']; ?></h6>
                            </li>
                            <li>
                                <h4>Material</h4>
                                <h6><?php echo $product['material']; ?></h6>
                            </li>
                            <li>
                                <h4>Type</h4>
                                <h6><?php echo $product['type']; ?></h6>
                            </li>
                            <li>
                                <h4>Sizes</h4>
                                <h6><?php echo $product['sizes']; ?></h6>
                            </li>
                            <li>
                                <h4>Category ID</h4>
                                <h6>
                                    <td><?php echo $product['category_name']; ?></td>
                                </h6>
                            </li>
                            <li>
                                <h4>Created At</h4>
                                <h6><?php echo $product['created_at']; ?></h6>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="slider-product-details">
                        <div class="owl-carousel owl-theme product-slide">
                            <div class="slider-product">
                                <img src="<?= base_url(); ?>assets/img/products/<?php echo $product['product_image']; ?>"
                                    alt="img" />
                                <h4><?php echo $product['product_image']; ?></h4>
                            </div>
                            <!-- Add more images if available -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>