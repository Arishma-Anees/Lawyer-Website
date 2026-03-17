<?php include 'includes/header.php'; ?>
<?php
include '../config.php';

// Handle Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $author_id = $_SESSION['user_id'];
    $image_path = '';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "uploads/" . time() . "_" . basename($_FILES["image"]["name"]);
        }
    }

    $sql = "INSERT INTO articles (author_id, title, content, image_path, status) VALUES ('$author_id', '$title', '$content', '$image_path', 'pending')";
    
    if(mysqli_query($conn, $sql)) {
         echo "<script>alert('Article submitted successfully! It is now pending approval.'); window.location.href='my_articles.php';</script>";
    } else {
         echo "<div class='alert alert-danger'>Error submitting article: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="card">
    <h3>Submit New Article</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label">Article Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label class="form-label">Featured Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="form-group">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="10" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit Article</button>
    </form>
</div>

<?php include '../admin/includes/footer.php'; ?>
