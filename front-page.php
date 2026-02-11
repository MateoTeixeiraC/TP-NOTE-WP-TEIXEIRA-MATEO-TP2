<?php get_header(); ?>

<h1>Bienvenue</h1>

<?php
$args = array(
    'post_type' => 'randonnees',
    'posts_per_page' => 6
);

$query = new WP_Query($args);

if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post();
?>

        <h2>
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h2>

<?php
    endwhile;
endif;

wp_reset_postdata();
?>

<?php get_footer(); ?>
