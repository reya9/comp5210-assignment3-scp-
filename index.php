<?php error_reporting(E_ALL); ini_set('display_errors', 1); ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SCP Foundation CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
  </head>
  <body class="container">
      
      <?php include "connection.php"; ?>
      
<nav class="navbar navbar-dark bg-dark mb-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">SCP Files</a>
        <ul class="navbar-nav d-flex flex-row gap-3 ms-3 me-auto mb-0">
            <?php if(!empty($result)): ?>
                <?php foreach($result as $link): ?> 
                <li class="nav-item">
                    <a class="nav-link" href="index.php?link=<?php echo $link['item_number']; ?>"><?php echo $link['item_number']; ?></a>
                </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</nav>
      
      <button class="btn btn-dark"><a href="create.php" class="text-white text-decoration-none">Add New SCP Record</a></button>
      
    <h1>SCP Foundation Database</h1>
    
    <div>
        <?php
        
            if(isset($_GET['link']))
            {
               $item = $_GET['link'];
               
               $stmt = $connection->prepare("SELECT * FROM scp WHERE item_number = ?");
               $stmt->bind_param("s", $item);
               
               if($stmt->execute())
               {
                   $record = $stmt->get_result();
                   $array = $record->fetch_assoc();
                   
                   $update = "update.php?update=" . $array['id'];
                   $delete = "index.php?delete=" . $array['id'];
                   
                
                   echo "
                     <div class='p-3 border shadow rounded'>
                         <h3>{$array['item_number']}</h3>
                         <h4>Object Class: {$array['class']}</h4>
                         <p class='text-center'><img class='img-fluid' src='{$array['image']}' alt='{$array['item_number']}'></p>
                         <h5>Special Containment Procedures:</h5>
                         <div>" . nl2br($array['containment']) . "</div>
                         <h5>Description:</h5>
                         <div>" . nl2br($array['description']) . "</div>
                         <h5>Reference:</h5>
                         <div>" . nl2br($array['reference']) . "</div>
                     </div>    

                    <p class='text-center mt-3'>
                         <a href='{$update}' class='btn btn-warning'>Update Record</a>
                         <a href='{$delete}' class='btn btn-danger'>Delete Record</a>
                    </p>
                    ";
               }
               else
               {
                   echo "<p class='alert alert-danger'>No record found</p>";
               }
            }
            else
            {
                echo "
                    <div class='p-3 border shadow rounded'>
                        <h2>Welcome to the SCP Foundation</h2>
                        <p>Secure. Contain. Protect.</p>
                        <p>Use the menu above to browse SCP entries</p>
                    </div>
                ";
            }
            
            if(isset($_GET['delete']))
            {
                $delID = $_GET['delete'];
                $delete = $connection->prepare("DELETE FROM scp WHERE id=?");
                $delete->bind_param("i", $delID);
                
                if($delete->execute())
                {
                    echo "<div class='alert alert-primary'>SCP Record Deleted</div>";
                }
                else
                {
                     echo "<div class='alert alert-danger'>Error: {$delete->error}</div>";
                }
            }
            
        ?>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>