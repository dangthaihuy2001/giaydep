<div class="boxfooter_container " id="background-footer">
    <div class="fixwidth">
        <div class="row">
            <div class="col-md-4">
                <!-- <a class="footer_logo" href=""><img onerror="this.src='assets/images/noimage.png';"
                        src="<?= UPLOAD_PHOTO_L . $logo['photo'] ?>" /></a> -->
                <div class="tit_ft"><?= $footer['ten' . $lang] ?></div>
                <div class="des_footer">
                    <?= htmlspecialchars_decode($footer['noidung' . $lang]) ?>
                </div>
                <!-- <div class="mt-3">
                    <?php foreach ($social1 as $v) { ?>
                    <a href="<?= $v['link'] ?>" class="ftmxh" target="_blank" title="<?= $v['ten' . $lang] ?>"><img
                            onerror="this.src='<?= THUMBS ?>/30x30x2/assets/images/noimage.png';"
                            src="<?= THUMBS ?>/0x30x2/<?= UPLOAD_PHOTO_L . $v['photo'] ?>"
                            alt="<?= $v['ten' . $lang] ?>" title="<?= $v['ten' . $lang] ?>" /></a>
                    <?php } ?>
                </div> -->
            </div>
            <div class="col-md-4">
                <div class="tit_ft">Chính sách và điều khoản</div>
                <div class="box_cs">
                    <?php foreach ($cs as $v) { ?>
                    <p>
                        <a href="<?= $v['tenkhongdauvi'] ?>">- <?= $v['ten' . $lang] ?></a>
                    </p>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="tit_ft">Fanpage</div>
                <iframe
                    src="https://www.facebook.com/plugins/page.php?href=<?= $optsetting['fanpage'] ?>&tabs=timeline&width=380&height=130&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId"
                    width="380" height="130" style="border:none;overflow:hidden" scrolling="no" frameborder="0"
                    allowfullscreen="true"
                    allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
            </div>
        </div>
    </div>
</div>
<div class="boxfooter_bottom">
    <div class="fixwidth d-flex justify-content-between flex-wrap">
        <!-- <div>2025 @ All rights reserved. Design by sotagroup.vn</div> -->
        <div>Copyright © 2025. Design by UNICORN BRAND</div>
        <div>Online: <?= $online ?> | Hôm nay: <?= $counter['today'] ?> | Tổng: <?= $counter['total'] ?></div>
    </div>
</div>

<div class="bottom-contact"><?=htmlspecialchars_decode($optsetting['toado_iframe'])?></div>