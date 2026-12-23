<link rel="stylesheet" type="text/css" href="style.css">
<?php
require __DIR__ . '/connect.php';
?>
<h1>Books</h1>
<?php
if($stmt = $pdo->prepare("SELECT * FROM exam_books")){ 
		$stmt->execute();
		$books = $stmt->fetchAll();
}
?>

<forms>
	<label for="title">Title of the Book:</label><br>
    <input type="text" id="title" name="title"><br>
    <label for="page">Pages</label><br>
    <input type="number" id="page" name="page">
    <button>Submit</button>
</forms>

<h2>List of Books</h2>

<?php foreach ($books as $book) : ?>
	<div class="card">
		<?php echo htmlspecialchars($book['title']); ?>
		<?php echo htmlspecialchars($book['pages']); ?>
	</div>	
<?php endforeach; ?>	
