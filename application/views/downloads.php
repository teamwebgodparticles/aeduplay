<?php $this->load->view('page-title'); ?>
<section style="padding: 70px 0px 70px">
    <div class="container">
        <div class="row">
            <?php if (!empty($brochures)): ?>
                <?php foreach ($brochures as $brochure): ?>
                    <div class="col-md-3">
                        <div class="info-style2">
                            <a href="<?= base_url(); ?>assets/<?= $brochure['brochure']; ?>" target="_blank">
                                <div class="info-icon"><img src="<?= base_url(); ?>assets/img/icons/pdf.png" alt="icon"></div>
                                <h3 class="info-title"><?= $brochure['title']; ?></h3>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-12">
                    <h3 class="text-center">There is no brochure available to download at the moment. Please visit again later.</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>