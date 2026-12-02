<?php
// Admin CRUD definitions. type: text|textarea|date|datetime|select|number|image|password
$st = ['published' => 'published', 'draft' => 'draft'];
return [
 'news' => ['label' => 'News', 'list' => ['title', 'category', 'published_at', 'status', 'views'], 'search' => ['title', 'category'], 'order' => 'published_at DESC, id DESC', 'fields' => [
   'title' => ['text', 'Title', true], 'category' => ['text', 'Category', true], 'summary' => ['text', 'Short summary'],
   'body' => ['textarea', 'Body (blank line = new paragraph)', true], 'image' => ['image', 'Cover image'],
   'published_at' => ['date', 'Publish date', true], 'status' => ['select', 'Status', false, $st]]],
 'events' => ['label' => 'Events', 'list' => ['title', 'venue', 'event_date', 'status'], 'search' => ['title', 'venue'], 'order' => 'event_date DESC', 'fields' => [
   'title' => ['text', 'Title', true], 'description' => ['textarea', 'Description'], 'venue' => ['text', 'Venue'],
   'event_date' => ['datetime', 'Date & time', true], 'image' => ['image', 'Image'], 'status' => ['select', 'Status', false, $st]]],
 'tourism' => ['label' => 'Tourism', 'list' => ['name', 'category', 'location', 'status'], 'search' => ['name', 'category'], 'order' => 'id DESC', 'fields' => [
   'name' => ['text', 'Name', true], 'category' => ['text', 'Category (Nature, Culture, Food...)', true], 'description' => ['textarea', 'Description'],
   'location' => ['text', 'Location'], 'tips' => ['text', 'Visitor tip'], 'image' => ['image', 'Image'], 'status' => ['select', 'Status', false, $st]]],
 'charter_services' => ['label' => 'Citizens Charter', 'list' => ['service', 'office', 'fees', 'status'], 'search' => ['service', 'office'], 'order' => 'office, service', 'fields' => [
   'office' => ['text', 'Office', true], 'service' => ['text', 'Service', true], 'description' => ['textarea', 'Description'],
   'requirements' => ['textarea', 'Requirements (one per line)'], 'steps' => ['textarea', 'Steps (one per line)'],
   'fees' => ['text', 'Fees'], 'processing_time' => ['text', 'Processing time'], 'person_responsible' => ['text', 'Person responsible'], 'status' => ['select', 'Status', false, $st]]],
 'officials' => ['label' => 'Officials', 'list' => ['name', 'position', 'sort_order'], 'search' => ['name', 'position'], 'order' => 'sort_order, id', 'fields' => [
   'name' => ['text', 'Name', true], 'position' => ['text', 'Position', true], 'sort_order' => ['number', 'Sort order'], 'photo' => ['image', 'Photo']]],
 'announcements' => ['label' => 'Announcements', 'list' => ['message', 'level', 'status'], 'search' => ['message'], 'order' => 'id DESC', 'fields' => [
   'message' => ['text', 'Message', true], 'level' => ['select', 'Level', false, ['info' => 'info', 'warning' => 'warning', 'urgent' => 'urgent']],
   'status' => ['select', 'Status', false, ['active' => 'active', 'inactive' => 'inactive']]]],
 'ihealyou_programs' => ['label' => 'IHEALYOU Programs', 'list' => ['name', 'schedule', 'venue', 'status'], 'search' => ['name'], 'order' => 'id', 'fields' => [
   'name' => ['text', 'Name', true], 'description' => ['textarea', 'Description'], 'schedule' => ['text', 'Schedule'], 'venue' => ['text', 'Venue'],
   'status' => ['select', 'Status', false, ['active' => 'active', 'inactive' => 'inactive']]]],
 'ihealyou_appointments' => ['label' => 'Appointments', 'no_create' => true, 'list' => ['ref_code', 'full_name', 'contact', 'preferred_date', 'status'], 'search' => ['ref_code', 'full_name', 'contact'], 'order' => 'id DESC', 'fields' => [
   'full_name' => ['text', 'Name', true], 'contact' => ['text', 'Contact', true], 'barangay' => ['text', 'Barangay'], 'preferred_date' => ['date', 'Date', true],
   'notes' => ['textarea', 'Notes'], 'status' => ['select', 'Status', false, ['pending' => 'pending', 'confirmed' => 'confirmed', 'completed' => 'completed', 'cancelled' => 'cancelled']]]],
 'feedback' => ['label' => 'Feedback', 'no_create' => true, 'list' => ['name', 'category', 'rating', 'message', 'status', 'created_at'], 'search' => ['name', 'message'], 'order' => 'id DESC', 'fields' => [
   'status' => ['select', 'Status', false, ['new' => 'new', 'reviewed' => 'reviewed', 'resolved' => 'resolved']]], 'readonly' => ['name', 'email', 'category', 'rating', 'message']],
 'users' => ['label' => 'Users', 'admin_only' => true, 'list' => ['username', 'full_name', 'role'], 'search' => ['username', 'full_name'], 'order' => 'id', 'fields' => [
   'username' => ['text', 'Username', true], 'full_name' => ['text', 'Full name', true], 'password' => ['password', 'Password (leave blank to keep)'],
   'role' => ['select', 'Role', false, ['editor' => 'editor', 'admin' => 'admin']]]],
];
