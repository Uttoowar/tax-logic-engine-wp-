<?php
/**
 * Plugin Name: Enterprise Tax Logic Engine
 * Description: Demonstrates OOP, Security, and Separation of Concerns in PHP.
 * Author: Uttoorwar Meher Mani
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class TaxLogicEngine {

    public function __construct() {
        // Register shortcode: [calculate_tax amount="100" rate="12"]
        add_shortcode( 'calculate_tax', array( $this, 'handle_shortcode' ) );
    }

    /**
     * Internal Logic: Pure calculation
     */
    private function calculate_total( $amount, $rate ) {
        $tax = $amount * ( $rate / 100 );
        return $amount + $tax;
    }

    /**
     * View/Controller: Handle Shortcode and Sanitization
     */
    public function handle_shortcode( $atts ) {
        // 1. Sanitize Inputs
        $pairs = shortcode_atts( array(
            'amount' => 0,
            'rate'   => 18,
        ), $atts );

        $amount = floatval( $pairs['amount'] );
        $rate   = floatval( $pairs['rate'] );

        // 2. Process Logic
        $total = $this->calculate_total( $amount, $rate );

        // 3. Secure Output
        return '<div class="tax-result">Total including tax: <strong>' . esc_html( $total ) . '</strong></div>';
    }
}

new TaxLogicEngine();
