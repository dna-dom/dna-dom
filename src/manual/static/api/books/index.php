<?php
// dna-dom ~~ MIT License
// Books API
// Example:
//    HTTP GET https://dna-dom.org/api/books/3
//    Response 200 OK
//    content-type: application/json
//    {"id":3,"title":"Howdy HTML5","author":"Ed"}

// Request
$id = basename($_SERVER["REQUEST_URI"]);

// Database
$books = [
   ["id" => 1, "title" => "Go JavaScript", "author" => "Jake"],
   ["id" => 2, "title" => "Styling CSS3",  "author" => "Abby"],
   ["id" => 3, "title" => "Howdy HTML5",   "author" => "Ed"],
   ];

// Resource
if ($id == "books")  //GET all books
   $resource = $books;
elseif ($id > 0 && $id <= count($books))  //GET book by ID
   $resource = $books[$id - 1];
else
   $resource = ["error" => true, "code" => "not-found", "message" => "Resource not found"];

// Response
$origin = isset($_SERVER["HTTP_ORIGIN"]) ? $_SERVER["HTTP_ORIGIN"] : "*";
header("access-control-allow-headers: Origin, X-Requested-With, Content-Type, Accept");
header("access-control-allow-origin: " . $origin);
header("content-type: application/json");
echo json_encode($resource);
?>
