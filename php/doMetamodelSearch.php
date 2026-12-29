<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Metamodel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
  <section class="card">

<?php
//require_once( "sparqllib.php" );
include 'global.php';
$qid = $_GET["qid"];
$regExp = $_GET["regex"];

//echo '<h1>'. $regExp.'</h1>';

$qid = $_GET["qid"];
if ($qid==1) {$sel1='selected';}
if ($qid==0) {$sel2='selected';}
?>
 <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="qid">Select :</label>
        <input type="text" id="regex" name="regex" value="<?php echo $regExp; ?>">
        <select name="qid" id="qid">
            <?php echo '<option value="1" '.$sel1.'>Abreviated namespaces</option>'?>
            <?php echo '<option value="0" '.$sel2.'>Full namespaces</option>'?>
        </select>
        
        <button type="submit">Submit</button>
</form>
    
<?php
//$regExp ='agam';
if ($regExp=='') {}
else {
$sparql ='Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT ?entity ?predicate ?lang ?text
WHERE {graph g:metamodel {
    ?entity ?predicate ?o  FILTER (regex(str(?entity), "'.$regExp.'", "i")).
    BIND( str(?o) AS ?text ) .
    BIND( LANG(?o) AS ?lang)
  }
} order by ?entity ?p ?o';

$result = sparql_query( $sparql );

if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

$fields = sparql_field_array( $result );

print "<p>Number of rows: ".sparql_num_rows( $result )." results.</p>";
print "<table class='example_table'>";
}
?>
<div class="table-wrap">
    <table>
        <thead>
        <tr>
<?php print "<tr>";
foreach( $fields as $field )
{
	print "<th>$field</th>";
}
?>
</tr>
  </thead>
 <tbody>
 
<?php

while( $row = sparql_fetch_array( $result ) )
{
    foreach( $fields as $field )
    {
        if ($field=='label') {$name = $row[$field]; }
    }
    print "<tr>";
	foreach( $fields as $field )
	{
	    $display= $row[$field];
	    if ($field=='entity') {
	        if ($qid==1) {$display=getAbrev($display);}
	        echo "<td><a href=oneEntity.php?qid=1&name=".str_replace(' ','_',$name)."&uri=".urlencode($row[$field]).">".$display."</a></td>";
	    }
	    elseif ($field=='predicate') {
	        if ($qid==1) {$display=getAbrev($display);}
	        print "<td>$display</td>";
	    }
	    else {print "<td>$display</td>"; }
	}
	print "</tr>";
}
?>
   </tbody>
 </table>
 </div>
</section>
<button onclick="location.href='indexMyth.php'" type="button">Home</button>
</main>
</body>
</html>
