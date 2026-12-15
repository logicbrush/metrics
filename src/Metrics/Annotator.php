<?php

namespace Logicbrush\Metrics;

/**
 * Annotator interface
 *
 * @package metrics
 */


interface Annotator {
	/**
  * Document this public method.
  */
	public function __construct( string $clover, string $file );

	/**
	 * Document this public method.
	 */
	public function run();

}
