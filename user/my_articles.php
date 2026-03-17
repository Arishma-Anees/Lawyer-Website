<?php include 'includes/header.php'; ?>
<?php
include '../config.php';
$user_id = $_SESSION['user_id'];
?>

<div class="table-container">
    <h3>My Articles</h3>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date Submitted</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM articles WHERE author_id=$user_id ORDER BY created_at DESC";
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $statusClass = 'status-pending';
                        if($row['status'] == 'approved') $statusClass = 'status-approved';
                        if($row['status'] == 'rejected') $statusClass = 'status-rejected';

                        echo "<tr>";
                        echo "<td>{$row['title']}</td>";
                        echo "<td>" . date('d M Y', strtotime($row['created_at'])) . "</td>";
                        echo "<td><span class='status-badge $statusClass'>" . ucfirst($row['status']) . "</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center'>You haven't submitted any articles yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../admin/includes/footer.php'; ?>
