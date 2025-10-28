
<div class="container-fluid">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xl-12 col-md-12 col-sm-12 col-12 slide-container p-0">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <?php
                        $postData = $db->getData("tbl_slide", "*", "status=1", "od", "0", "6");
                        if ($postData != '0') {
                            foreach ($postData as $row) {
                        ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo $BASE_URL; ?>admin/img/<?php echo $row[2] ?>" alt="">
                                </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                    <div class="swiper-button-next"><i class="fa-solid fa-caret-right"></i></div>
                    <div class="swiper-button-prev"><i class="fa-solid fa-caret-left"></i></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
    <script>
        //Slide Container
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            centeredSlides: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    </script>