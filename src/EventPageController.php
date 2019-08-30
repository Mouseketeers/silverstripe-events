<?php

namespace Mouseketeers\Events;

use PageController;

class EventPageController extends PageController {
	public function ComingEventOccasions($limit = 30) {
		return $this->EventOccasions()->filter('Date:GreaterThanOrEqual', date('Y-m-d'));
	}
	public function PreviousEventOccasions($limit = 30) {
		return $this->EventOccasions()->filter('Date:LessThan', date('Y-m-d'));
	}

}