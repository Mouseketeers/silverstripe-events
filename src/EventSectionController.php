<?php

namespace Mouseketeers\Events;

use PageController;

class EventSectionController extends PageController {
	public function ComingEvents($limit = 30) {
		$todayDate = date('Y-m-d', mktime(0, 0, 0, date('m'), date('d'), date('Y')))." 00:00:00";
		$sql = "(FromDate IS NULL OR FromDate >= '$todayDate') OR (ToDate >= '$todayDate')";
		$events = EventPage::get()->where($sql)->limit($limit);
		return $events;
	}
}