<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update SCP Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
  </head>
  <body class="container">
      
      <?php include "connection.php"; 
      
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
      
            $row = [];
            
            if(isset($_GET['update']))
            {
                $id = $_GET['update'];
                $recordID = $connection->prepare("SELECT * FROM scp WHERE id = ?");
                
                if(!$recordID)
                {
                    echo "<div class='alert alert-danger'>Error retrieving record for editing</div>";
                    exit;
                }
                
                $recordID->bind_param("i", $id);
                
                if($recordID->execute())
                {
                    echo "<div class='alert alert-success'>Record ready for updating</div>";
                    $temp = $recordID->get_result();
                    $row = $temp->fetch_assoc();
                }
            }
            
            if(isset($_POST['update']))
            {
                $update = $connection->prepare("UPDATE scp SET item_number=?, subject=?, class=?, description=?, containment=?, reference=?, image=? WHERE id=?");
                $update->bind_param("sssssssi", $_POST['item_number'], $_POST['subject'], $_POST['class'], $_POST['description'], $_POST['containment'], $_POST['reference'], $_POST['image'], $_POST['id']);
                
                if($update->execute())
                {
                    echo "<div class='alert alert-success'>SCP Record Updated Successfully</div>";
                }
                else
                {
                   echo "<div class='alert alert-danger'>Error: {$update->error}</div>"; 
                }
            }
            
            // Fetch SCP items for the navbar
            $navResult = $connection->query("SELECT item_number FROM scp");
        ?>
        
    <nav class="navbar navbar-dark bg-dark mb-3">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">SCP Files</a>
            <ul class="navbar-nav d-flex flex-row gap-3 ms-3 me-auto mb-0">
                <?php if($navResult && $navResult->num_rows > 0): ?>
                    <?php while($link = $navResult->fetch_assoc()): ?> 
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?link=<?php echo $link['item_number']; ?>"><?php echo $link['item_number']; ?></a>
                    </li>
                    <?php endwhile; ?>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <button class="btn btn-dark mt-3"><a href="index.php" class="text-white text-decoration-none">Back to SCP Index</a></button>
      
    <h1 class="mt-3">Update SCP Record</h1>
    
    <div>
        <form method="post" action="update.php" class="form-group">
            <input type="hidden" name="id" value="<?php echo isset($row['id']) ? $row['id'] : '' ?>"> 
            
            <label>Item Number:</label><br>
            <input type="text" name="item_number" class="form-control" value="<?php echo isset($row['item_number']) ? $row['item_number'] : '' ?>"><br>
            
            <label>Subject:</label><br>
            <input type="text" name="subject" class="form-control" value="<?php echo isset($row['subject']) ? $row['subject'] : '' ?>"><br>
            
            <label>Object Class:</label><br>
            <input type="text" name="class" class="form-control" value="<?php echo isset($row['class']) ? $row['class'] : '' ?>"><br>
            
            <label>Description:</label>
            <textarea name="description" class="form-control" rows="5"><?php echo isset($row['description']) ? $row['description'] : '' ?></textarea><br>
            
            <label>Containment Procedures:</label>
            <textarea name="containment" class="form-control" rows="5"><?php echo isset($row['containment']) ? $row['containment'] : '' ?></textarea><br>
            
            <label>Reference:</label>
            <textarea name="reference" class="form-control" rows="3"><?php echo isset($row['reference']) ? $row['reference'] : '' ?></textarea><br>
            
            <label>Image Path:</label><br>
            <input type="text" name="image" class="form-control" value="<?php echo isset($row['image']) ? $row['image'] : '' ?>"><br><br>
            
            <input type="submit" name="update" class="btn btn-primary" value="Update SCP Record">
        </form>    
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>