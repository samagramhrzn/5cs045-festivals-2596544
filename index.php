<?php 
require __DIR__ . '/connect.php';


try {
    $sql = 'SELECT festival_name,days,city_id AS festivals
            FROM exam_festivals
            INNER JOIN city_id ON exam_festuvals.exam_cities = exam_cities
            WHERE festivals_name >= ?
            ORDER BY city_id DESC' ;
            $stmt = $pdo->prepare($sql);

            $festivals = $stmt->fetchAll();

} catch (PDOException $e) {
    exit($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festivals</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
	<h1>Festivals</h1>

	   
	    	<form action="index.php" method="post">

                 festival_name <input type="text" name="name"><br>
                 days <input type="number" name="email"><br>
                 city_id <input type="number" name="email"><br>
                
                 <button type="submit">Submit</button>


	    </form>

    <div class="cards">
    	        <?php foreach ($festivals as $festival): ?>
    	        <div class="cards">
    	        
    	         
    	          <p>festival_name <?= htmlspecialchars($festival['festival_name']) ?></p>
    	          <p>days <?= htmlspecialchars($festival['days']) ?></p>
    	          <p>city_id <?= htmlspecialchars($festival['city_id']) ?></p>
    	         </div>
    	        <?php endforeach; ?>
  
   

    	 </div>
    	 </body>
   </html>


        
    	         

    	         
    	         

               












