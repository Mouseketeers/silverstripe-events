<?php

namespace Mouseketeers\Events;

use Page;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DatetimeField;
use SilverStripe\Forms\TextField;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\ReadonlyTransformation;

use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;

class EventPage extends Page {
	
	private static $table_name = 'EventPage';
	private static $can_be_root = false;
	private static $allowed_children = false;

	private static $db = [
		'Location' => 'Varchar(255)',
		'LinkToTickets' => 'Varchar(255)',
		'LinkToTicketsLabel' => 'Varchar(255)'
	];
	private static $has_one = [
		'Image' => Image::class
	];
	private static $has_many = [
		'EventOccasions' => EventOccasion::class
	];
	private static $owns = [
		'Image'
	];
	private static $casting = [
        "EventImage" => 'Image',
    ];
	public function getCMSFields() {
		$fields = parent::getCMSFields();
		$fields->addFieldsToTab(
			'Root.Main',
			[
				TextField::create('Location'),
				TextField::create('LinkToTickets'),
				TextField::create('LinkToTicketsLabel'),
				UploadField::create('Image')->setFolderName('Events')
			]
		);
		$fields->addFieldToTab('Root.Occasions', GridField::create(
            'EventOccasions',
            'Event Occasions',
            $this->EventOccasions(),
            GridFieldConfig_RecordEditor::create()
        ));
		return $fields;
	}
}