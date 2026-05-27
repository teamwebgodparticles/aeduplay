<?php $this->load->view('page-title'); ?>
<div class="space">
    <div class="container">
        <div class="row gy-gx filter-active">
            <?php foreach ($gallery as $gallery): ?>
                <div class="col-sm-6 col-lg-6 filter-item">
                    <div class="gallery-style1 layout2">
                        <div class="img mega-hover">
                            <img src="<?= base_url(); ?>assets/img/gallery/<?= $gallery['image']; ?>" alt="gallery" />
                            <a href="<?= base_url(); ?>assets/img/gallery/<?= $gallery['image']; ?>"
                                class="gallery-btn popup-image"><i class="fal fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php $this->load->view('cta'); ?>