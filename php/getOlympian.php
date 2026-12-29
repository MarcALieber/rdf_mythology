<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>get Olympian gods</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
  <section class="card">
       <h1>list of Olympian Gods and Goddess</h1>
<?php
  $qid = $_GET["qid"];
  if ($qid==1) {$sel1='selected';}
  if ($qid==0) {$sel2='selected';} 
?>       
<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="get">
        <label for="qid">Select :</label>
        <select name="qid" id="qid">
            <?php echo '<option value="1" '.$sel1.'>Abreviated namespaces</option>'?>
            <?php echo '<option value="0" '.$sel2.'>Full namespaces</option>'?>
        </select>
        <button type="submit">Submit</button>
    </form>
           
<?php
include 'global.php';

$sparql ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
prefix : <http://www.semanticweb.org/ontologies/mythologies#>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT ?god ?group ?label ?wikidata
WHERE {graph g:data {
 ?god a :Olympian;
  OPTIONAL {?god a ?group . FILTER(?group = :OlympianGod || ?group = :OlympianGoddess)  }
  OPTIONAL {?god skos:prefLabel ?label filter (langmatches(lang(?label), "en")) }
  OPTIONAL {?god skos:exactMatch ?wikidata . FILTER(regex(str(?wikidata), "www.wikidata.org" ) )}
  }} order by ?group ?god
';

$result = sparql_query( $sparql );

if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

$fields = sparql_field_array( $result );

//$name1 =sparql_field_name( $result, 0 );
//print 'field name 0:'.$name1;
//echo  var_dump($result );
//$array1 = sparql_field_array( $result ); 
//echo  '<p>Var Dump2:'.var_dump($array1 ).'</p><br/>';

print "<p>Number of rows: ".sparql_num_rows( $result )." results.</p>";
print "<table class='example_table'>";
?>
<div class="table-wrap">
    <table>
        <thead>
         <tr>
<?php 
foreach( $fields as $field )
{
	print "<th>$field</th>";
}
?>
</tr>
  </thead>
 <tbody>
<?php
$display ='';
while( $row = sparql_fetch_array( $result ) )
{
    //$array1 = sparql_field_array( $result );
	print "<tr>";
	if ($qid==1) {
	foreach( $fields as $field )
	{
	    $display = getAbrev($row[$field]);
	    if ($field=='group') { 
	        if ($row["label"]== 'Zeus') {echo '<td>**** '.$display.'</td>';}
	        else {echo '<td>'.$display.'</td>';}}
	     elseif ($field=='god') {
	         echo '<td><a href=oneEntity.php?qid=1&name='.str_replace(' ','_',$row["label"]).'&uri='.urlencode($row[$field]).'>'.$display.'</a></td>';}
	     elseif ($field=='wikidata') {print "<td><a href=$row[$field] target=\"_blank\">$display</a></td>";}
	     else {	print "<td>$row[$field]</td>";}
	//print  "<td>var_dump($field)</td>";
	}}
	else {foreach( $fields as $field )
	{
	    $display = $row[$field];
	    if ($field=='group') {
	        if ($row["label"]== 'Zeus') {echo '<td>**** '.$row[$field].'</td>';}
	        else {echo '<td>'.$row[$field].'</td>';}}
	        elseif ($field=='god') {
	            //echo '<td>'.$row[$field].'</td>';}
	            echo '<td><a href=oneEntity.php?qid=1&name='.str_replace(' ','_',$row["label"]).'&uri='.urlencode($row[$field]).'>'.$display.'</a></td>';}
	        elseif ($field=='wikidata') {print "<td><a href=$row[$field] target=\"_blank\">$row[$field]</a></td>";}
            else {	print "<td>$row[$field]</td>";}
	}}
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