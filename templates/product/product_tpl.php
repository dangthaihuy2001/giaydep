<div class="title"><?=(@$title_cat!='')?$title_cat:@$title_crumb?></div>
<div class="content-main w-clear">
    <?php if(isset($product) && count($product) > 0){?>
    <div class="grid_product">
        <?php foreach ($product as $key => $value) { ?>
        <div class="item_product">
            <a href="<?= $value['tenkhongdauvi'] ?>" class="img_product">
                <div class="km <?= ($value['giamoi'] || $value['giakm']) ? '' : 'd-none' ?>">
                    - <?= $value['giakm'] ?><i class="fas fa-percentage"></i>
                </div>
                <img onerror="this.src='/assets/images/noimage.png';" src="<?= UPLOAD_PRODUCT_L . $value['photo'] ?>"
                    alt="<?= $value['ten' . $lang] ?>" />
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
    <?php }else{?>
    <div class="alert alert-warning" role="alert">
        <strong><?=khongtimthayketqua?></strong>
    </div>
    <?php }?>
    <div class="clear"></div>
    <div class="pagination-home"><?=(isset($paging) && $paging != '') ? $paging : ''?></div>
</div>
<?php if($noidung_page!=''){?>
<div class="noidung_page_product">
    <div class="meta-toc">
        <div class="box-readmore">
            <ul class="toc-list" data-toc="article" data-toc-headings="h1, h2, h3"></ul>
        </div>
    </div>
    <div id="toc-content"><?=htmlspecialchars_decode($noidung_page)?></div>
</div>
<?php }?>