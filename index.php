<?php
session_start();

// books array
$books = [
    ["id" => 1, "title" => "The Great Gatsby", "author" => "F. Scott Fitzgerald", "genre" => "Fiction", "year" => 1925, "pages" => 180],
    ["id" => 2, "title" => "A Brief History of Time", "author" => "Stephen Hawking", "genre" => "Science", "year" => 1988, "pages" => 212],
    ["id" => 3, "title" => "Steve Jobs", "author" => "Walter Isaacson", "genre" => "Biography", "year" => 2011, "pages" => 656],
    ["id" => 4, "title" => "Clean Code", "author" => "Robert Martin", "genre" => "Technology", "year" => 2008, "pages" => 431],
];

$msg = "";
$successMsg = "";

if (isset($_SESSION['msg'])) {
    $successMsg = $_SESSION['msg'];
    unset($_SESSION['msg']); // remove it
}

// delete book
if (isset($_GET['del'])) {
    $d = $_GET['del'];
    foreach ($books as $key => $value) {
        if ($value['id'] == $d) {
            unset($books[$key]);
        }
    }
    
    $books = array_values($books); // fix array keys
    $_SESSION['msg'] = "Book is deleted";
    header("Location: index.php");
    exit();
}

$edit_id = "";
$t = "";
$a = "";
$g = "";
$y = "";
$p = "";

// get data for edit
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    foreach ($books as $b) {
        if ($b['id'] == $edit_id) {
            $t = $b['title'];
            $a = $b['author'];
            $g = $b['genre'];
            $y = $b['year'];
            $p = $b['pages'];
        }
    }
}

// if user clicked save
if (isset($_POST['save_btn'])) {
    $t = $_POST['title'];
    $a = $_POST['author'];
    $g = $_POST['genre'];
    $y = $_POST['year'];
    $p = $_POST['pages'];

    // validation
    if ($t == "") {
        $msg .= "Title is required!<br>";
    } 

    if ($a == "") {
        $msg .= "Author is empty!<br>";
    } elseif (strpos($a, " ") == false) {
        $msg .= "Author name must be 2 words<br>";
    }

    if ($g == "") {
        $msg .= "Please choose genre<br>";
    }

    if ($y == "") {
        $msg .= "Year is required<br>";
    } elseif (!is_numeric($y)) {
        $msg .= "Year must be number<br>";
    }

    if ($p == "") {
        $msg .= "Pages empty<br>";
    }

    // if no errors
    if ($msg == "") {
        if ($_POST['edit_id'] != "") {
            // edit mode
            foreach ($books as $key => $b) {
                if ($b['id'] == $_POST['edit_id']) {
                    $books[$key]['title'] = $t;
                    $books[$key]['author'] = $a;
                    $books[$key]['genre'] = $g;
                    $books[$key]['year'] = $y;
                    $books[$key]['pages'] = $p;
                }
            }
            $_SESSION['msg'] = "Book updated";
        } else {
            // add new book
            $n_id = 1;
            foreach ($books as $b) {
                if ($b['id'] >= $n_id) {
                    $n_id = $b['id'] + 1;
                }
            }
            
            $books[] = [
                "id" => $n_id,
                "title" => $t,
                "author" => $a,
                "genre" => $g,
                "year" => $y,
                "pages" => $p
            ];
            $_SESSION['msg'] = "Book added";
        }
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Library Assignment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: lightgray; }
.myform { background: white; padding: 20px; border-radius: 5px; }
</style>
</head>
<body>

<br>
<div class="container">
    <h1 style="color: darkblue;">My Books</h1>
    <hr>

    <?php if ($successMsg != "") { echo "<div class='alert alert-success'>$successMsg</div>"; } ?>

    <?php if ($msg != "") { echo "<div class='alert alert-danger'>$msg</div>"; } ?>

    <div class="row">
        <div class="col-md-4">
            <div class="myform">
                <h3>Add / Edit Book</h3>
                <form action="index.php" method="POST">
                    <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
                    
                    <label>Book Title:</label><br>
                    <input type="text" name="title" value="<?php echo $t; ?>" class="form-control"><br>
                    
                    <label>Author Name:</label><br>
                    <input type="text" name="author" value="<?php echo $a; ?>" class="form-control"><br>
                    
                    <label>Genre:</label><br>
                    <select name="genre" class="form-control">
                        <option value="">-- select --</option>
                        <option value="Fiction" <?php if($g == "Fiction") echo "selected"; ?>>Fiction</option>
                        <option value="Science" <?php if($g == "Science") echo "selected"; ?>>Science</option>
                        <option value="Biography" <?php if($g == "Biography") echo "selected"; ?>>Biography</option>
                        <option value="Technology" <?php if($g == "Technology") echo "selected"; ?>>Technology</option>
                    </select><br>
                    
                    <label>Release Year:</label><br>
                    <input type="text" name="year" value="<?php echo $y; ?>" class="form-control"><br>
                    
                    <label>Number of pages:</label><br>
                    <input type="text" name="pages" value="<?php echo $p; ?>" class="form-control"><br>
                    
                    <input type="submit" name="save_btn" value="Save Book" class="btn btn-primary">
                    <a href="index.php">Cancel</a>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <table class="table table-striped" style="background: white;">
                <thead>
                <tr>
                    <th>id</th>
                    <th>title</th>
                    <th>author</th>
                    <th>genre</th>
                    <th>year</th>
                    <th>pages</th>
                    <th>options</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($books as $book) { ?>
                <tr>
                    <td><?php echo $book['id']; ?></td>
                    <td><?php echo $book['title']; ?></td>
                    <td><?php echo $book['author']; ?></td>
                    <td><?php echo $book['genre']; ?></td>
                    <td><?php echo $book['year']; ?></td>
                    <td><?php echo $book['pages']; ?></td>
                    <td>
                        <a href="index.php?edit=<?php echo $book['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                        <a href="index.php?del=<?php echo $book['id']; ?>" onclick="return confirm('delete this?')" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
