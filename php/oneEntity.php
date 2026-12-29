<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>one Entity</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
  <section class="card">
       
<?php
//require_once( "sparqllib.php" );
include 'global.php';
$uri = $_GET["uri"];
$name = $_GET["name"];
echo '<h1>'. $name.'</h1>' ;
echo '<h1>'. $uri.'</h1>' ;

$qid = $_GET["qid"];
if ($qid==1) {$sel1='selected';}
if ($qid==0) {$sel2='selected';}
?>
 <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <label for="qid">Select :</label>
        <select name="qid" id="qid">
            <?php echo '<option value="1" '.$sel1.'>Abreviated namespaces</option>'?>
            <?php echo '<option value="0" '.$sel2.'>Full namespaces</option>'?>
        </select>
        <input type="hidden" name="uri" value="<?php echo $uri; ?>">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <button type="submit">Submit</button>
</form>

<?php
$sparql ='prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
Prefix g: <http://www.semanticweb.org/mythologies/>
prefix gim: <http://www.semanticweb.org/mythologies/greek/immortal/> 
prefix rim: <http://www.semanticweb.org/mythologies/roman/immortal/> 
prefix gmo: <http://www.semanticweb.org/mythologies/greek/mortal/> 
prefix p: <http://www.semanticweb.org/mythologies/property#>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
select ?p ?o ?langs ?lbl ?range ?broader ?subClass
where {graph g:data {<'.$uri.'> ?p ?o  .
      OPTIONAL{?o skos:prefLabel ?lbl filter (langmatches(lang(?lbl), "en"))} }. 
      OPTIONAL {graph g:metamodel { ?p rdfs:range ?range  }} .
      OPTIONAL {graph g:metamodel { ?o skos:broader ?broader }}
      OPTIONAL { graph g:metamodel {?o rdfs:subClassOf ?subClass }}
      OPTIONAL { graph g:metamodel {?o skos:prefLabel ?lbl filter (langmatches(lang(?lbl), "en"))} }.  
      bind (lang(?o) as ?langs)
} ORDER BY DESC( ?p )';

$result = sparql_query( $sparql );

if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

//$fields = sparql_field_array( $result );

print "<p>Number of rows: ".sparql_num_rows( $result )." results.</p>";
print "<table class='example_table'>";
?>
<div class="table-wrap">
    <table>
        <thead>
        <tr>
<?php print "<tr>";
echo '<th>Predicate</th>';
echo '<th>object</th>'; 
echo '<th>lang</th>';
echo '<th>Label</th>';
//echo '<th>range</th>';
//echo '<th>broader</th>';
?>
        </tr>
        </thead>
 <tbody>
<?php
$display ='';
while( $row = sparql_fetch_array( $result ) )
{
	print "<tr>";
	if ($qid==1) {echo '<td>'.getAbrev($row["p"]).'</td>';}
	else {echo '<td>'.$row["p"].'</td>';}
	
	if ($qid==1 and str_starts_with($row["o"],"http://") ) {$display = getAbrev($row["o"]);} else {$display = $row["o"];}

	if ($row["p"] == 'http://www.w3.org/2004/02/skos/core#exactMatch') 
	{echo '<td><a href='.$row["o"].' target="_blank">'.$display.'</a></td>';}
	if ($row["p"] == 'http://www.semanticweb.org/mythologies/property#hasTheoiSource')
	{echo '<td><a href='.$row["o"].' target="_blank">'.$display.'</a></td>';}
	if ($row["p"] == 'http://www.w3.org/2004/02/skos/core#closeMatch' or $row["p"] == 'http://www.semanticweb.org/mythologies/property#livesIn'    )
	{echo '<td><a href=oneEntity.php?qid=1&name='.str_replace(' ','_',$row["lbl"]).'&uri='.urlencode($row["o"]).'>'.$display.'</a></td>';}
	elseif ( $row["range"] == 'http://www.w3.org/2004/02/skos/core#ConceptScheme')
	  {echo '<td><a href=getSchemes.php?qid=1&name='.str_replace(' ','_',$row["lbl"]).'&uri='.urlencode($row["o"]).'>'.$display.'</a></td>';}
	elseif ( $row["range"] == 'http://www.semanticweb.org/ontologies/mythologies#HumanNonhumanBeing')
	{echo '<td><a href=oneEntity.php?qid=1&name='.str_replace(' ','_',$row["lbl"]).'&uri='.urlencode($row["o"]).'>'.$display.'</a></td>';}
	elseif ( $row["subClass"] != '')
	{ echo "<td><a href=getConcepts.php?qid=1&uri=".urlencode($row["o"])."&name=". str_replace(' ','_',$row["lbl"]). ">".$display."</a></td>";}
	elseif ( $row["broader"] == 'http://www.semanticweb.org/ontologies/mythologies#Immortel')
	{ echo "<td><a href=getConcepts.php?qid=1&uri=".urlencode($row["o"])."&name=". str_replace(' ','_',$row["lbl"]). ">".$display."</a></td>";}
	else {	echo '<td>'.$display.'</td>';};
	
	if ($row["langs"]=='') {echo '<td>.</td>';}
	else {echo '<td>'.$row["langs"].'</td>';};
	
	if ($row["lbl"]=='') {echo '<td>--</td>';}
	else {echo '<td>'.$row["lbl"].'</td>';};
	
	//echo '<td>'.$row["range"].'</td>';
	//echo '<td>'.$row["broader"].'</td>';
	//echo '<td>'.$row["subClass"].'</td>';
	print "</tr>";
}
?>
  </tbody>
 </table>
</div>
 
 <table><tr><th>object</th><th>label</th><th>label French</th><th>predicate</th><th>Subject</th></tr>
<?php  
 $sparql='prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
Prefix g: <http://www.semanticweb.org/mythologies/>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
select ?p ?s ?lbl ?lblFr ?range
where {graph g:data {?s ?p <'.$uri.'> . 
    OPTIONAL{?s skos:prefLabel ?lbl filter (langmatches(lang(?lbl), "en"))} .
    OPTIONAL{?s skos:prefLabel ?lblFr filter (langmatches(lang(?lblFr), "fr"))} }.
    OPTIONAL {graph g:metamodel { ?p rdfs:range ?range  }} .
} ORDER BY DESC( ?p )';
 $result = sparql_query( $sparql );
 
 if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }
 
 $display = $displayp ='';
 while( $row = sparql_fetch_array( $result ) )
 {
     print "<tr>";
     if ($qid==1 ) {$display = getAbrev($row["s"]);} else {$display = $row["s"];}
     echo '<td>'.$display.'</td>';
     echo '<td>'.$row["lbl"].'</td>';
     echo '<td>'.$row["lblFr"].'</td>';
     if ($qid==1 ) {$displayp = getAbrev($row["p"]);} else {$displayp = $row["p"];}
     echo '<td>'.$displayp.'</td>';
     echo '<td>'.$name.'</td>';
 }
 echo '</table>';
 ?>
 </table>

</section>
<button onclick="location.href='indexMyth.php'" type="button">Home</button>
</main>
</body>
</html>
