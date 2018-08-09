<?php


namespace Mouseketeers\Events;

use Page;

class EventSection extends Page {
    private static $table_name = 'EventSection';
    private static $allowed_children = [
        EventPage::class
    ];
    public function getLumberjackTitle() {
        return _t(__CLASS__ . '.LumberjackTitle', 'Events');
    }
// $this->extend('updateGetBlogPosts', $blogPosts);
}