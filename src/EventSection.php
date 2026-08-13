<?php

namespace Mouseketeers\Events;

use Page;
use SilverStripe\CMS\Model\SiteTree;

class EventSection extends Page {
    private static $table_name = 'EventSection';
    private static $allowed_children = [
        EventPage::class
    ];
    public function getLumberjackTitle() {
        return _t(__CLASS__ . '.LumberjackTitle', 'Events');
    }
	public function getLumberjackPagesForGridfield() {
		return EventPage::get()->filter(['ParentID' => $this->owner->ID])->sort('LastEdited DESC');
	}
}