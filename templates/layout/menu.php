<div class="header-cachtop">
    <div class="header-top">
        <div class="fixwidth d-flex justify-content-between align-self-center flex-wrap">
            <div class="menu_mobi align-self-center">
                <p class="icon_menu_mobi"><i class="fas fa-bars"></i></p>
                <a href="" class="home_mobi">
                    <i class="fa fa-home" aria-hidden="true"></i>
                </a>
            </div>
            <div class="header_left_mobile align-self-center">
                <a class="header_logo" href=""><img
                        onerror="this.src='assets/images/noimage.png';"
                        src="<?= UPLOAD_PHOTO_L . $logo['photo'] ?>" /></a>
            </div>
            <div class="menu_mobi_add">
                <div class="header_left_mobile d-block text-center align-self-center">
                    <a class="header_logo" href=""><img
                            onerror="this.src='assets/images/noimage.png';"
                            src="<?= UPLOAD_PHOTO_L . $logo['photo'] ?>" /></a>
                </div>
            </div>
            <div class="menu_baophu"></div>
            <div class="menu_mobi align-self-center">
                <p class="icon_menu_mobi1 open_search"><i class="fas fa-search"></i></p>
                <p class="icon_menu_mobi1 close_search"><i class="fas fa-times"></i></p>
            </div>
            <div class="frm_timkiem frmtim1">
                <input type="text" class="input" id="keyword2345" placeholder="Tìm kiếm ..."
                    onkeypress="doEnter(event,'keyword2345');">
                <button type="submit" class="nut_tim" id="nut__tim" onclick="onSearch('keyword2345');"><i
                        class="far fa-search"></i></button>
            </div>
            <div class="diachi-top"><i class="fas fa-map-marker-alt mr-2"></i><?= $optsetting['diachi'] ?></div>
            <!-- <div class="mxh_1">
                <?php foreach ($social1 as $v) { ?>
                <a href="<?= $v['link'] ?>" class="ftmxh ml-1" target="_blank" title="<?= $v['ten' . $lang] ?>"><img
                        onerror="this.src='<?= THUMBS ?>/30x30x2/assets/images/noimage.png';"
                        src="<?= THUMBS ?>/0x30x2/<?= UPLOAD_PHOTO_L . $v['photo'] ?>" alt="<?= $v['ten' . $lang] ?>"
                        title="<?= $v['ten' . $lang] ?>" /></a>
                <?php } ?>
            </div> -->
            <select class="ngonngu2" name="ngonngu2" id="ngonngu2">
                <option value="vi" <?php if($lang == 'vi') { ?> selected <?php  } ?> class="ngonngu_item2">VI</option>
                <option value="en" <?php if($lang == 'en') { ?> selected <?php  } ?> class="ngonngu_item2">EN</option>
                <option value="china" <?php if($lang == 'china') { ?> selected <?php  } ?> class="ngonngu_item2">CN
                </option>
            </select>
        </div>
    </div>
    <div class="header">
        <div class="fixwidth d-flex justify-content-between flex-wrap align-items-center">
            <div class="header_left align-self-center">
                <a class="header_logo" href=""><img
                        onerror="this.src='<?= THUMBS ?>/0x100x1/assets/images/noimage.png';"
                        src="<?= UPLOAD_PHOTO_L . $logo['photo'] ?>" /></a>
            </div>
            <div class="header_right d-flex">
                <!-- <div class="all_phone d-flex">
                    <div class="img_phone">
                        <img style="margin-top: 10px;" src="assets/images/  " alt="">
                    </div>
                    <div class="phone d-flex flex-column">
                        <strong><?= $optsetting['hotline'] ?></strong>
                        <strong><?= $optsetting['dienthoai'] ?></strong>
                    </div>
                </div> -->
                <div class="frm_timkiem">
                    <input type="text" class="input" id="keyword2" placeholder="Tìm kiếm sản phẩm ..."
                        onkeypress="doEnter(event,'keyword2');">
                    <button type="submit" class="nut_tim" onclick="onSearch('keyword2');"><i
                            class="far fa-search"></i></button>
                </div>
                <a href="gio-hang" class="giohang">
                    <i class="fas fa-cart-plus"></i>
                    <div class="cart-text">Giỏ hàng</div>
                    <div class="count">
                        <?= count($_SESSION['cart']) ?>
                    </div>
                </a>
            </div>
            <!-- <div class="ngonngu w-25 ml-4">
                <a href="ngon-ngu?lang=vi" class="ngonngu-vi"><img src="<?= THUMBS ?>/40x25x1/assets/images/vi.jpg"
                        alt=""></a>
                <a href="ngon-ngu?lang=en" class="ngonngu-en ml-1"><img src="<?= THUMBS ?>/40x25x1/assets/images/en.jpg"
                        alt=""></a>
            </div> -->
        </div>
    </div>
</div>

