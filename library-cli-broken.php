<?php

$books = [
    1 => [
        'title' => 'The Great Gatsby',
        'author' => 'F. Scott Fitzgerald',
        'status' => 'available'
    ],
    2 => [
        'title' => '1984',
        'author' => 'George Orwell',
        'status' => 'not available'
    ],
    3 => [
        'title' => 'Pride and Prejudice',
        'author' => 'Jane Austen',
        'status' => 'not available'
    ]
];

class Books{
    public $title;
    public $author;
    public $status = "available";

    public function setTitle(){
         $this->title = $title;
    }
    public function setAuthor(){
        $this->author = $author;
    }
    public function setStatus(){
        $this->status = $status;
    }
}


function showAllBooks(&$books) {
    foreach ($books as $id => $book) {
        displayBook($id, $book);
    }
}

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $status = "available";
    $books[] = ['title' => $title, 'author' => $author, 'status' => $status];
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayBook($id, $book) {
    echo "ID: {$id} // Title: ". $book['title'] . " // Author: " . $book['author']. "// Status: ". $book['status'] . "\n\n";
}

function setStatus($id, &$books){
     $newstatus = readline("Set status(available/not available): ");
     if ($newstatus == 'available'){
        ($books['status'] = $newstatus);
         echo("!--- Status set ---! \n");
     }
     elseif ($newstatus == "not available"){
         ($books['status'] = $newstatus);
          echo("!--- Status set ---! \n");
     }
     else{
        echo ("!--- Please set a VALID status ---!\n");
     }
}


echo "\n\nWelcome to the Library\n";
do {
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
           showAllBooks($books);

           echo("!--- All books shown ---! \n");
            break;
        case 2:
            $id = readline("Enter book id: ");
            displayBook($id, $books[$id]);
            
            echo("!--- Book shown ---! \n");
            break;
        case 3:
            addBook($books);

            echo("!--- New book added ---! \n");
            break;
        case 4:
            deleteBook($books);

            echo("!--- Book deleted ---! \n");
            break;
        case 5:
            $id = readline("Enter book id: ");
            setStatus($id, $books[$id]);
            break;
        case 6:
            echo "Goodbye!\n";
            exit;
        case 13:
            print_r($books);
            break;
        default:
            echo "Invalid choice\n";
    };

} while (true);