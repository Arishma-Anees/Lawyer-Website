<?php include 'includes/header.php'; ?>
<?php
include '../config.php';
$user_id = $_SESSION['user_id'];

// Get Stats
$articles_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM articles WHERE author_id=$user_id");
$total_articles = mysqli_fetch_assoc($articles_query)['count'];

$approved_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM articles WHERE author_id=$user_id AND status='approved'");
$approved_articles = mysqli_fetch_assoc($approved_query)['count'];
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-info">
            <h4><?php echo $total_articles; ?></h4>
            <p>Total Articles Submitted</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h4><?php echo $approved_articles; ?></h4>
            <p>Published Articles</p>
        </div>
    </div>
</div>

<div class="card">
    <h3>Welcome to Justitia!</h3>
    <p>Share your legal knowledge or experiences by submitting an article. All articles are reviewed by our admin team before publication.</p>
    <a href="submit_article.php" class="btn btn-primary" style="display: inline-block; width: fit-content; margin-top: 15px;">Submit an Article</a>
</div>

<?php include '../admin/includes/footer.php'; ?>
