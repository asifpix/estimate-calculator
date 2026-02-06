<?php  # -*- coding: utf-8 -*-
/**
 * Plugin Name: Wedding Estimate
 * Description: Wedding Estimate Admin page
 */

/* 
 * 
 * 
 */
add_action( 'admin_menu', array ( 'WE_Admin_Page', 'admin_menu' ) );

/**
 * Register three admin pages and add a stylesheet and a javascript to two of
 * them only.
 */
class WE_Admin_Page
{
	/**
	 * Register the pages and the style and script loader callbacks.
	 *
	 * @wp-hook admin_menu
	 * @return  void
	 */
	public static function admin_menu()
	{
		// $main is now a slug named "toplevel_page_t5-demo"
		// built with get_plugin_page_hookname( $menu_slug, '' )
		$main = add_menu_page(
			'Wedding Estimate',                         // page title
			'Wedding Estimate',                         // menu title
			'manage_options',                  // capability
			't5-demo',                         // menu slug
			array ( __CLASS__, 'render_page' ) // callback function
		);



		/* See http://wordpress.stackexchange.com/a/49994/73 for the difference
		 * to "'admin_enqueue_scripts', $hook_suffix"
		 */
		foreach ( array ( $main, $sub ) as $slug )
		{
			// make sure the style callback is used on our page only
			add_action(
				"admin_print_styles-$slug",
				array ( __CLASS__, 'enqueue_style' )
			);
			// make sure the script callback is used on our page only
			add_action(
				"admin_print_scripts-$slug",
				array ( __CLASS__, 'enqueue_script' )
			);
		}

		
	}



	/**
	 * Print included HTML file.
	 *
	 * @wp-hook t5-demo_page_t5-text-included
	 * @return  void
	 */
	public static function render_page()
	{
		global $title;

		print '<div class="wrap">';
		print "<h1>$title</h1>";

	
		
		
		
		
		////////////////////////////
		
		
		
		
		
		
		function wsec_add_new_wpecshow() {
 
global $wpdb;
$table_name = $wpdb->prefix . "wedding_spend_estimate12";
//$result = $wpdb->get_results( "SELECT * FROM $table_name");



$result = $wpdb->get_results ( "
    SELECT * 
    FROM  wp_wedding_spend_estimate12
" );

echo '<table style="font-size:16px!important;">';


   echo '<tr style="border:solid 1px #000;">';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">ID</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Email</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Wedding Type</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Number of Adult</th>'; 
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Number of Infant</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Number of Children</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Total Guest</td>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Reception Style</th>'; 
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Optional Addon</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Level of Style</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Videography Service Option</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Photography Service Option</th>'; 
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">First Couple Name</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Second Couple Name</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Phone</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Preffered Contact Method</th>'; 
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">We are</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Wedding Date</th>';
   echo '<th style="border:solid 1px #000; padding:10px; background:#000; color:#fff;">Deposit Date</th>';            
            
   echo '</tr>';

foreach ( $result as $page )
{
   
   echo '<tr style="border:solid 1px #000;">';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->id . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->email . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->wedding_type . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->number_of_adult . '</p></td>'; 
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->number_of_infant . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->number_of_children . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->total_guest . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->reception_style . '</p></td>'; 
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->optional_addon . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->level_of_style . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->videography_service_option . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->photography_service_option . '</p></td>'; 
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->first_couple_name . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->second_couple_name . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->phone . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->preffered_contact_method . '</p></td>'; 
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->we_are . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->wedding_date . '</p></td>';
   echo '<td style="border:solid 1px #000; padding:10px;"><p>'. $page->deposit_date . '</p></td>';            
   echo '</tr>';
   
}


echo '</table>';





}
		
		
		
		
	wsec_add_new_wpecshow();	
		
		
		
		
		
		/////////////////////////////////
		
		
		
		
		
		
		
		
		
		
	}

	/**
	 * Load stylesheet on our admin page only.
	 *
	 * @return void
	 */
	 
	 
	public static function enqueue_style()
	{
		wp_register_style(
			't5_demo_css',
			plugins_url( 't5-demo.css', __FILE__ )
		);
		wp_enqueue_style( 't5_demo_css' );
	}

	/**
	 * Load JavaScript on our admin page only.
	 *
	 * @return void
	 */
	public static function enqueue_script()
	{
		wp_register_script(
			't5_demo_js',
			plugins_url( 't5-demo.js', __FILE__ ),
			array(),
			FALSE,
			TRUE
		);
		wp_enqueue_script( 't5_demo_js' );
	}



}
