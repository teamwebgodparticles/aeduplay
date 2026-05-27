<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>Edit Product</h4>
            </div>
        </div>
        <ul class="table-top-head">
            <li>
                <div class="page-btn">
                    <a href="<?= base_url(); ?>admin/productlist" class="btn btn-secondary"><i data-feather="arrow-left"
                            class="me-2"></i>Back to Product</a>
                </div>
            </li>
            <li>
                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                        data-feather="chevron-up" class="feather-chevron-up"></i></a>
            </li>
        </ul>
    </div>
    <div class="card">
        <div class="card-body add-product pb-0">
            <?php echo form_open_multipart('admin/editproduct/' . $product['id']); ?>
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            
            <div class="row">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control list" name="product_name"
                            placeholder="Enter Product name" value="<?= $product['product_name']; ?>" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">SKU</label>
                        <input type="text" class="form-control" name="sku" placeholder="Enter SKU"
                            value="<?= $product['sku']; ?>" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Specification</label>
                        <img src="<?= base_url(); ?><?= $product['specification']; ?>" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Description</label>
                        <textarea class="form-control h-100" name="description" rows="5"
                            placeholder="Enter Features"><?= $product['description']; ?></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Features</label>
                        <textarea class="form-control h-100" name="features" rows="5"
                            placeholder="Enter Features"><?= $product['features']; ?></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Color</label>
                        </div>
                        <input type="text" class="form-control list" name="color" placeholder="Enter color"
                            value="<?= $product['color']; ?>" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Material</label>
                        </div>
                        <input type="text" class="form-control list" name="material" placeholder="Enter Material"
                            value="<?= $product['material']; ?>" />
                    </div>
                </div>                
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Type</label>
                        </div>
                        <input type="text" class="form-control list" name="type" placeholder="Enter Type"
                            value="<?= $product['type']; ?>" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Size</label>
                        </div>
                        <textarea class="form-control h-100" name="sizes" rows="5"
                            placeholder="Enter Features"><?= $product['sizes']; ?></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Current Product Image</label>
                        <img src="<?= base_url() . $product['product_image']; ?>" alt="" style="max-width:100%;" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Product image</label>
                        <input type="file" class="form-control list" name="userfile" value="" />
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="btn-addproduct mb-4">
                        <a href="<?= base_url(); ?>admin/productlist" class="btn btn-cancel me-2">Cancel</a>
                        <button type="submit" name="submit" class="btn btn-submit">Save Product</button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>