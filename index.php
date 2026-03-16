<?php get_header(); ?>

<section class="two-col-section">

    <div class="two-col-grid">

        <div class="col-left">

    <!-- row 1 : text -->
    <div class="left-text">
        <h2>Discover Your Dream <br>Property with Estatein</h2>
</div><div class="paragraph"><p>Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.</p>
    </div>

    <!-- row 2 : buttons -->
    <div class="left-buttons">
        <a href="#" class="btn btn-primary">Learn More</a>
        <a href="#" class="btn btn-secondary">Browse Properties</a>
    </div>

    <!-- row 3 : 3 boxes -->
 <div class="left-boxes">

    <div class="info-box">
        <h3>200+</h3>
        <p>Happy Customers</p>
    </div>

    <div class="info-box">
        <h3>10k+</h3>
        <p>Properties For Clients</p>
    </div>

    <div class="info-box">
        <h3>16+</h3>
        <p>Years of Experience</p>
    </div>

</div>

</div>

        <div class="col-right">

        </div>

        <div class="center-circle"></div>

    </div>

</section>

<section class="feature-section">

    <div class="feature-container">

        <div class="feature-grid">

            <div class="feature-box">
                <div class="box-arrow">→</div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Icon(2).png" alt="">
                <p>Find Your Dream Home</p>
            </div>

            <div class="feature-box">
                <div class="box-arrow">→</div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Icon(1).png" alt="">
                <p>Unlock Properties Value</p>
            </div>

            <div class="feature-box">
                <div class="box-arrow">→</div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon.png" alt="">
                <p>Effortless Property Management</p>
            </div>

            <div class="feature-box">
                <div class="box-arrow">→</div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon(3).png" alt="">
                <p>Smart Investments, Informed Decisions</p>
            </div>

        </div>

    </div>

</section>

<section class="featured">

<div class="container">

<div class="featured-header">

<div class="featured-text">
<h2>Featured Properties</h2>
<p>
Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein.
</p>
</div>

<div class="featured-button">
<a href="#" class="btn-outline-dark">View All Properties</a>
</div>

</div>


<div class="property-grid">

<!-- CARD 1 -->
<div class="property-card">

<img src="<?php echo get_template_directory_uri(); ?>/assets/images/card.png">

<h3>Seaside Serenity Villa</h3>

<p class="property-desc">
A stunning 4-bedroom, 3-bathroom villa in a peaceful suburban neighborhood...
<a href="#">Read More</a>
</p>

<div class="property-features">
<span>4-Bedroom</span>
<span>3-Bathroom</span>
<span>Villa</span>
</div>

<div class="property-footer">

<div class="price">
<p>Price</p>
<h4>$550,000</h4>
</div>

<a href="#" class="btn-purple">View Property Details</a>

</div>

</div>


<!-- CARD 2 -->
<div class="property-card">

<img src="<?php echo get_template_directory_uri(); ?>/assets/images/card1.png">

<h3>Metropolitan Haven</h3>

<p class="property-desc">
A chic and fully-furnished 2-bedroom apartment with panoramic city views...
<a href="#">Read More</a>
</p>

<div class="property-features">
<span>2-Bedroom</span>
<span>2-Bathroom</span>
<span>Villa</span>
</div>

<div class="property-footer">

<div class="price">
<p>Price</p>
<h4>$550,000</h4>
</div>

<a href="#" class="btn-purple">View Property Details</a>

</div>

</div>


<!-- CARD 3 -->
<div class="property-card">

<img src="<?php echo get_template_directory_uri(); ?>/assets/images/card2.png">

<h3>Rustic Retreat Cottage</h3>

<p class="property-desc">
An elegant 3-bedroom, 2.5-bathroom townhouse in a gated community...
<a href="#">Read More</a>
</p>

<div class="property-features">
<span>3-Bedroom</span>
<span>3-Bathroom</span>
<span>Villa</span>
</div>

<div class="property-footer">

<div class="price">
<p>Price</p>
<h4>$550,000</h4>
</div>

<a href="#" class="btn-purple">View Property Details</a>



