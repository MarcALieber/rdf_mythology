<?php
require_once('mainTree.php');
include 'global.php';

$top ='http://www.w3.org/2004/02/skos/core#Concept';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["top"])) {
        $top = "noName";
    } else {
        $top = check_input($_POST["top"]);
    }
}

$sparql ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
select ?class ?label ?subClassOf (count(distinct ?subsubClass) as ?cnt1) (count(distinct ?ent) as ?cnt)
where {graph g:metamodel {?class rdfs:subClassOf+ <'.$top.'>; rdfs:subClassOf ?subClassOf .
    OPTIONAL {?subsubClass rdfs:subClassOf ?class }
       OPTIONAL {?class skos:prefLabel ?label filter (langmatches(lang(?label), "en")) }.
       OPTIONAL {graph g:data {?ent a ?class}}
}
} group by ?class ?label ?subClassOf 
order by ?subClassOf';

$sparql2 ='prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
Prefix g: <http://www.semanticweb.org/mythologies/>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
select ?class ?label ?subClassOf (count(distinct ?subsubClass) as ?cnt1) (count(distinct ?ent) as ?cnt)
where {graph g:metamodel {?class rdfs:subClassOf+ <http://www.w3.org/2004/02/skos/core#ConceptScheme>; rdfs:subClassOf ?subClassOf .
    OPTIONAL {?subsubClass rdfs:subClassOf ?class }
       OPTIONAL {?class skos:prefLabel ?label filter (langmatches(lang(?label), "en")) }.
       OPTIONAL {graph g:data {?ent skos:inScheme ?class}}
}
} group by ?class ?label ?subClassOf 
order by ?subClassOf';

$scheme ='http://www.w3.org/2004/02/skos/core#ConceptScheme';

if ($top==$scheme) {$result = sparql_query( $sparql2 );}
else {$result = sparql_query( $sparql );}

if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

//print_r($result);

$fields = sparql_field_array( $result );
//Fields Array ( [0] => class [1] => label [2] => subClassOf [3] => cnt1 [4] => cnt ) 
$mythologyArray = array();
while( $row = sparql_fetch_array( $result ) )
{
    $name= '';
    $cnt=0;
    $cnt1=0;
    $subClassOf='';
    $link = 'asss';
    foreach( $fields as $field ) {
        if ($field=='class') {$class = $row[$field];}
        elseif ($field=='label') {$name = $row[$field];}
        elseif ($field=='cnt') {$cnt = $row[$field];}
        elseif ($field=='cnt1') {$cnt1 = $row[$field];}
        elseif ($field=='subClassOf') {$subClassOf = $row[$field];}
    }
    if ($name=="") {$name='??????';};
    if ($cnt>0) {$name=$name.' ('.$cnt.')';};
    
    //if ($top=='http://www.w3.org/2004/02/skos/core#ConceptScheme') {}
    if ($cnt>0 and $top!=$scheme) 
       {$link="<a href=getConcepts.php?qid=1&uri=".urlencode($class)."&name=". str_replace(' ','_',$name). ">".$name."</a>";} 
       elseif ($cnt>0 and $top==$scheme)
       {$link="<a href=getSchemes.php?qid=1&uri=".urlencode($class)."&name=". str_replace(' ','_',$name). ">".$name."</a>";}
    else {$link=$name;};
    // if cnt=0 no link to getConcepts.php
    // if cnt1=0 then no caret
    
    array_push($mythologyArray, [$class,$subClassOf, $link, $cnt1]);
}
//print_r($mythologyArray);
$mythTree = new mainTree();

function check_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport"
      content="width=device-width, user-scalable=no, initial-scale=1.0, 
maximum-scale=1.0, minimum-scale=1.0"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <link rel="stylesheet" href="style.css"/>
    <title>MythologyTree</title>
</head>
<body>
<h2>Mythology tree view</h2>
<?php
$sel1 = $sel2 = $sel3 = $sel4 = $sel5 = "";
$val1 ='http://www.semanticweb.org/ontologies/mythologies#HumanNonhumanBeing';
$val2 ='http://www.w3.org/2004/02/skos/core#Concept';
$val3 =$scheme;
$val4 ='http://www.semanticweb.org/ontologies/mythologies#Mortals';
$val5 ='http://www.semanticweb.org/ontologies/mythologies#Immortel';
 if ($top==$val1) {$sel1='selected';}
 if ($top==$val2) {$sel2='selected';}
 if ($top==$val3) {$sel3='selected';}
 if ($top==$val4) {$sel4='selected';}
 if ($top==$val5) {$sel5='selected';}
?>
<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
    
        <label for="top">Select :</label>
        <select name="top" id="top">
            <?php echo '<option value="'.$val1.'" '.$sel1.'>Human non human being</option>'?>
            <?php echo '<option value="'.$val2.'" '.$sel2.'>Concept</option>'?>
            <?php echo '<option value="'.$val3.'" '.$sel3.'>Concept Scheme</option>'?>
            <?php echo '<option value="'.$val4.'" '.$sel4.'>Mortals</option>'?>
            <?php echo '<option value="'.$val5.'" '.$sel5.'>Immortals</option>'?>
        </select>
        <button type="submit">Submit</button>
    </form>
 <?php
  //print "<br/><p>Entry point: ".$top."</p>";
    print "<br/><p>Number of rows: ".sparql_num_rows( $result )."</p>";
    //echo $mythTree->getHierarchyTreeDOM($mythArray,$top);
    echo $mythTree->getHierarchyTreeDOM($mythologyArray,$top);
  ?>
  <button onclick="location.href='indexMyth.php'" type="button">Home</button>
  
<script>
var toggler = document.getElementsByClassName("caret");
var i;

for (i = 0; i < toggler.length; i++) {
  toggler[i].addEventListener("click", function() {
    this.parentElement.querySelector(".nested").classList.toggle("active");
    this.classList.toggle("caret-down");
  });
}
</script>
</body>
</html>