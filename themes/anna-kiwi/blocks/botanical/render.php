<?php
/**
 * Botanical separator block.
 *
 * Decorative, so hidden from assistive technology. Each path has
 * pathLength="1", so the stylesheet can draw it with one dash.
 *
 * @package anna-kiwi
 *
 * @var array $attributes Block attributes.
 */

$anna_kiwi_drawings = array(
	'flower' => array(
		'viewBox' => '0 0 150 90',
		'width'   => 150,
		'height'  => 90,
		'paths'   => array(
			'M30.0,90.0 C30.3,86.7 32.3,76.7 32.0,70.0 C31.7,63.3 27.7,56.7 28.0,50.0 C28.3,43.3 33.0,33.3 34.0,30.0 M48.0,90.0 C48.7,87.0 50.0,77.0 52.0,72.0 C54.0,67.0 58.7,62.0 60.0,60.0',
			'M34.0,22.0 C28.5,14.1 29.4,10.1 33.0,10.0 C36.5,9.5 38.1,13.3 34.0,22.0 C40.5,16.3 44.2,16.7 44.6,19.9 C45.4,23.1 42.2,24.8 34.0,22.0 C43.1,25.1 44.7,28.9 41.9,31.1 C39.3,33.6 35.8,31.4 34.0,22.0 C32.1,30.4 28.8,32.3 26.6,29.9 C24.1,27.9 25.7,24.5 34.0,22.0 C24.8,24.8 21.3,22.7 22.3,19.3 C22.9,15.7 27.0,15.5 34.0,22.0 M31.0,64.0 C29.4,55.2 18.3,54.2 14.6,56.5 C17.5,61.7 24.7,65.4 31.0,64.0 M60.0,60.0 C67.3,62.5 73.1,54.5 73.1,50.7 C67.8,50.7 61.7,54.6 60.0,60.0 M52.0,74.0 C53.3,79.2 60.6,80.1 62.9,79.0 C60.9,75.8 56.1,73.4 52.0,74.0',
		),
	),
	'sprig'  => array(
		'viewBox' => '0 0 80 110',
		'width'   => 160,
		'height'  => 220,
		'paths'   => array(
			'M40.0,110.0 C40.3,107.0 42.3,98.3 42.0,92.0 C41.7,85.7 38.0,78.7 38.0,72.0 C38.0,65.3 41.8,58.7 42.0,52.0 C42.2,45.3 39.2,38.3 39.0,32.0 C38.8,25.7 40.7,17.0 41.0,14.0',
			'M41.0,86.0 C38.3,74.5 22.4,72.5 17.3,75.2 C21.6,82.3 32.1,87.6 41.0,86.0 M39.0,70.0 C47.6,76.2 60.1,68.3 62.2,63.6 C55.0,61.2 44.4,63.8 39.0,70.0 M41.0,52.0 C39.7,42.9 27.7,40.4 23.6,42.1 C26.4,47.9 34.1,52.6 41.0,52.0 M40.0,36.0 C46.4,40.3 54.1,34.1 55.0,30.4 C50.0,29.0 43.1,31.3 40.0,36.0 M41.0,16.0 C44.3,12.1 40.7,7.1 38.3,6.3 C37.1,9.4 38.1,13.9 41.0,16.0',
		),
	),
	'runner' => array(
		'viewBox' => '0 0 320 40',
		'width'   => 320,
		'height'  => 40,
		'paths'   => array(
			'M4.0,30.0 C40.0,22.0 70.0,34.0 104.0,26.0 C138.0,18.0 166.0,32.0 200.0,25.0 C234.0,18.0 264.0,30.0 296.0,24.0 C304.0,22.5 310.0,22.0 316.0,22.0',
			'M52.0,28.5 C50.0,19.0 40.0,15.5 35.0,16.5 C36.5,22.5 44.0,28.0 52.0,28.5 M104.0,26.0 C110.0,34.0 121.0,35.0 125.0,33.0 C122.0,27.5 113.0,24.5 104.0,26.0 M152.0,24.5 C150.5,15.0 141.0,11.0 136.0,12.0 C137.0,18.0 144.0,24.0 152.0,24.5 M200.0,25.0 C206.0,33.0 217.0,34.0 221.0,32.0 C218.0,26.5 209.0,23.5 200.0,25.0 M248.0,23.5 C246.5,14.0 237.0,10.0 232.0,11.0 C233.0,17.0 240.0,23.0 248.0,23.5 M316.0,22.0 C312.0,15.0 314.0,9.0 317.0,7.5 C320.0,12.0 319.0,18.0 316.0,22.0',
		),
	),
);

$anna_kiwi_variant = isset( $anna_kiwi_drawings[ $attributes['variant'] ] ) ? $attributes['variant'] : 'flower';
$anna_kiwi_drawing = $anna_kiwi_drawings[ $anna_kiwi_variant ];
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'is-variant-' . $anna_kiwi_variant ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<svg class="anna-kiwi-botanical__drawing" viewBox="<?php echo esc_attr( $anna_kiwi_drawing['viewBox'] ); ?>" width="<?php echo (int) $anna_kiwi_drawing['width']; ?>" height="<?php echo (int) $anna_kiwi_drawing['height']; ?>" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
		<?php foreach ( $anna_kiwi_drawing['paths'] as $anna_kiwi_path ) : ?>
			<path pathLength="1" d="<?php echo esc_attr( $anna_kiwi_path ); ?>"/>
		<?php endforeach; ?>
	</svg>
</div>
