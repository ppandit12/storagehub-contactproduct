<?php
defined('ABSPATH') || exit;

global $product;

$product_id = $product->get_id();
$gallery_ids = $product->get_gallery_image_ids();
$featured_id = $product->get_image_id();

// Optional product video (ACF or custom field)
$product_video = get_post_meta($product_id, '_product_video', true);

$video_url = get_post_meta(get_the_ID(), '_product_video_url', true);
$gallery_ids = $product->get_gallery_image_ids();

?>

<style>
    /* Related Products Styling */
    .related-section {
        padding: 60px 0;
        color: #fff;
        background: #000;
    }

    .related-section h2 {
        font-size: 28px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 40px;
        text-transform: uppercase;
    }

    .slider-container {
        width: 100%;
        overflow: hidden;
        padding: 20px 0;
    }

    .slider-track {
        display: flex;
        overflow-x: auto;
        gap: 20px;
        padding: 10px 20px;
        scrollbar-width: none;
        /* Firefox */
        -ms-overflow-style: none;
        /* IE and Edge */
    }

    .slider-track::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari and Opera */
    }

    .related-section .card {
        flex: 0 0 280px;
        /* Fixed width for consistent sizes */
        background: #111;
        border: 2px solid #2a2a2a;
        border-radius: 12px;
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
        position: relative;
    }

    .related-section .card:hover {
        border-color: #ff3e3e;
        background: #0a0a0a;
        transform: translateY(-5px);
    }

    .related-section .card img {
        width: 100%;
        height: 200px;
        object-fit: contain;
        background: #1a1a1a;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .related-section .card h4 {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
        height: 40px;
        overflow: hidden;
        color: #fff;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .related-section .card .gap {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .related-section .card .gap .woocommerce-Price-amount {
        color: #fff;
        font-weight: 700;
        font-size: 16px;
    }

    .related-section .card .gap .woocommerce-Price-currencySymbol {
        color: #fff;
    }

    .related-section .card .gap del .woocommerce-Price-amount,
    .related-section .card .gap del .woocommerce-Price-currencySymbol {
        color: #FFD900 !important;
        font-weight: 400 !important;
    }

    .related-section .card .gap del {
        color: #fff !important;
        text-decoration: none !important;
        position: relative;
        display: inline-block;
    }

    .related-section .card .gap del::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 0;
        width: 100%;
        height: 2.5px;
        background-color: red;
        transform: translateY(-50%);
    }

    .related-section .card .buy-now-btn {
        width: 100%;
        padding: 10px;
        background: transparent;
        border: 1px solid #ff3e3e;
        color: #fff;
        border-radius: 4px;
        cursor: pointer;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        transition: all 0.3s ease;
    }

    .related-section .card .buy-now-btn:hover {
        background: #ff3e3e;
    }

    .related-section .card .wishlist-heart {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 5;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .related-section .card .badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #ff3e3e;
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
        z-index: 5;
    }

    /* Mobile responsive */
    @media (max-width: 768px) {
        .related-section .card {
            flex: 0 0 220px;
        }
    }

    .slide-video iframe {
        width: 100%;
        height: 450px;
        border-radius: 6px;
    }

    .video-thumb {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #000;
        width: 80px;
        height: 80px;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
    }

    .video-icon {
        font-size: 20px;
    }

    #pin {
        width: 245px;
        height: 35px;
        border-radius: 15px;
        border: 1px solid #FFF;
        outline: none;
        margin-bottom: 15px;
        background: transparent;
        padding-left: 10px;
        padding-right: 10px;
        color: #FFF;
    }

    .pin-button {
        background: #ff3e3e;
        color: #FFF;
        height: 48px;
        padding: 0px 25px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .pin-button:hover {
        background: #e60000;
        box-shadow: 0 4px 15px rgba(255, 62, 62, 0.3);
    }

    #pin-result {
        margin-bottom: 15px;
    }

    #pin {
        flex: 1;
        height: 48px;
        border-radius: 8px;
        border: 1px solid #333;
        outline: none;
        background: #111;
        padding: 0 15px;
        color: #FFF;
        transition: all 0.3s ease;
    }

    #pin:focus {
        border-color: #ff3e3e;
    }

    .pincode {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        max-width: 400px;
    }

    /* Variation Selects - Senior Dev Style */
    .variations select {
        width: 100% !important;
        height: 48px !important;
        background-color: #111 !important;
        border: 1px solid #333 !important;
        border-radius: 8px !important;
        color: #fff !important;
        padding: 0 15px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='white' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 15px center !important;
        background-size: 12px !important;
        cursor: pointer !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        outline: none !important;
    }

    .variations select:hover {
        border-color: #ff3e3e !important;
        background-color: #1a1a1a !important;
    }

    .variations select:focus {
        border-color: #ff3e3e !important;
        box-shadow: 0 0 0 2px rgba(255, 62, 62, 0.2) !important;
    }

    table.variations {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 15px;
    }

    table.variations td.label {
        width: 100px;
        vertical-align: middle;
    }

    table.variations label {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #888;
        font-weight: 600;
    }

    /* Price Section Styling */
    .price-section {
        margin-bottom: 25px;
        display: flex;
        align-items: baseline;
        gap: 15px;
    }

    .price-section .woocommerce-Price-amount {
        font-size: 32px;
        font-weight: 700;
        color: #fff;
        line-height: 1;
    }

    .price-section del {
        color: #fff !important;
        text-decoration: none !important;
        position: relative;
        display: inline-block;
        opacity: 0.9;
    }

    .price-section del::after {
        content: "";
        position: absolute;
        top: 55%;
        left: 0;
        width: 100%;
        height: 2.5px;
        background-color: red;
        transform: translateY(-50%);
    }

    .price-section del .woocommerce-Price-amount,
    .price-section del .woocommerce-Price-currencySymbol {
        color: #FFD900 !important;
        font-size: 20px;
        font-weight: 400;
    }

    .price-section ins {
        text-decoration: none !important;
        background: transparent !important;
    }

    .price-section ins,
    .variation-price-stock ins,
    .related-section ins {
        text-decoration: none !important;
        background: transparent !important;
    }

    .woocommerce-variation-price .woocommerce-Price-amount {
        font-size: 32px;
        font-weight: 700;
        color: #fff;
    }

    .woocommerce-variation-price del {
        text-decoration: none !important;
        color: #fff !important;
        position: relative;
        display: inline-block;
        font-size: 20px;
        opacity: 0.9;
    }

    .woocommerce-variation-price del .woocommerce-Price-amount,
    .woocommerce-variation-price del .woocommerce-Price-currencySymbol {
        color: #FFD900 !important;
        font-weight: 400;
    }

    .woocommerce-variation-price del::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 0;
        width: 100%;
        height: 2.5px;
        background-color: red;
        transform: translateY(-50%);
    }

    .variations_button {
        display: flex;
        width: 100%;
        gap: 1rem;
        align-items: center;
    }

    .input-text {
        height: 35px;
        border-radius: 8px;
        border: none;
        outline: none;
        padding: 0px 10px;
    }

    .single_variation .woocommerce-variation-price {
        display: none !important;
    }

    table.variations tr:nth-child(odd) td {
        background-color: #535353 !important;
        color: #FFF !important;
        font-weight: 600;
    }

    table.variations tr:nth-child(even) td {
        background-color: #000000 !important;
        color: #FFF !important;
        font-weight: 600;
    }

    .single_variation {
        margin-bottom: 20px;
    }

    .product-tags {
        margin-top: 20px;
    }

    /* Tabs Styling */
    .desc-tabs {
        display: flex;
        gap: 30px;
        margin-bottom: 0;
        justify-content: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .tab-btn {
        cursor: pointer;
        font-weight: 600;
        color: #fff;
        padding: 10px 0 15px;
        position: relative;
        opacity: 0.7;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .tab-btn.active {
        opacity: 1;
    }

    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        height: 2px;
        background: #ff3e3e;
    }

    .tab-content {
        display: none;
        padding-top: 30px;
    }

    .tab-content.active {
        display: block;
    }

    /* Additional Information Table - Custom Zebra Style */
    #additional table.shop_attributes {
        width: 100% !important;
        border-collapse: collapse !important;
        background-color: #000000 !important;
        border: none !important;
        margin: 0 !important;
    }

    #additional table.shop_attributes tr {
        border: none !important;
    }

    /* Odd Rows */
    #additional table.shop_attributes tr:nth-child(odd) th,
    #additional table.shop_attributes tr:nth-child(odd) td {
        background-color: #535353 !important;
        color: #fff !important;
        border: none !important;
    }

    /* Even Rows */
    #additional table.shop_attributes tr:nth-child(even) th,
    #additional table.shop_attributes tr:nth-child(even) td {
        background-color: #000000 !important;
        color: #fff !important;
        border: none !important;
    }

    #additional table.shop_attributes th,
    #additional table.shop_attributes td {
        padding: 12px 20px !important;
        text-align: left !important;
    }

    #additional .shop_attributes th {
        width: 35%;
        text-align: left;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
    }

    #additional .shop_attributes td {
        font-weight: 500;
    }

    #additional .shop_attributes p {
        margin: 0;
    }

    .custom-additional-info {
        margin-top: 10px;
    }

    .custom-additional-info p {
        margin: 0 !important;
        padding: 12px 20px !important;
        color: #fff !important;
    }

    .custom-additional-info p:nth-child(odd) {
        background-color: #535353 !important;
    }

    .custom-additional-info p:nth-child(even) {
        background-color: #000000 !important;
    }

    .product-desc-section .divider {
        display: none;
    }
    
    .product-stock{
        margin-bottom: 20px;
    }
    .in-stock{
       color: #22b965;
       font-weight: 500;
    }
    .out-stock{
        color: #f74949;
        font-weight: 500;
    }

    /* Fix for images with captions moving outside */
    .wp-caption {
        max-width: 100% !important;
        height: auto !important;
        background: #111;
        border: 1px solid #333;
        padding: 5px;
        text-align: center;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .wp-caption img {
        max-width: 100% !important;
        height: auto !important;
        display: block;
        margin: 0 auto;
    }
    .wp-caption-text {
        color: #888;
        font-size: 14px;
        padding: 10px 0 5px;
        margin: 0;
    }
    
    /* Block editor caption fix */
    .wp-block-image {
        max-width: 100% !important;
        margin-bottom: 20px;
    }
    .wp-block-image img {
        max-width: 100% !important;
        height: auto !important;
    }
    .wp-block-image figcaption {
        color: #888;
        font-size: 14px;
        text-align: center;
        padding: 10px 0;
    }
</style>

<section class="product-section">
    <div class="product-d">
        <section class="product-page">
            <div class="main-container">

                <!-- PRODUCT GALLERY -->
                <div class="product-gallery">

                    <div class="main-image-border">
                        <div class="main-slider">

                            <?php foreach ($gallery_ids as $img_id): ?>
                                <?php echo wp_get_attachment_image($img_id, 'large', false, ['class' => 'slide-img']); ?>
                            <?php endforeach; ?>

                        </div>
                    </div>

                    <?php if (!empty($gallery_ids)): ?>
                        <div class="thumbnail-row">
                            <?php foreach ($gallery_ids as $index => $img_id): ?>

                                <?php $full = wp_get_attachment_image_url($img_id, 'large'); ?>
                                <div class="thumb <?php echo $index === 0 ? 'active' : ''; ?>"
                                    data-full="<?php echo esc_url($full); ?>">
                                    <?php echo wp_get_attachment_image($img_id, 'thumbnail', false, ['loading' => 'eager']); ?>
                                </div>

                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (count($gallery_ids) > 1): ?>
                        <div class="gallery-controls">
                            <a><i class="fa-solid fa-arrow-left" id="prevBtn"></i></a>
                            <span class="page-count" id="pageCount">
                                1 / <?php echo count($gallery_ids); ?>
                            </span>
                            <a><i class="fa-solid fa-arrow-right" id="nextBtn"></i></a>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- PRODUCT DETAILS -->
                <div class="product-details">

                    <span class="category-label">
                        <?php echo wc_get_product_category_list($product_id); ?>
                    </span>

                    <h1 class="product-heading"><?php the_title(); ?></h1>

                    <?php if ($product->get_sku()): ?>
                        <p class="product-sku"><?php echo esc_html($product->get_sku()); ?></p>
                    <?php endif; ?>

                    <?php if ($product->get_short_description()): ?>
                        <p class="product-description">
                            <?php echo wp_kses_post($product->get_short_description()); ?>
                        </p>
                    <?php endif; ?>

                    <!-- PRICE -->
                    <div class="price-section" id="main-price"
                        data-default-price="<?php echo esc_attr($product->get_price_html()); ?>">

                        <?php echo $product->get_price_html(); ?>

                    </div>
                    <!-- price end -->
                    
                    <!-- Stock status -->
                    <?php
                    global $product;
                    
                    if ( $product->is_in_stock() ) {
                    
                        echo '<p class="product-stock in-stock"><i class="fa-solid fa-check" style="color: #22b965"></i> In Stock</p>';
                    
                    } else {
                    
                        echo '<p class="product-stock out-stock"><i class="fa-solid fa-xmark" style="color:#f74949"></i> Out of Stock</p>';
                    
                    }
                    ?>
                    <!-- Stock status -->

                    <!--Pin code availability -->
                    <div class="pincode">
                        <input type="number" id="pin" placeholder="Enter Pincode">
                        <button type="button" class="pin-button">Check</button>
                    </div>
                    <div id="pin-result"></div>

                    <!-- SIMPLE PRODUCT -->
                    <?php if ($product->is_type('simple')): ?>
                        <form class="cart" method="post" enctype="multipart/form-data">

                            <div class="add-to-cart-row">

                                <?php
                                woocommerce_quantity_input(
                                    array(
                                        'min_value' => 1,
                                        'max_value' => $product->get_max_purchase_quantity(),
                                        'input_value' => 1,
                                    )
                                );
                                ?>

                                <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>"
                                    class="buy-now-btn">
                                    Add to cart
                                </button>

                                <a href="javascript:void(0)"
                                    class="action-btn wishlist-btn <?php echo is_product_in_wishlist(get_the_ID()) ? 'active' : ''; ?>"
                                    data-product-id="<?php echo get_the_ID(); ?>">
                                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
                                                 a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23
                                                 l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>
                                </a>

                            </div>

                        </form>
                    <?php endif; ?>

                    <!-- VARIABLE PRODUCT -->
                    <?php if ($product->is_type('variable')): ?>
                        <form class="variations_form cart" method="post" enctype="multipart/form-data"
                            data-product_id="<?php echo absint($product_id); ?>"
                            data-product_variations="<?php echo esc_attr(wp_json_encode($product->get_available_variations())); ?>">

                            <!-- ✅ IMPORTANT WRAPPER (THIS FIXES YOUR ISSUE) -->
                            <table class="variations">
                                <tbody>

                                    <?php foreach ($product->get_variation_attributes() as $attribute => $options): ?>
                                        <tr>
                                            <td class="label">
                                                <label><?php echo wc_attribute_label($attribute); ?></label>
                                            </td>

                                            <td class="value">
                                                <?php
                                                // ✅ DO NOT MODIFY ATTRIBUTE (IMPORTANT)
                                                wc_dropdown_variation_attribute_options([
                                                    'options' => $options,
                                                    'attribute' => $attribute,
                                                    'product' => $product,
                                                ]);
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                </tbody>
                            </table>

                            <!-- KEEP THIS (REQUIRED) -->
                            <div class="single_variation_wrap">

                                <?php do_action('woocommerce_before_single_variation'); ?>

                                <!-- ✅ PRICE + STOCK (TOP) -->
                                <div class="variation-price-stock">
                                    <?php
                                    do_action('woocommerce_single_variation');
                                    ?>
                                </div>

                            </div>

                        </form>
                    <?php endif; ?>

                    <!-- variable product -->
                    
                    <!-- product tags -->
                    <?php
                    global $product;

                    if (!$product) {
                        return;
                    }

                    $tags = wc_get_product_terms($product->get_id(), 'product_tag');

                    if (!empty($tags) && !is_wp_error($tags)):
                        ?>
                        <div class="product-tags">
                            <span class="tag-label">Tags:</span>
                            <?php foreach ($tags as $tag): ?>
                                <a href="<?php echo esc_url(get_term_link($tag)); ?>" class="product-tag">
                                    <?php echo esc_html($tag->name); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <!-- product tags -->

                </div>
            </div>

            <!-- DESCRIPTION / TABS -->
            <section class="product-desc-section">

                <div class="desc-tabs">
                    <span class="tab-btn active" data-tab="desc">Overview</span>
                    <span class="tab-btn" data-tab="additional">Technical Details</span>
                    <span class="tab-btn" data-tab="review">Review</span>
                </div>

                <div class="divider"></div>

                <div class="desc-content tab-content active" id="desc">
                    <?php the_content(); ?>

                    <?php
                    $video_url = get_post_meta(get_the_ID(), '_product_video_url', true);

                    if ($video_url) {

                        preg_match('/(youtu\.be\/|v=)([A-Za-z0-9_-]+)/', $video_url, $matches);
                        $video_id = $matches[2] ?? '';

                        if ($video_id) {
                            ?>
                            <div class="product-video">
                                <iframe width="90%" height="300"
                                    src="https://www.youtube.com/embed/<?php echo esc_attr($video_id); ?>" title="Product Video"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                                </iframe>
                            </div>
                            <?php
                        }

                    }
                    ?>
                </div>


                <div class="desc-content tab-content" id="additional">
                    <?php
                    global $product;

                    // Show standard WooCommerce attributes
                    wc_display_product_attributes($product);

                    // Show custom field as fallback or extra info
                    $info = get_post_meta($product->get_id(), '_additional_information', true);
                    if (!empty($info)) {
                        echo '<div class="custom-additional-info" style="margin-top: 20px;">' . wpautop(wp_kses_post($info)) . '</div>';
                    }
                    ?>
                </div>

                <div class="desc-content tab-content" id="review">
                    <?php comments_template(); ?>
                </div>

            </section>

            <!-- PRODUCT VARIANTS TABLE SECTION -->
            <!--<section class="product-variants-section">
                <div class="variants-table-container">
                    <table class="variants-table">
                        <tbody>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Up to 6,000MB/s read, 5,000MB/s write</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Includes Acronis cloning software</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. 5-year limited warranty</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                            <tr onclick="window.location.href='#'">
                                <td>1. Gen 4&times;4 NVMe PCIe performance</td>
                                <td>500/1TB/6Y899</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>-->

        </section>
    </div>
</section>

<!-- RELATED PRODUCTS -->
<?php
$related_ids = wc_get_related_products($product_id, 5);

// ONLY show section if products exist
if (!empty($related_ids)):
    ?>

    <section class="related-section">
        <h2>Related products</h2>

        <div class="slider-container">
            <div class="slider-window">
                <div class="slider-track">

                    <?php foreach ($related_ids as $rel_id):

                        $rel_product = wc_get_product($rel_id);
                        $post_object = get_post($rel_id);
                        setup_postdata($post_object);

                        if (!$rel_product)
                            continue;
                        ?>

                        <div class="card">

                            <label
                                class="wishlist-heart action-btn wishlist-btn <?php echo is_product_in_wishlist($rel_id) ? 'active' : ''; ?>"
                                data-product-id="<?php echo esc_attr($rel_id); ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06
              a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23
              l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </label>

                            <?php if ($rel_product->is_on_sale()):

                                $regular = (float) $rel_product->get_regular_price();
                                $sale = (float) $rel_product->get_sale_price();

                                if ($regular > 0):
                                    $percent = round((($regular - $sale) / $regular) * 100);
                                    ?>

                                    <span class="badge">-<?php echo $percent; ?>%</span>

                                <?php endif; endif; ?>

                            <a href="<?php echo get_permalink($rel_id); ?>">
                                <?php echo $rel_product->get_image(); ?>
                            </a>

                            <h4><?php echo esc_html($rel_product->get_name()); ?></h4>

                            <p class="gap">
                                <?php if ($rel_product->is_on_sale()): ?>
                                    <span><?php echo wc_price($sale); ?></span>
                                    <del style="color:#FFD900;">
                                        <?php echo wc_price($regular); ?>
                                    </del>

                                <?php else: ?>
                                    <span><?php echo wc_price($rel_product->get_price()); ?></span>
                                <?php endif; ?>
                            </p>

                            <button class="ajax-add-to-cart buy-now-btn" data-product_id="<?php echo esc_attr($rel_id); ?>"
                                data-quantity="1">
                                Add To Cart
                            </button>

                        </div>

                    <?php endforeach;
                    wp_reset_postdata(); ?>

                </div>
            </div>
        </div>
    </section>

<?php endif; ?>


<!-- PRODUCT VIDEO -->
<?php if ($product_video): ?>
    <section class="video-section-container">
        <div class="video-overlay">
            <h2 class="video-title">Product Video</h2>
            <a href="#video-modal" class="play-button"></a>
        </div>
    </section>

    <div id="video-modal" class="video-modal">
        <div class="video-modal-content">
            <a href="#" class="video-close">&times;</a>
            <iframe src="<?php echo esc_url($product_video); ?>" allowfullscreen></iframe>
        </div>
    </div>
<?php endif; ?>

<script>
    jQuery(document).ready(function ($) {
        $('.single_add_to_cart_button').addClass('buy-now-btn');

        // Tab Switching logic
        $('.tab-btn').on('click', function () {
            var tabId = $(this).data('tab');
            $('.tab-btn').removeClass('active');
            $('.tab-content').removeClass('active');
            $(this).addClass('active');
            $('#' + tabId).addClass('active');
        });
    });



</script>