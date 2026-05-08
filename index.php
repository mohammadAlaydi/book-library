<?php
session_start();

$books = [
    ["id" => 1, "title" => "The Great Gatsby", "author" => "F. Scott Fitzgerald", "genre" => "Fiction", "year" => 1925, "pages" => 180],
    ["id" => 2, "title" => "A Brief History of Time", "author" => "Stephen Hawking", "genre" => "Science", "year" => 1988, "pages" => 212],
    ["id" => 3, "title" => "Steve Jobs", "author" => "Walter Isaacson", "genre" => "Biography", "year" => 2011, "pages" => 656],
    ["id" => 4, "title" => "Clean Code", "author" => "Robert Martin", "genre" => "Technology", "year" => 2008, "pages" => 431],
];

$errors = [];
$successMsg = "";

if (isset($_SESSION['success'])) {
    $successMsg = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_GET['delete_id'])) {
    $del = $_GET['delete_id'];
    foreach ($books as $k => $b) {
        if ($b['id'] == $del) {
            unset($books[$k]);
        }
    }
    
    $books = array_values($books);
    $_SESSION['success'] = "Book deleted!";
    header("Location: index.php");
    exit;
}

$edit_id = "";
$t = "";
$a = "";
$g = "";
$y = "";
$p = "";

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $t = $_POST['title'];
    $a = $_POST['author'];
    $g = $_POST['genre'];
    $y = $_POST['year'];
    $p = $_POST['pages'];

    if (empty($t)) {
        $errors[] = "Title is required";
    } elseif (strlen($t) < 3 || strlen($t) > 120) {
        $errors[] = "Title should be 3-120 chars";
    }

    if (empty($a)) {
        $errors[] = "Author is required";
    } elseif (strpos(trim($a), " ") === false) {
        $errors[] = "Author must have 2 words";
    }

    if (empty($g)) {
        $errors[] = "Select a genre";
    }

    if (empty($y)) {
        $errors[] = "Year is required";
    } elseif (!is_numeric($y) || $y < 1000 || $y > 2026) {
        $errors[] = "Invalid year";
    }

    if (empty($p)) {
        $errors[] = "Pages is required";
    } elseif (!is_numeric($p) || $p <= 0) {
        $errors[] = "Invalid pages";
    }

    if (count($errors) == 0) {
        if (!empty($_POST['edit_id'])) {
            
            foreach ($books as $k => $b) {
                if ($b['id'] == $_POST['edit_id']) {
                    $books[$k]['title'] = $t;
                    $books[$k]['author'] = $a;
                    $books[$k]['genre'] = $g;
                    $books[$k]['year'] = $y;
                    $books[$k]['pages'] = $p;
                }
            }
            $_SESSION['success'] = "Updated successfully";
        } else {
            
            $new_id = 1;
            foreach ($books as $b) {
                if ($b['id'] >= $new_id) {
                    $new_id = $b['id'] + 1;
                }
            }
            
            $books[] = [
                "id" => $new_id,
                "title" => $t,
                "author" => $a,
                "genre" => $g,
                "year" => $y,
                "pages" => $p
            ];
            $_SESSION['success'] = "Added successfully";
        }
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f4f4;">

<div class="container mt-5">
    <h2>Book Library</h2>

    <?php if ($successMsg != "") { ?>
        <div class="alert alert-success"><?php echo $successMsg; ?></div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $e) { echo "<li>$e</li>"; } ?>
            </ul>
        </div>
    <?php } ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3">
                <form method="post" action="index.php">
                    <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
                    
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $t; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Author</label>
                        <input type="text" name="author" class="form-control" value="<?php echo $a; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Genre</label>
                        <select name="genre" class="form-control">
                            <option value="">Select...</option>
                            <option value="Fiction" <?php if($g == "Fiction") echo "selected"; ?>>Fiction</option>
                            <option value="Non-Fiction" <?php if($g == "Non-Fiction") echo "selected"; ?>>Non-Fiction</option>
                            <option value="Science" <?php if($g == "Science") echo "selected"; ?>>Science</option>
                            <option value="History" <?php if($g == "History") echo "selected"; ?>>History</option>
                            <option value="Biography" <?php if($g == "Biography") echo "selected"; ?>>Biography</option>
                            <option value="Technology" <?php if($g == "Technology") echo "selected"; ?>>Technology</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Year</label>
                        <input type="text" name="year" class="form-control" value="<?php echo $y; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Pages</label>
                        <input type="text" name="pages" class="form-control" value="<?php echo $p; ?>">
                    </div>
                    <input type="submit" value="Save" class="btn btn-primary">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <table class="table table-bordered bg-white">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Year</th>
                    <th>Pages</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($books as $book) { ?>
                <tr>
                    <td><?php echo $book['id']; ?></td>
                    <td><?php echo $book['title']; ?></td>
                    <td><?php echo $book['author']; ?></td>
                    <td><?php echo $book['genre']; ?></td>
                    <td><?php echo $book['year']; ?></td>
                    <td><?php echo $book['pages']; ?></td>
                    <td>
                        <a href="index.php?edit_id=<?php echo $book['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="index.php?delete_id=<?php echo $book['id']; ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
