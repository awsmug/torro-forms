<?php
/**
 * Multiselect field class
 *
 * @package awsmug\Plugin_Lib
 * @since 1.0.0
 */

namespace awsmug\Plugin_Lib\Fields;

if ( ! class_exists( 'awsmug\Plugin_Lib\Fields\Multiselect' ) ) :

	/**
	 * Class for a multiselect field.
	 *
	 * @since 1.0.0
	 */
	class Multiselect extends Select {
		/**
		 * Field type identifier.
		 *
		 * @since 1.0.0
		 * @var string
		 */
		protected $slug = 'multiselect';

		/**
		 * Whether this field accepts multiple values.
		 *
		 * @since 1.0.0
		 * @var bool
		 */
		protected $multi = true;
	}

endif;
