<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add New SCP Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
  </head>
  <body class="container">
      
      <?php 
        error_reporting(E_ALL); 
        ini_set('display_errors', 1);
        include "connection.php";
        
        if(isset($_POST['submit']))
        {
            $insert = $connection->prepare(
                "INSERT INTO scp(item_number, subject, class, description, containment, reference, image) VALUES(?,?,?,?,?,?,?)"
            );
            $insert->bind_param("sssssss", $_POST['item_number'], $_POST['subject'], $_POST['class'], $_POST['description'], $_POST['containment'], $_POST['reference'], $_POST['image']);
            
            if($insert->execute())
            {
                echo "<div class='alert alert-success'>SCP Record Added Successfully</div>";
            }
            else
            {
                echo "<div class='alert alert-danger'>Error: {$insert->error}</div>";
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
      
    <h1 class="mt-3">Add New SCP Record</h1>
    
    <div>
        <form method="post" action="create.php" class="form-group">
            <label>Item Number:</label><br>
            <input type="text" name="item_number" placeholder="e.g. SCP-002" required class="form-control"><br>
            
            <label>Subject:</label><br>
            <input type="text" name="subject" placeholder="Subject name..." required class="form-control"><br>
            
            <label>Object Class:</label><br>
            <input type="text" name="class" placeholder="Euclid, Safe, Keter..." required class="form-control"><br>
            
            <label>Description:</label>
            <textarea name="description" class="form-control" placeholder="SCP description..." rows="5"></textarea><br>
            
            <label>Containment Procedures:</label>
            <textarea name="containment" class="form-control" placeholder="Special containment procedures..." rows="5"></textarea><br>
            
            <label>Reference:</label>
            <textarea name="reference" class="form-control" placeholder="Addendums, appendices, reports..." rows="3"></textarea><br>
            
            <label>Image Path:</label><br>
            <input type="text" name="image" placeholder="e.g. images/scp-002.jpg" class="form-control"><br>
            
            <input type="submit" name="submit" class="btn btn-primary" value="Add SCP Record">
        </form>    
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>