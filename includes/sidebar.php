<div class="col-md-4">

<!-- Search Widget -->

</div>

<!-- Categories Widget -->
<div class="card my-4">
    <h5 class="card-header">Categories</h5>
    <div class="card-body">
        <ul class="list-unstyled">
            <?php 
            $query = mysqli_query($con, "SELECT id, CategoryName FROM tblcategory");
            while ($row = mysqli_fetch_assoc($query)) { ?>
                <li>
                    <a href="category.php?catid=<?= htmlentities($row['id']) ?>">
                        <?= htmlentities($row['CategoryName']) ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>

<!-- Recent News Widget -->
<div class="card my-4">
    <h5 class="card-header">Recent News</h5>
    <div class="card-body">
        <ul class="mb-0">
            <?php
            $query = mysqli_query($con, "SELECT id, PostTitle FROM tblposts ORDER BY id DESC LIMIT 8");
            while ($row = mysqli_fetch_assoc($query)) { ?>
                <li>
                    <a href="news-details.php?nid=<?= htmlentities($row['id']) ?>">
                        <?= htmlentities($row['PostTitle']) ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>

</div>
