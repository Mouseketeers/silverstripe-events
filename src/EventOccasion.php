<?php

namespace Mouseketeers\Events;

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\DateField;
use SilverStripe\Forms\TimeField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\CheckboxField;

class EventOccasion extends DataObject {
	private static $table_name = 'EventOccasion';
	private static $db = [
		'Date' => 'Date',
		'StartTime' => 'Time',
		'EndTime' => 'Time',
		'NoEndTime' => 'Boolean',
		'Subtitle' => 'Varchar(255)',
		'Canceled' => 'Boolean'
	];
	private static $has_one = [
        'EventPage' => EventPage::class,
    ];
    private static $defaults = [
    	'EndTime' => null
    ];
    private static $default_sort = 'Date ASC';
	private static $summary_fields = [
        'Date' => 'Date',
        'StartTime' => 'From',
        'EndTime' => 'To',
        'Canceled.Nice' => 'Canceled'
    ];
	public function populateDefaults() {
		$this->Date = date("Y-m-d");
		parent::populateDefaults();
	}
	public function getCMSFields() {
		$fields = FieldList::create(
			DateField::create('Date'),
			TimeField::create('StartTime', 'From (optional)', null),
			TimeField::create('EndTime', 'To (optional)', null),
			CheckboxField::create('NoEndTime'),
			TextField::create('Subtitle', 'Subtitle (optional)')
				->setRightTitle('Add a subtitle suchs as "day one" / "day two" to the main title'),
			CheckboxField::create('Canceled') 
		);
		return $fields;
	}
}