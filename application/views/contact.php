<?php $this->load->view('page-title'); ?>
<section class="bg-smoke" style="padding: 70px 0px 0px">
    <div class="container">
        <div class="row">
            <div class="col-md-4 d-flex">
                <div class="info-style2 flex-fill">
                    <div class="info-icon"><img src="<?= base_url(); ?>assets/img/icons/phone.png" alt="icon"></div>
                    <h3 class="info-title">Phone No</h3>
                    <p class="info-text"><a href="tel:+91 95001 14932" class="text-inherit">+91 95001 14932 | +91 98412
                            33596</a></p>
                    <p class="info-text"><a href="tel:+91 98418 39582" class="text-inherit">+91 98418 39582 | +91 72003
                            15910 </a></p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="info-style2 flex-fill">
                    <div class="info-icon"><img src="<?= base_url(); ?>assets/img/icons/location.png" alt="icon"></div>
                    <h3 class="info-title">Address</h3>
                    <p class="info-text"><a href="https://maps.app.goo.gl/CQQzknJ14ZukZFXAA" target="_blank"
                            class="text-inherit">Navshilp, No 20, Old No 1, Wall Tax Rd, near Kondithope, opposite Tansi
                            Godown, Chennai, Tamil Nadu-600001</a>
                    </p>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="info-style2 flex-fill">
                    <div class="info-icon"><img src="<?= base_url(); ?>assets/img/icons/mail.png" alt="icon"></div>
                    <h3 class="info-title">Email Address</h3>
                    <p class="info-text"><a href="mailto:navshilpboards@gmail.com"
                            class="text-inherit">navshilpboards@gmail.com</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="vs-wave-shape style2 bg-smoke">
    <svg viewBox="0 0 1920 195" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path class="wave-path" fill-rule="evenodd" clip-rule="evenodd"
            d="M1920 295V202.758C1906.48 131.342 1843.63 77.168 1768.34 77.168C1739.37 77.168 1711.54 85.1814 1687.4 100.128C1650.68 38.4074 1584.56 0 1511.11 0C1412.1 0 1329.2 70.2842 1309.68 163.577C1294.03 136.928 1265.08 119 1232 119C1215.11 119 1198.88 123.673 1184.8 132.389C1163.39 96.397 1124.83 74 1082 74C1022.17 74 972.422 118.018 963.444 175.369C947.459 160.855 926.246 152 903 152C886.11 152 869.88 156.673 855.803 165.389C834.387 129.397 795.832 107 753 107C710.158 107 672.487 129.569 651.251 163.442C635.542 150.075 615.199 142 593 142C576.11 142 559.88 146.673 545.803 155.389C524.387 119.397 485.832 97 443 97C400.012 97 362.23 119.723 341.034 153.789C324.552 132.631 298.841 119 270 119C253.11 119 236.88 123.673 222.803 132.389C201.387 96.397 162.832 74 120 74C53.8333 74 0.000244141 127.833 0.000244141 194C0.000244141 194.41 0.000244141 194.835 0.0152435 195.245L0.000244141 195.248V295H1920Z" />
    </svg>
</div>


<section class="" style="padding: 0px 0px 70px">
    <div class="container">
        <div class="row gx-60 justify-content-center">
            <div class="col-xxl-6 col-xl-6 col-md-6 align-self-center">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3885.984747560553!2d80.27261217626018!3d13.100152712044393!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a526f56faaaaaab%3A0x97ab9531864fa83c!2sNAVSHILP%20-%20School%20Boards%20%26%20Educational%20Toys!5e0!3m2!1sen!2sin!4v1719569410882!5m2!1sen!2sin"
                    width="100%" height="600px" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-xxl-6 col-xl-6 col-md-6 align-self-center" style="padding: 50px 20px">
                <div class="title-area">
                    <span class="sec-subtitle text-center">Have Any questions?</span>
                    <h2 class="sec-title text-center">Feel Free to Contact!</h2>
                </div>

                <?php echo form_open_multipart('welcome/contact'); ?>
                <div class="row justify-content-between">
                    <div class="col-md-6 form-group">
                        <label>First Name <span class="required">*</span></label>
                        <input name="fname" id="firstname" type="text" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Last Name</label>
                        <input name="lname" id="lastname" type="text">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Email Address <span class="required">*</span></label>
                        <input name="email" id="email" type="email" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Phone Number <span class="required">*</span></label>
                        <input name="number" id="number" type="text" required>
                    </div>
                    <div class="col-12 form-group">
                        <label>Message</label>
                        <textarea name="message" id="message" cols="30" rows="10"
                            placeholder="Type your message"></textarea>
                    </div>
                    <div class="col-auto form-group">
                        <button class="vs-btn" type="submit">Send Message</button>
                    </div>
                    <p class="form-messages"></p>
                </div>
                </form>
            </div>
        </div>
    </div>
</section>