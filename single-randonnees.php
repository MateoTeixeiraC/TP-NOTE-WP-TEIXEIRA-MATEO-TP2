<?php get_header(); ?>

<?php 

$post_id = get_the_ID();

$distance_km = get_field('distance_km', $post_id);
$duree = get_field('duree', $post_id);
$image = get_field('image', $post_id);
$points_interet = get_field('points_interet', $post_id);

?>

<div class="randonnee-details">
    <h2>Détails de la randonnée</h2>
    <p><strong>Distance :</strong> <?php echo esc_html($distance_km); ?> km</p>
    <p><strong>Durée :</strong> <?php echo esc_html($duree); ?> heures</p>
    <?php if ($image) : ?>
        <div class="randonnee-image">
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
        </div>
    <?php endif; ?>
    <?php if ($points_interet) : ?>
        <h3>Points d'intérêt :</h3>
        <ul>
            <?php foreach ($points_interet as $point) : ?>
                <li><?php echo esc_html($point); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php get_footer(); ?>

