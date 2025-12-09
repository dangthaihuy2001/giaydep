<div class="title"><?=(@$title_cat!='')?$title_cat:@$title_crumb?></div>

<div class="content-main w-clear">
    <?php if(count($news)>0) {?>
    <div class="loadkhung_product1">
        <?php foreach ($news as $key => $value) { ?>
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
    <div class="clear"></div>
    <div class="pagination-home"><?=(isset($paging) && $paging != '') ? $paging : ''?></div>
    <?php } else { ?>
    <div class="alert alert-warning" role="alert">
        <strong><?=khongtimthayketqua?></strong>
    </div>
    <?php } ?>
</div>
<?php if($noidung_page!=''){?>
<div class="noidung_page">
    <div class="meta-toc">
        <div class="box-readmore">
            <ul class="toc-list" data-toc="article" data-toc-headings="h1, h2, h3"></ul>
        </div>
    </div>
    <div id="toc-content"><?=htmlspecialchars_decode($noidung_page)?></div>
</div>
<?php }?>