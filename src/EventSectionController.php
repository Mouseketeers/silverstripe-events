<?php

namespace Mouseketeers\Events;

use PageController;

class EventSectionController extends PageController {
	public function ComingEventOccasions($limit = 30) {
		return EventOccasion::get()->filter('Date:GreaterThanOrEqual', date('Y-m-d'));
	}
}