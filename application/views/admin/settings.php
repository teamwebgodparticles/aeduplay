<div class="content">
    <div class="page-header">
        <div class="row">
            <div class="col">
                <h3 class="page-title">Company Details</h3>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-10 d-flex">
            <div class="card flex-fill">
                <div class="card-header">
                    <h5 class="card-title">Update Details</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo base_url('admin/update'); ?>" method="post" enctype="multipart/form-data">
                        <?php foreach ($company_data as $item): ?>
                            <?php if ($item->content_type == 'Image' && strtolower($item->heading) == 'logo'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Existing Logo</label>
                                    <div class="col-lg-9">
                                        <img src="<?= base_url(); ?><?php echo $item->content; ?>" alt="logo"
                                            style="max-width: 100%; max-height: 200px;">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">New Logo</label>
                                    <div class="col-lg-9">
                                        <input type="file" class="form-control list" name="logo" id="imgInp" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">New Logo Preview</label>
                                    <div class="col-lg-9">
                                        <p>
                                            <img id="blah" src="<?= base_url(); ?>assets/img/dummy-logo.png" alt="Image Preview"
                                                style="max-width: 100%; max-height: 200px;">
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (strtolower($item->heading) == 'phone'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Phone Number</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" value="<?php echo $item->content; ?>"
                                            name="phone">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (strtolower($item->heading) == 'landline'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Office Number</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" value="<?php echo $item->content; ?>"
                                            name="landline">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (strtolower($item->heading) == 'email'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Email Id</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" value="<?php echo $item->content; ?>"
                                            name="email">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (strtolower($item->heading) == 'address'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Address</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" value="<?php echo $item->content; ?>"
                                            name="address">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (strtolower($item->heading) == 'facebook'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Facebook</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" value="<?php echo $item->content; ?>"
                                            name="facebook">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (strtolower($item->heading) == 'instagram'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Instagram</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" value="<?php echo $item->content; ?>"
                                            name="instagram">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (strtolower($item->heading) == 'youtube'): ?>
                                <div class="row mb-3">
                                    <label class="col-lg-3 col-form-label">Youtube</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" value="<?php echo $item->content; ?>"
                                            name="youtube">
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>