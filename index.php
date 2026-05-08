<?php
session_start();

// books data
$books = [
    ["id" => 1, "title" => "The Great Gatsby", "author" => "F. Scott Fitzgerald", "genre" => "Fiction", "year" => 1925, "pages" => 180],
    ["id" => 2, "title" => "A Brief History of Time", "author" => "Stephen Hawking", "genre" => "Science", "year" => 1988, "pages" => 212],
    ["id" => 3, "title" => "Steve Jobs", "author" => "Walter Isaacson", "genre" => "Biography", "year" => 2011, "pages" => 656],
    ["id" => 4, "title" => "Clean Code", "author" => "Robert Martin", "genre" => "Technology", "year" => 2008, "pages" => 431],
];

$genres = ["Fiction", "Non-Fiction", "Science", "History", "Biography", "Technology"];

$errors = [];
$submittedData = [];
$editMode = false;
$editId = null;

// check if edit mode
if (isset($_GET["edit_id"])) {
    $editId = (int)$_GET["edit_id"];
    $editMode = true;
    foreach ($books as $b) {
        if ($b["id"] == $editId) {
            $submittedData = $b;
            break;
        }
    }
}

// handle delete
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = (int)$_POST["delete_id"];
    $books = array_values(array_filter($books, function($b) use ($deleteId) {
        return $b["id"] != $deleteId;
    }));
    $_SESSION["success"] = "Book deleted successfully.";
    header("Location: index.php");
    exit;
}

// handle add or update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["title"])) {

    // sanitize inputs
    $submittedData["title"]  = htmlspecialchars(trim($_POST["title"]));
    $submittedData["author"] = htmlspecialchars(trim($_POST["author"]));
    $submittedData["genre"]  = htmlspecialchars(trim($_POST["genre"]));
    $submittedData["year"]   = htmlspecialchars(trim($_POST["year"]));
    $submittedData["pages"]  = htmlspecialchars(trim($_POST["pages"]));

    // validate title
    if ($submittedData["title"] === "") {
        $errors["title"] = "Title is required.";
    } elseif (strlen($submittedData["title"]) < 3 || strlen($submittedData["title"]) > 120) {
        $errors["title"] = "Title must be between 3 and 120 characters.";
    }

    // validate author - needs at least 2 words
    if ($submittedData["author"] === "") {
        $errors["author"] = "Author is required.";
    } else {
        $words = explode(" ", $submittedData["author"]);
        $wordCount = 0;
        foreach ($words as $w) {
            if ($w !== "") $wordCount++;
        }
        if ($wordCount < 2) {
            $errors["author"] = "Author must have first and last name.";
        }
    }

    // validate genre
    if ($submittedData["genre"] === "") {
        $errors["genre"] = "Genre is required.";
    } elseif (!in_array($submittedData["genre"], $genres)) {
        $errors["genre"] = "Please select a valid genre.";
    }

    // validate year
    $currentYear = (int)date("Y");
    if ($submittedData["year"] === "") {
        $errors["year"] = "Year is required.";
    } elseif (!ctype_digit($submittedData["year"]) || strlen($submittedData["year"]) != 4) {
        $errors["year"] = "Year must be a 4-digit number.";
    } elseif ((int)$submittedData["year"] < 1000 || (int)$submittedData["year"] > $currentYear) {
        $errors["year"] = "Year must be between 1000 and $currentYear.";
    }

    // validate pages
    if ($submittedData["pages"] === "") {
        $errors["pages"] = "Pages is required.";
    } elseif (!ctype_digit($submittedData["pages"]) || (int)$submittedData["pages"] <= 0) {
        $errors["pages"] = "Pages must be a positive number.";
    }

    // if no errors
    if (empty($errors)) {
        if (isset($_POST["edit_id"]) && $_POST["edit_id"] !== "") {
            // update existing book
            $updateId = (int)$_POST["edit_id"];
            foreach ($books as &$b) {
                if ($b["id"] == $updateId) {
                    $b["title"]  = $submittedData["title"];
                    $b["author"] = $submittedData["author"];
                    $b["genre"]  = $submittedData["genre"];
                    $b["year"]   = (int)$submittedData["year"];
                    $b["pages"]  = (int)$submittedData["pages"];
                    break;
                }
            }
            unset($b);
            $_SESSION["success"] = "Book updated successfully!";
        } else {
            // find max id
            $maxId = 0;
            foreach ($books as $b) {
                if ($b["id"] > $maxId) {
                    $maxId = $b["id"];
                }
            }
            $newId = $maxId + 1;

            $books[] = [
                "id"     => $newId,
                "title"  => $submittedData["title"],
                "author" => $submittedData["author"],
                "genre"  => $submittedData["genre"],
                "year"   => (int)$submittedData["year"],
                "pages"  => (int)$submittedData["pages"],
            ];
            $_SESSION["success"] = "Book added successfully!";
        }

        $submittedData = [];
        header("Location: index.php");
        exit;
    }
}

