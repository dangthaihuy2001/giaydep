<section class="section pt-5 pb-5 line_bt">
    <div class="fixwidth">
        <div class="title">
            <span>
                Khuyến mãi hôm nay
            </span>
            <a href="san-pham">Xem tất cả <i class="far fa-arrow-right"></i></a>
        </div>
        <div class="grid_product">
            <?php foreach ($sanpham_km as $key => $value) { ?>
            <div class="item_product">
                <a href="<?= $value['tenkhongdauvi'] ?>" class="img_product">
                    <div class="km <?= ($value['giamoi'] || $value['giakm']) ? '' : 'd-none' ?>">
                        - <?= $value['giakm'] ?><i class="fas fa-percentage"></i>
                    </div>
                    <img onerror="this.src='/assets/images/noimage.png';"
                        src="<?= UPLOAD_PRODUCT_L . $value['photo'] ?>" alt="<?= $value['ten' . $lang] ?>" />
                </a>
                <div class="content_product">
                    <a href="<?= $value['tenkhongdauvi'] ?>" class="product_ten">
                        <?= $value['ten' . $lang] ?>
                    </a>
                    <div class="price_product">
                        <div class="price">
                            <?=$func->format_money(($value['giamoi'] ? $value['giamoi'] : $value['gia']))?>
                        </div>
                        <div class="price_old <?= ($value['giamoi'] ? '' : 'd-none') ?>">
                            <?=$func->format_money(($value['giamoi'] ? $value['gia'] : ''))?>
                        </div>
                    </div>
                    <div class="buynow">
                        <a href="<?= $value['tenkhongdauvi'] ?>">Xem thêm</a>
                        <a data-toggle="modal" class="addcart" data-action="addnow" data-id="<?=$value['id']?>"
                            data-name="<?=$value['tenvi']?>" data-gia="<?=$func->format_money($value['gia'])?>"
                            href="#popup-detail">Mua ngay</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="section pt-5 pb-5">
    <div class="fixwidth">
        <div class="title">
            <span>
                Sản phẩm bán chạy
            </span>
            <a href="san-pham">Xem tất cả <i class="far fa-arrow-right"></i></a>
        </div>
        <div class="grid_product">
            <?php foreach ($sanpham_nb as $key => $value) { ?>
            <div class="item_product">
                <a href="<?= $value['tenkhongdauvi'] ?>" class="img_product">
                    <div class="km <?= ($value['giamoi'] || $value['giakm']) ? '' : 'd-none' ?>">
                        - <?= $value['giakm'] ?><i class="fas fa-percentage"></i>
                    </div>
                    <img onerror="this.src='/assets/images/noimage.png';"
                        src="<?= UPLOAD_PRODUCT_L . $value['photo'] ?>" alt="<?= $value['ten' . $lang] ?>" />
                </a>
                <div class="content_product">
                    <a href="<?= $value['tenkhongdauvi'] ?>" class="product_ten">
                        <?= $value['ten' . $lang] ?>
                    </a>
                    <div class="price_product">
                        <div class="price">
                            <?=$func->format_money(($value['giamoi'] ? $value['giamoi'] : $value['gia']))?>
                        </div>
                        <div class="price_old <?= ($value['giamoi'] ? '' : 'd-none') ?>">
                            <?=$func->format_money(($value['giamoi'] ? $value['gia'] : ''))?>
                        </div>
                    </div>
                    <div class="buynow">
                        <a href="<?= $value['tenkhongdauvi'] ?>">Xem thêm</a>
                        <a data-toggle="modal" class="addcart" data-action="addnow" data-id="<?=$value['id']?>"
                            data-name="<?=$value['tenvi']?>" data-gia="<?=$func->format_money($value['gia'])?>"
                            href="#popup-detail">Mua ngay</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="section section_banner">
    <div class="row p2">
        <div class="col-md-6 px-2">
            <img onerror="this.src='/assets/images/noimage.png';" src="<?= UPLOAD_PHOTO_L . $banner1['photo'] ?>" alt=""
                class="w-100">
        </div>
        <div class="col-md-6 px-2">
            <img onerror="this.src='/assets/images/noimage.png';" src="<?= UPLOAD_PHOTO_L . $banner2['photo'] ?>" alt=""
                class="w-100">
        </div>
    </div>
</section>

<section class="section pt-5">
    <?php foreach ($sanphamlist_nb as $keyl => $valuel) { ?>
    <?php $sanpham = $d->rawQuery("select ten$lang, tenkhongdauvi, mota$lang, ngaytao,photo, id, gia, giamoi, giakm from #_product where id_list = ? and hienthi>0 and type='san-pham' order by stt,id desc", array($valuel['id'])); ?>
    <div class="fixwidth <?= ($key) ? '' : '' ?> pb-5">
        <div class="title">
            <span>
                <?= $valuel['ten' . $lang] ?>
            </span>
            <a href="<?= $valuel['tenkhongdauvi'] ?>">Xem tất cả <i class="far fa-arrow-right"></i></a>
        </div>
        <div class="grid_product">
            <?php foreach ($sanpham as $key => $value) { ?>
            <div class="item_product">
                <a href="<?= $value['tenkhongdauvi'] ?>" class="img_product">
                    <div class="km <?= ($value['giamoi'] || $value['giakm']) ? '' : 'd-none' ?>">
                        - <?= $value['giakm'] ?><i class="fas fa-percentage"></i>
                    </div>
                    <img onerror="this.src='/assets/images/noimage.png';"
                        src="<?= UPLOAD_PRODUCT_L . $value['photo'] ?>" alt="<?= $value['ten' . $lang] ?>" />
                </a>
                <div class="content_product">
                    <a href="<?= $value['tenkhongdauvi'] ?>" class="product_ten">
                        <?= $value['ten' . $lang] ?>
                    </a>
                    <div class="price_product">
                        <div class="price">
                            <?=$func->format_money(($value['giamoi'] ? $value['giamoi'] : $value['gia']))?>
                        </div>
                        <div class="price_old <?= ($value['giamoi'] ? '' : 'd-none') ?>">
                            <?=$func->format_money(($value['giamoi'] ? $value['gia'] : ''))?>
                        </div>
                    </div>
                    <div class="buynow">
                        <a href="<?= $value['tenkhongdauvi'] ?>">Xem thêm</a>
                        <a data-toggle="modal" class="addcart" data-action="addnow" data-id="<?=$value['id']?>"
                            data-name="<?=$value['tenvi']?>" data-gia="<?=$func->format_money($value['gia'])?>"
                            href="#popup-detail">Mua ngay</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
</section>

<section class="section section_news pt-5 pb-5 bg">
    <div class="fixwidth">
        <div class="title">
            <span>
                Tin tức mới nhất
            </span>
            <a href="tin-tuc">Xem tất cả <i class="far fa-arrow-right"></i></a>
        </div>
        <div class="owl-carousel owl-theme owl-news">
            <?php foreach ($tintuc as $key => $value) { ?>
            <div class="tintuc_item">
                <a class="scale-img tintuc_img" href="<?= $value['tenkhongdauvi'] ?>">
                    <img onerror="this.src='<?= THUMBS ?>/400x250x1/assets/images/noimage.png';"
                        src="<?= UPLOAD_NEWS_L . $value['photo'] ?>" alt="<?= $value['ten' . $lang] ?>" />
                </a>
                <div class="tintuc_content">
                    <a href="<?= $value['tenkhongdauvi'] ?>" class="tintuc_ten">
                        <?= $value['ten' . $lang] ?>
                    </a>
                    <div class="tintuc_mota">
                        <?= $value['mota' . $lang] ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="section section_album pt-5 pb-5">
    <div class="fixwidth">
        <div class="container_album">
            <?php foreach ($album as $key => $value) {
            ?>
            <div class="a<?= $key+1 ?> album_item" data-fancybox="gallery"
                data-src="<?= UPLOAD_PHOTO_L . $value['photo'] ?>"> <img
                    onerror="this.src='/assets/images/noimage.png';" src="<?= UPLOAD_PHOTO_L . $value['photo'] ?>"
                    alt="<?= $value['ten' . $lang] ?>" /></div>
            <?php } ?>
            <div class="a7 album_social">
                <h4 class="tt_album mt-3">
                    Theo dõi Các kênh Social của chúng tôi:
                </h4>
                <div class="mt-3 mb3 d-flex justify-content-center">
                    <?php foreach ($social1 as $v) { ?>
                    <a href="<?= $v['link'] ?>" class="ftmxh mx-2" target="_blank" title="<?= $v['ten' . $lang] ?>"><img
                            onerror="this.src='<?= THUMBS ?>/30x30x2/assets/images/noimage.png';"
                            src="<?= UPLOAD_PHOTO_L . $v['photo'] ?>" alt="<?= $v['ten' . $lang] ?>"
                            title="<?= $v['ten' . $lang] ?>" /></a>
                    <?php } ?>
                </div>
                <a href="lien-he" class="lienhengay">
                    Liên hệ ngay
                </a>
            </div>
        </div>

    </div>
</section>

<!-- <section class="section pt-5 pb-5">
    <div class="fixwidth">
        <div class="title">
            <span>
                Đối tác
            </span>
        </div>
        <div class="row">
            <div class="col-md-6">

            </div>
            <div class="col-md-6">

            </div>
        </div>
    </div>
</section> -->

<!-- <div class="wrap_product">
    <div class="wrap_product_index" style="padding-top: 0;">
        <div class="fixwidth">
            <?php foreach ($danhmucnb_list2 as $key => $v) { ?>
                <div class="name_sp_1"><span><?= $v['ten' . $lang] ?></span></div>
                <div class="sp_cap1_all">
                    <div class="owl-carousel owl-theme auto_dcategory">
                        <?php $sanpham = $d->rawQuery("select ten$lang, tenkhongdauvi, mota$lang, ngaytao,photo, id,gia from #_product where id_list = ? and hienthi>0 and type='san-pham' order by stt,id desc", array($v['id'])); ?>
                        <?php foreach ($sanpham as $key => $value) { ?>
                            <div class="boxproduct_item sp_cap1">
                                <a class="boxproduct_img" href="<?= $value['tenkhongdauvi'] ?>">
                                    <span>
                                    <img onerror="this.src='/assets/images/noimage.png';" src="<?= UPLOAD_PRODUCT_L . $value['photo'] ?>" alt="<?= $value['ten' . $lang] ?>" />
                                    </span>
                                </a>
                                <div class="boxproduct_info">
                                    <div class="boxproduct_name">
                                        <a href="<?= $value['tenkhongdauvi'] ?>" title="<?= $v['ten' . $lang] ?>"><?= $v['ten' . $lang] ?> </a>
                                        <div class="boxproduct_price">Giá:
                                            <span><?= $func->format_money($value['gia']) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div> -->


<!-- <div class="wrap_bottom" id="background-tuvan">
    <div class="fixwidth">
        <div class="tit_dknt">
            <p>Đăng ký nhận tin</p>
            <span>Đăng ký thông tin để nhận được sự trợ giúp của chúng tôi</span>
        </div>
        <form class="form-contact frm_index validation-contact" novalidate method="post" action="" enctype="multipart/form-data" style="width: 100%;">
            <div class="row">
                <div class="input-contact col-sm-6">
                    <input type="text" class="form-control" id="ten" name="name-newsletter" placeholder="Họ tên" required />
                    <div class="invalid-feedback">Vui lòng nhập họ và tên</div>
                </div>
                <div class="input-contact col-sm-6">
                    <input type="number" class="form-control" id="dienthoai" name="phone-newsletter" placeholder="Số điện thoại" required />
                    <div class="invalid-feedback">Vui lòng nhập số điện thoại</div>
                </div>
            </div>
            <div class="row">
                <div class="input-contact col-sm-6">
                    <input type="text" class="form-control" id="diachi" name="diachi-newsletter" placeholder="Địa chỉ" required />
                    <div class="invalid-feedback">Vui lòng nhập địa chỉ</div>
                </div>
                <div class="input-contact col-sm-6">
                    <input type="email" class="form-control" id="email" name="email-newsletter" placeholder="Email" required />
                    <div class="invalid-feedback">Vui lòng nhập địa chỉ email</div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="input-contact">
                        <textarea class="form-control" id="noidung" name="noidung-newsletter" placeholder="Nội dung" required></textarea>
                        <div class="invalid-feedback">Vui lòng nhập nội dung</div>
                    </div>
                </div>
                <div class="col-md-4">
                     <input type="submit" class="btn btn-primary frm_index_btn" name="submit-newsletter" value="Gửi" disabled />
                </div>
            </div>
            <input type="hidden" name="recaptcha_response_newsletter" id="recaptchaResponseContact">
        </form>
    </div>
</div>
<div class="wrap_bottom" style="padding: 0;">
    <div>
        <div class="d-flex justify-content-between flex-wrap">
            <div class="left_bottom">
                <div class="from_left_bottom">
                    <div class="title_bottom">THÔNG TIN ĐỐI TÁC</div>
                    <div class="slider slider-nav">
                        <?php foreach ($kh as $k => $v) { ?>
                            <div>
                                <div class="item_kh_img">
                                    <img onerror="this.src='<?= THUMBS ?>/195x195x1/assets/images/noimage.png';" src="<?= THUMBS ?>/195x195x1/<?= UPLOAD_NEWS_L . $v['photo'] ?>" alt="<?= $v['ten' . $lang] ?>">
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="slider slider-for">
                        <?php foreach ($kh as $k => $v) { ?>
                            <div>
                                <div class="item_kh_info">
                                    <div class="mota_kh"><?= $v['mota' . $lang] ?></div>
                                    <i class="fas fa-quote-left"></i>
                                    <div class="name_kh"><?= $v['ten' . $lang] ?></div>
                                    <div class="diachi_kh"><?= $v['diachi'] ?></div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="right_bottom">
                <div class="from_left_bottom" style="width: 90%;">
                    <div class="title_bottom">VIDEO GIỚI THIỆU</div>
                    <div class="owl-carousel owl-theme auto_video">
                        <?php foreach ($video as $k => $v) { ?>
                            <a data-fancybox="video" class="tailvideo_item_owl" data-src="<?= $v['video'] ?>" data-name="<?= $v['ten' . $lang] ?>" title="<?= $v['ten' . $lang] ?>" style="background:url(https://img.youtube.com/vi/<?= $func->getYoutube($v['video']) ?>/hqdefault.jpg) no-repeat center; background-size:cover;">
                            </a>
                        <?php } ?>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->