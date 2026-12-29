<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>get Entities</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
  <section class="card">

<?php
//require_once( "sparqllib.php" );
include 'global.php';

$uriClass = $_GET["uri"];
$nameClass = $_GET["name"];
$nameClass1 = str_replace('_',' ',$nameClass);
echo '<h1>'. $uriClass.'</h1><h1>'.$nameClass1 .'</h1>' ;
$qid = $_GET["qid"];
//if ($qid='') {$qid =1;}
if ($qid==1) {$sel1='selected';}
if ($qid==0) {$sel2='selected';}
?>
 <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="qid">Select :</label>
        <select name="qid" id="qid">
            <?php echo '<option value="1" '.$sel1.'>Abreviated namespaces</option>'?>
            <?php echo '<option value="0" '.$sel2.'>Full namespaces</option>'?>
        </select>
        <input type="hidden" name="uri" value="<?php echo $uriClass; ?>">
        <input type="hidden" name="name" value="<?php echo $nameClass; ?>">
        <button type="submit">Submit</button>
</form>
    
<?php

$sparql ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
prefix : <http://www.semanticweb.org/ontologies/mythologies#>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT ?entity ?label ?labelFrench ?wikidata ?description
WHERE {graph g:data {
  ?entity a <'.$uriClass.'> . 
  OPTIONAL {?entity skos:exactMatch ?wikidata . FILTER(regex(str(?wikidata), "www.wikidata.org" ) )  }
  OPTIONAL {?entity skos:prefLabel ?label filter (langmatches(lang(?label), "en")) }
  OPTIONAL {?entity skos:prefLabel ?labelFrench filter (langmatches(lang(?labelFrench), "fr")) }
  OPTIONAL {?entity skos:definition ?description filter (langmatches(lang(?description), "en")) }
  }} order by ?entity
';

$result = sparql_query( $sparql );

if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

$fields = sparql_field_array( $result );

print "<p>Number of rows: ".sparql_num_rows( $result )." results.</p>";
print "<table class='example_table'>";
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
	    if ($field=='wikidata' and $display) {
	         if ($qid==1) {$display=getAbrev($display);}
	         print "<td><a href=$row[$field] target=\"_blank\">$display</a></td>";}
	    elseif ($field=='entity') {
	        if ($qid==1) {$display=getAbrev($display);}
	        echo "<td><a href=oneEntity.php?qid=1&name=".str_replace(' ','_',$name)."&uri=".urlencode($row[$field]).">".$display."</a></td>";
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
