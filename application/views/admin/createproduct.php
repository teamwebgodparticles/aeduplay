<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>Create Product</h4>
            </div>
        </div>
        <ul class="table-top-head">
            <li>
                <div class="page-btn">
                    <a href="<?= base_url(); ?>admin/productlist"><i data-feather="arrow-left" class="me-2"></i>Back
                        to Product</a>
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
            <?php echo form_open_multipart('admin/createproduct'); ?>
            <div class="row">
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Category Name<span class="text-danger">*</span></label>
                        <select class="form-select" aria-label="Default select example" name="category_id">
                            <option selected="">Open this select menu</option>
                            <?php foreach ($category as $category): ?>
                                <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Product Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control list" name="product_name"
                            placeholder="Enter Product name" value="" required />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Product image</label>
                        <input type="file" class="form-control list" name="userfile" value="" id="imgInp" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">SKU<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="sku" placeholder="Enter SKU" value="" required />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Specification</label>
                        <textarea class="form-control h-100" name="specification" rows="1"
                            placeholder="Enter Specification"></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Description<span class="text-danger">*</span></label>
                        <textarea class="form-control h-100" name="description" rows="5" placeholder="Enter Description"
                            required></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <label class="form-label">Features</label>
                        <textarea class="form-control h-100" name="features" rows="5"
                            placeholder="Enter Features"></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Color</label>
                        </div>
                        <input type="text" class="form-control list" name="color" placeholder="Enter color" value="" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Material</label>
                        </div>
                        <input type="text" class="form-control list" name="material" placeholder="Enter Material"
                            value="" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Type</label>
                        </div>
                        <input type="text" class="form-control list" name="type" placeholder="Enter Type" value="" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Size</label>
                        </div>
                        <input type="text" class="form-control list" name="sizes" placeholder="Enter size" value="" />
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="mb-3 add-product">
                        <div class="add-newplus">
                            <label class="form-label">Image Preview</label>
                        </div>
                        <p><img id="blah" src="<?php echo base_url(); ?>assets/img/dummy-logo.png" alt="Image Preview"
                                style="max-width: 100%; max-height: 200px;"></p>

                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="btn-addproduct mb-4">
                        <a href="<?= base_url(); ?>admin/productlist" class="btn btn-cancel me-2">Cancel</a>
                        <button type="submit" class="btn btn-submit">Save Product</button>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>