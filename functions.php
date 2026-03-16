<?php

function growmodo_theme_setup(){

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

}

add_action('after_setup_theme','growmodo_theme_setup');


function growmodo_enqueue_styles(){

    wp_enqueue_style(
        'growmodo-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

}

add_action('wp_enqueue_scripts','growmodo_enqueue_styles');

/* =========================
CUSTOM POST TYPE TESTIMONIAL
========================= */

function growmodo_testimonial_cpt() {

$labels = array(
'name' => 'Testimonials',
'singular_name' => 'Testimonial',
'add_new_item' => 'Add New Testimonial',
'edit_item' => 'Edit Testimonial'
);

$args = array(
'labels' => $labels,
'public' => true,
'menu_icon' => 'dashicons-format-quote',
'supports' => array(
'editor',
'thumbnail'
),
'show_in_rest' => true
);

register_post_type('testimonial',$args);

}

add_action('init','growmodo_testimonial_cpt');


/* =========================
CUSTOM FIELDS
========================= */

function growmodo_testimonial_fields() {

add_meta_box(
'testimonial_details',
'Testimonial Details',
'growmodo_testimonial_html',
'testimonial'
);

}

add_action('add_meta_boxes','growmodo_testimonial_fields');


/* =========================
FIELD INPUT DI ADMIN
========================= */

function growmodo_testimonial_html($post){

$name = get_post_meta($post->ID,'client_name',true);
$address = get_post_meta($post->ID,'client_address',true);
$rating = get_post_meta($post->ID,'client_rating',true);

?>

<p>
<label>Client Name</label><br>
<input type="text" name="client_name" value="<?php echo $name; ?>" style="width:100%;">
</p>

<p>
<label>Address</label><br>
<input type="text" name="client_address" value="<?php echo $address; ?>" style="width:100%;">
</p>

<p>
<label>Rating (1-5)</label><br>
<input type="number" name="client_rating" value="<?php echo $rating; ?>" min="1" max="5">
</p>

<?php
}


/* =========================
SAVE CUSTOM FIELD
========================= */

function growmodo_save_testimonial($post_id){

if(isset($_POST['client_name'])){
update_post_meta($post_id,'client_name',$_POST['client_name']);
}

if(isset($_POST['client_address'])){
update_post_meta($post_id,'client_address',$_POST['client_address']);
}

if(isset($_POST['client_rating'])){
update_post_meta($post_id,'client_rating',$_POST['client_rating']);
}

}

add_action('save_post','growmodo_save_testimonial');