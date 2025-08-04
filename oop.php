<?php

class Book {

    // Private properties
    private $title;
    private $availableCopies;

    public function __construct($title, $availableCopies) {
        $this->title = $title;
        $this->availableCopies = $availableCopies;
    }

    // Get book title
    public function getTitle() {
        return $this->title;
    }

    // Get available copies
    public function getAvailableCopies() {
        return $this->availableCopies;
    }

    // Borrow a book
    public function borrowBook() {
        if ($this->availableCopies > 0) {
            $this->availableCopies--;
            return true;
        } else {
            echo "No copies left for '{$this->title}'\n";
            return false;
        }
    }

    // Return a book
    public function returnBook() {
        $this->availableCopies++;
    }
}

class Member {

    // Private property
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    // Get member name
    public function getName() {
        return $this->name;
    }

    // Borrow a book
    public function borrowBook(Book $book) {
        if ($book->borrowBook()) {
            echo "{$this->name} has borrowed '{$book->getTitle()}'\n";
        }
    }

    // Return a book
    public function returnBook(Book $book) {
        $book->returnBook();
        echo "{$this->name} has returned '{$book->getTitle()}'\n";
    }
}

// === Usage ===

// Create 2 books
$book1 = new Book("The Great Gatsby", 5);
$book2 = new Book("To Kill a Mockingbird", 3);

// Create 2 members
$member1 = new Member("John Doe");
$member2 = new Member("Jane Smith");

// Member 1 borrows book 1
$member1->borrowBook($book1);

// Member 2 borrows book 2
$member2->borrowBook($book2);

// Display available copies
echo "\nAvailable Copies of '{$book1->getTitle()}': " . $book1->getAvailableCopies() . "\n";
echo "Available Copies of '{$book2->getTitle()}': " . $book2->getAvailableCopies() . "\n";

?>