</div>

</div>

</div>

</div>

<section class="featured">

<div class="container">

<div class="property-grid">
    <!-- property cards -->
</div>

<!-- PAGINATION -->
<div class="featured-pagination">

<div class="pagination-count">
01 of 60
</div>

<div class="pagination-arrows">
<button class="arrow-btn">←</button>
<button class="arrow-btn">→</button>
</div>

</div>

</div>

</section>

<section class="testimonials">

<div class="container">

<div class="testimonial-header">

<div class="testimonial-title">
<h2>What Our Clients Say</h2>

<p>
Read the success stories and heartfelt testimonials from our valued clients.
Discover why they chose Estatein for their real estate needs.
</p>
</div>

<div class="testimonial-btn">
<a href="#" class="btn-outline">View All Testimonials</a>
</div>

</div>


<div class="testimonial-grid">

<?php

$args = array(
'post_type' => 'testimonial',
'posts_per_page' => 3
);

$query = new WP_Query($args);

if($query->have_posts()) :
while($query->have_posts()) : $query->the_post();

$name = get_post_meta(get_the_ID(),'client_name',true);
$address = get_post_meta(get_the_ID(),'client_address',true);
$rating = get_post_meta(get_the_ID(),'client_rating',true);

?>

<div class="testimonial-card">

<div class="stars">

<?php
for($i=0;$i<$rating;$i++){
echo '<span class="star">★</span>';
}
?>

</div>

<h3 class="testimonial-heading"><?php the_title(); ?></h3>

<p class="testimonial-text">
<?php the_content(); ?>
</p>

<div class="testimonial-author">

<div class="author-img">
<?php the_post_thumbnail('thumbnail'); ?>
</div>

<div class="author-info">
<strong><?php echo $name; ?></strong>
<span><?php echo $address; ?></span>
</div>

</div>

</div>

<?php endwhile; endif; wp_reset_postdata(); ?>

</div>


<div class="testimonial-pagination">

<div class="page-count">
01 of 10
</div>

<div class="arrow-nav">
<button class="arrow-btn">←</button>
<button class="arrow-btn">→</button>
</div>

</div>


</div>

</section>

<section class="faq-section">

<div class="container">

<div class="faq-header">

<div class="faq-title">

<h2>Frequently Asked Questions</h2>

<p>
Find answers to common questions about Estatein's services, property listings,
and the real estate process. We're here to provide clarity and assist you every
step of the way.
</p>

</div>

<div class="faq-btn">
<a href="#" class="btn-outline">View All FAQ's</a>
</div>

</div>


<div class="faq-grid">

<!-- FAQ 1 -->

<div class="faq-card">

<h3>How do I search for properties on Estatein?</h3>

<p>
Learn how to use our user-friendly search tools to find properties
that match your criteria.
</p>

<a class="faq-read">Read More</a>

</div>


<!-- FAQ 2 -->

<div class="faq-card">

<h3>What documents do I need to sell my property through Estatein?</h3>

<p>
Find out about the necessary documentation for listing your property
with us.
</p>

<a class="faq-read">Read More</a>

</div>


<!-- FAQ 3 -->

<div class="faq-card">

<h3>How can I contact an Estatein agent?</h3>

<p>
Discover the different ways you can get in touch with our experienced agents.
</p>

<a class="faq-read">Read More</a>

</div>

</div>


<div class="faq-pagination">

<div class="faq-count">
01 of 10
</div>

<div class="faq-arrows">
<button class="arrow-btn">←</button>
<button class="arrow-btn">→</button>
</div>

</div>

</div>

</section>



<section class="cta-section">

<div class="container">

<div class="cta-grid">

<div class="cta-text">

<h2>Start Your Real Estate Journey Today</h2>

<p>
Your dream property is just a click away. Whether you're looking for a new home,
a strategic investment, or expert real estate advice, Estatein is here to assist
you every step of the way.
</p>

</div>

<div class="cta-button">
<a class="btn-purple">Explore Properties</a>
</div>

</div>

</div>

</section>

<?php get_footer(); ?>