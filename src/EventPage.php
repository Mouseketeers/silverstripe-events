<?php

namespace Mouseketeers\Events;

use Page;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\DatetimeField;
use SilverStripe\Forms\TextField;
use SilverStripe\Assets\Image;
use SilverStripe\AssetAdmin\Forms\UploadField;

class EventPage extends Page {
	
	private static $table_name = 'EventPage';
	private static $can_be_root = false;
	private static $allowed_children = false;

	private static $db = [
		'FromDate' => 'Datetime',
		'ToDate' => 'Datetime',
		'Location' => 'Varchar(255)',
	];
	private static $has_one = [
		'Image' => Image::class,
	];
	private static $owns = [
		'Image'
	];
	private static $default_sort = 'FromDate ASC';

    private static $summary_fields = [
        'Title', 'FromDate', 'ToDate'
    ];
	
	public function populateDefaults() {
		$this->FromDate = date("Y-m-d");
		$this->ToDate = date("Y-m-d");
		parent::populateDefaults();
	}
	public function getCMSFields() {
		$fields = parent::getCMSFields();
		$fields->addFieldsToTab(
			'Root.Main',
			[
				DatetimeField::create('FromDate', 'From'),
				DatetimeField::create('ToDate', 'To'),
				TextField::create('Location'),
				UploadField::create('Image')
					->setFolderName('Events')
			]
		);
		return $fields;
	}
}