<div class="header-height">
    <div id="menu_top">
        <div class="fixwidth clearfix">
            <div class="menu">
                <ul class="menu_cap_cha d-flex">
                    <li class="menulicha <?= $source == 'index' ? 'trangchu active' : '' ?>"><a href=""
                            title="<?= trangchu ?>"><?= trangchu ?></a></li>
                    <li class="menulicha <?= $com == 'gioi-thieu' ? 'trangchu active' : '' ?>"><a href="gioi-thieu"
                            title="<?= gioithieu ?>"><?= gioithieu ?></a></li>

                    <li class="menulicha <?= ($com == 'san-pham' && $tenkhongdauvi == '') ? 'trangchu active' : '' ?>"><a href="san-pham"
                            title="<?= sanpham ?>"><?= sanpham ?> <i class="fas fa-sort-down n_tb"></i></a>
                        <?php if ($splistmenu) { ?>
                        <ul class="menu_cap_con">
                            <?php foreach ($splistmenu as $c => $cat) { ?>
                            <li><a title="<?= $cat['ten' . $lang] ?>"
                                    href="<?= $cat[$sluglang] ?>"><?= $cat['ten' . $lang] ?></a>
                                <?php
                                        $spcatmenu = $d->rawQuery("select ten$lang, tenkhongdauvi, id,photo from #_product_cat where type = ? and id_list = ? and hienthi > 0 order by stt,id desc", array('san-pham', $cat['id']));
                                        if (count($spcatmenu) > 0) { ?>
                                <ul class="menu_cap_2">
                                    <?php foreach ($spcatmenu as $c1 => $cat1) {
                                                    $spitemmenu = $d->rawQuery("select ten$lang, tenkhongdauvi, id,photo from #_product_item where type = ? and id_cat = ? and hienthi > 0 order by stt,id desc", array('san-pham', $cat1['id']));
                                                ?>
                                    <li><a title="<?= $cat1['ten' . $lang] ?>"
                                            href="<?= $cat1[$sluglang] ?>"><?= $cat1['ten' . $lang] ?></a>
                                        <?php if (count($spitemmenu) > 0) { ?>
                                        <ul class="menu_cap_3">
                                            <?php foreach ($spitemmenu as $c1 => $cat2) { ?>
                                            <li><a title="<?= $cat2['ten' . $lang] ?>"
                                                    href="<?= $cat2[$sluglang] ?>"><?= $cat2['ten' . $lang] ?></a></li>
                                            <?php } ?>
                                        </ul>
                                        <?php } ?>

                                    </li>
                                    <?php } ?>
                                </ul>
                                <?php } ?>
                            </li>
                            <?php } ?>
                        </ul>
                        <?php } ?>
                    </li>
                    <?php foreach ($splistmenu1 as $l => $list) { ?>
                    <li class="menulicha <?= $tenkhongdauvi == $list['tenkhongdauvi'] ? 'trangchu active' : '' ?>"><a href="<?= $list['tenkhongdauvi'] ?>"
                            title="<?= $list['tenvi'] ?>"><?= $list['tenvi'] ?></i></a>
                    </li>
                    <?php } ?>
                    <li class="menulicha <?= $com == 'dich-vu' ? 'trangchu active' : '' ?>"><a href="dich-vu"
                            title="<?= dichvu ?>"><?= dichvu ?></a>
                    </li>
                    <li class="menulicha <?= $com == 'tin-tuc' ? 'trangchu active' : '' ?>"><a href="tin-tuc"
                            title="<?= tintuc ?>"><?= tintuc ?></a>

                    </li>
                    <li class="menulicha <?= $com == 'lien-he' ? 'trangchu active' : '' ?>"><a href="lien-he"
                            title="<?= lienhe ?>"><?= lienhe ?></a></li>
                    <!-- <li class="menulicha menuli_form" id="menuli_form_id">
                        <a class="btn_tim" title="TÌM KIẾM">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                    <li class="menulicha menuli_close">
                        <a class="btn_close" title="Hủy">
                            <i class="fas fa-times"></i>
                        </a>
                    </li> -->
                </ul>

                <div class="ngonngu w-25 ml-4">
                    <a href="ngon-ngu?lang=vi" class="ngonngu-vi"><img src="<?= THUMBS ?>/40x25x1/assets/images/vi.jpg"
                            alt=""></a>
                    <a href="ngon-ngu?lang=en" class="ngonngu-en ml-1"><img
                            src="<?= THUMBS ?>/40x25x1/assets/images/en.jpg" alt=""></a>
                </div>
                <div class="frm_timkiem frmtim">
                    <input type="text" class="input" id="keyword234" placeholder="Tìm kiếm ..."
                        onkeypress="doEnter(event,'keyword234');">
                    <button type="submit" class="nut_tim" id="nut__tim" onclick="onSearch('keyword234');"><i
                            class="far fa-search"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>