$successMsg = "";
if (isset($_SESSION["success"])) {
    $successMsg = $_SESSION["success"];
    unset($_SESSION["success"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Book Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">📚 My Book Library</h2>

    <?php if ($successMsg !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($successMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">

        <!-- form section -->
        <div class="col-md-4">
            <div class="card p-3 mb-4">
                <h5><?php echo $editMode ? "Edit Book" : "Add New Book"; ?></h5>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">Please fix the errors below.</div>
                <?php endif; ?>

                <form method="POST" action="<?php echo $editMode ? "index.php?edit_id=" . $editId : "index.php"; ?>">
                    <?php if ($editMode): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $editId; ?>">
                    <?php endif; ?>

                    <!-- title -->
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title"
                            class="form-control <?php echo isset($errors['title']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo isset($submittedData['title']) ? htmlspecialchars($submittedData['title']) : ''; ?>">
                        <?php if (isset($errors['title'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['title']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- author -->
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author"
                            class="form-control <?php echo isset($errors['author']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo isset($submittedData['author']) ? htmlspecialchars($submittedData['author']) : ''; ?>">
                        <?php if (isset($errors['author'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['author']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- genre -->
                    <div class="mb-3">
                        <label class="form-label">Genre</label>
                        <select name="genre" class="form-control <?php echo isset($errors['genre']) ? 'is-invalid' : ''; ?>">
                            <option value="">-- Select Genre --</option>
                            <?php foreach ($genres as $g): ?>
                                <option value="<?php echo htmlspecialchars($g); ?>"
                                    <?php echo (isset($submittedData['genre']) && $submittedData['genre'] == $g) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($g); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['genre'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['genre']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- year -->
                    <div class="mb-3">
                        <label class="form-label">Year</label>
                        <input type="text" name="year"
                            class="form-control <?php echo isset($errors['year']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo isset($submittedData['year']) ? htmlspecialchars($submittedData['year']) : ''; ?>">
                        <?php if (isset($errors['year'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['year']); ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- pages -->
                    <div class="mb-3">
                        <label class="form-label">Pages</label>
                        <input type="text" name="pages"
                            class="form-control <?php echo isset($errors['pages']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo isset($submittedData['pages']) ? htmlspecialchars($submittedData['pages']) : ''; ?>">
                        <?php if (isset($errors['pages'])): ?>
                            <div class="invalid-feedback"><?php echo htmlspecialchars($errors['pages']); ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <?php echo $editMode ? "Update Book" : "Add Book"; ?>
                    </button>
                    <?php if ($editMode): ?>
                        <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- table section -->
        <div class="col-md-8">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>Year</th>
                        <th>Pages</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['id']); ?></td>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo htmlspecialchars($book['genre']); ?></td>
                        <td><?php echo htmlspecialchars($book['year']); ?></td>
                        <td><?php echo htmlspecialchars($book['pages']); ?></td>
                        <td>
                            <a href="index.php?edit_id=<?php echo $book['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <!-- delete button opens modal -->
                            <button type="button" class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-id="<?php echo $book['id']; ?>"
                                data-title="<?php echo htmlspecialchars($book['title']); ?>">
                                Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete "<span id="bookTitle"></span>"?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="index.php">
                    <input type="hidden" name="delete_id" id="deleteBookId">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // pass book id and title to the modal
    const deleteModal = document.getElementById("deleteModal");
    deleteModal.addEventListener("show.bs.modal", function(event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute("data-id");
        const title = btn.getAttribute("data-title");
        document.getElementById("deleteBookId").value = id;
        document.getElementById("bookTitle").textContent = title;
    });
</script>

</body>
</html>
