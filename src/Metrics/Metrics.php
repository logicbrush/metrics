<?php

namespace Logicbrush\Metrics;

use Doctrine\Common\Annotations\Annotation;
use Doctrine\Common\Annotations\Annotation\Target;
use Doctrine\Common\Annotations\Annotation\Required;

/**
 *
 * @Annotation
 * @Target("METHOD")
 * @package default
 */


class Metrics {

	/**
	 *
	 * @Required
	 * @var float
	 */
	public $crap;

	/** @var bool */
	public $uncovered = false;

}
