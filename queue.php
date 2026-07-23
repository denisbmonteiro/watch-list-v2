<?php include 'header.php';?>

	<div class="container body-content">
		<div class="jumbotron col-md-12">
			<h2>Queue</h2>
		</div>

		<div class="jumbotron col-md-12">
			<?php
				$filename = 'appdata/queue.txt';
				
				if (!file_exists($filename)) {
					echo "<h3 align='center'>Data file is missing!</h3>";
				} else {				
					$file = file($filename);
					
					natsort($file);
							
					$i = 0;
							
					echo "<table class='table table-condensed table-striped table-bordered'>";
						echo "<tr>";
							echo "<td width='5%'><div align='center'><strong>#</strong></div></td>";
							echo "<td width='80%'><div align='center'><strong>Title</strong></div></td>";
							echo "<td width='15%'><div align='center'><strong>Type</strong></div></td>";
						echo "</tr>";
					
						foreach($file as $line)
						{
							$i++;
							
							list($name, $type) = explode("_", $line);
					
							echo "<tr>";
								echo "<td align='center'>$i</td>";
								echo "<td align='left'>$name</td>";
								echo "<td align='center'>$type</td>";
							echo "</tr>";
						}
					echo "</table>";
				}
			?>
		</div>
	</div>

<?php include 'footer.php';?>