<?php

require_once("Book.php");

$books = [
    1 => new Book('The Great Gatsby', 'F. Scott Fitzgerald', 'available'),
    2 => new Book('1984', 'George Orwell', 'available'),
    3 => new Book('Pride and Prejudice', 'Jane Austen', 'available'),
];

function addBook(&$books)
{
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $books[] = new Book($title, $author, 'available');
}

function deleteBook(&$books)
{
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
    echo ('Book deleted');
}

function display1(&$books)
{
    foreach ($books as $id => $book) {
        echo "ID: {$id} // Title: " . $book->title . " // Author: " . $book->author . " // Status: " . $book->status . "\n\n";
    }
}

function displayBook1(&$books)
{
    $id = readline("Enter id: ");
    echo $books[$id]->displayBook();
}


function setStatus(&$books)
{
    $id = readline("Enter book ID: ");
    $newStatus = readline('Enter status: ');
    if ($newStatus == 'available' || $newStatus == 'not available') {
        $books[$id]->setStatus($newStatus);
    } else {
        echo ('Incorrect input');
        exit;
    }
}


echo "\n\nWelcome to the Library\n";

do {
    $continue = true;
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - set status\n";
    echo "6 - quit\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            display1($books);
            break;
        case 2:
            displayBook1($books);
            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 5:
            setStatus($books);
            break;
        case 6:
            echo "Goodbye!\n";
            $continue = false;
            break;
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };
} while ($continue == true);
