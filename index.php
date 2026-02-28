<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>To-Do App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>My To-Do List</h1>

    <form action="add.php" method="POST">
        <input type="text" name="task" placeholder="Enter new task..." required>
        <button type="submit">Add</button>
    </form>

    <ul>
        <?php
        $result = $conn->query("SELECT * FROM todos ORDER BY id DESC");

        while($row = $result->fetch_assoc()){
        ?>
            <li class="<?php echo $row['status']; ?>">
                <?php echo $row['task']; ?>

                <div class="actions">

                    <?php if($row['status']=="pending"){ ?>
                        <a href="update.php?id=<?php echo $row['id']; ?>&status=completed">✔</a>
                    <?php } else { ?>
                        <a href="update.php?id=<?php echo $row['id']; ?>&status=pending">↺</a>
                    <?php } ?>

                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete">✖</a>

                </div>
            </li>
        <?php } ?>
    </ul>

</div>

</body>
</html>