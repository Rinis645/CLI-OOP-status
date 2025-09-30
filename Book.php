<?php

class Book
{
    public $title;
    public $author;
    public $status;

    function __construct($title, $author, $status)
    {
        $this->title = $title;
        $this->author = $author;
        $this->status = $status;
    }

    public function displayBook()
    {
        echo "Title: " . $this->title . " // Author: " . $this->author . " // Status: " . $this->status . "\n\n";
    }

    public function setStatus($newstatus)
    {
        $this->status = $newstatus;
    }
}
