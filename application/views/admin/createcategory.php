<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>Create Category</h4>
            </div>
        </div>
        <ul class="table-top-head">
            <li>
                <div class="page-btn">
                    <a href="<?= base_url(); ?>admin/category" class="btn btn-secondary">
                        <i data-feather="arrow-left" class="me-2"></i>Back to category
                    </a>
                </div>
            </li>
            <li>
                <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header">
                    <i data-feather="chevron-up" class="feather-chevron-up"></i>
                </a>
            </li>
        </ul>
    </div>
    <div class="card">
        <div class="card-body add-product pb-0">
            <?php echo form_open_multipart('admin/createcategory'); ?>
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="mb-3 add-product">
                            <label class="form-label">Category Name<span class="text-danger">*</span></label>
                            <input type="text" class="form-control list" name="name"
                                placeholder="Enter Product name" value="" required />
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="mb-3 add-product">
                            <label class="form-label">Brand<span class="text-danger">*</span></label>
                            <select class="form-select" aria-label="Default select example" name="brand">
                                <option selected="">Open this select menu</option>
                                <option value="navshilp">Navshlip</option>
                                <option value="aeduplay">Aeduplay</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="mb-3 add-product">
                            <label class="form-label">New Category image</label>
                            <input type="file" class="form-control list" name="userfile" id="imgInp" />
                        </div>
                    </div>
                    <div class="col-lg-4 col-sm-6 col-12">
                        <div class="mb-3 add-product">
                            <div class="add-newplus">
                                <label class="form-label">Image Preview</label>
                            </div>
                            <p><img id="blah" src="<?php echo base_url(); ?>assets/img/dummy-logo.png"
                                    alt="Image Preview" style="max-width: 100%; max-height: 200px;"></p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="btn-addproduct mb-4">
                            <button type="submit" class="btn btn-submit">Save Category</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>