<?php
    //function data( string $queryID) {
    function getSparql(int $queryID)
    {
    //echo '<h1>ID='. $queryID.'</h1>' ;
    
$sparql1 ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT ?s ?label ?subClassOf
WHERE {graph g:metamodel {
 ?s a owl:Class
    OPTIONAL {?s skos:prefLabel ?label filter (langmatches(lang(?label), "en")) }
    OPTIONAL {?s rdfs:subClassOf ?subClassOf }
    BIND(BOUND(?label) && strlen(?label)>0 as ?check) FILTER (?check=false)
}} ';


$sparql2 ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
select ?ent  ?label
where {graph g:data { ?ent a ?class .
  OPTIONAL {?ent skos:prefLabel ?label filter (langmatches(lang(?label), "en")) } }
  BIND(BOUND(?label) && strlen(?label)>0 as ?check) FILTER (?check=false)
}';

$sparql3 ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
select ?ent  ?label
where {graph g:data { ?ent a ?class .
  OPTIONAL {?ent skos:prefLabel ?label filter (langmatches(lang(?label), "fr")) } }
  BIND(BOUND(?label) && strlen(?label)>0 as ?check) FILTER (?check=false)
}';

$sparql4 ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT distinct ?p ?prop ?check
WHERE {graph g:data {
 ?s a skos:Concept; ?p ?o .
    OPTIONAL {graph g:metamodel {?p a ?prop} }
    BIND(BOUND(?prop) && strlen(?prop)>0 as ?check) FILTER (?check=false)
  }}';


$sparql5 ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT ?s ?p ?o ?prop ?p2 ?check
WHERE {graph g:data { ?s ?p ?o  FILTER(?p != skos:exactMatch && ?p != skos:inScheme && ?p != skos:topConceptOf && ?o != <http://www.semanticweb.org/mythologies/greek/immortal/Hephaestus>) .
    graph g:metamodel {?p rdf:type owl:ObjectProperty .}
    OPTIONAL { ?o a ?p2 FILTER(?p2 = skos:Concept) . }
    BIND(BOUND(?p2) as ?check) FILTER (?check=false)
  }
}';

$sparql6 ='PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
prefix sch: <http://www.semanticweb.org/mythologies/scheme/> 
select ?ent ?wikidata ?check
where { graph g:data { ?ent a skos:Concept
    OPTIONAL {?ent skos:exactMatch ?wikidata . FILTER(regex(str(?wikidata), "www.wikidata.org" ) )  
    } BIND(BOUND(?wikidata) as ?check) FILTER (?check=false)
  }
}';

$sparql7 ='PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
prefix g: <http://www.semanticweb.org/mythologies/>
SELECT ?type ?t2
WHERE {graph g:data { ?s a ?type  
    OPTIONAL{graph g:metamodel {?type a ?t2 }} 
    BIND(BOUND(?t2) as ?check) FILTER (?check=false)
  }}
group by ?type ?t2
order by ?type';

$sparql8 ='PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
prefix sch: <http://www.semanticweb.org/mythologies/scheme/>
select ?wikidata (max(?ent) as ?dup) (min(?ent) as ?dup2)
where { graph g:data { ?ent skos:exactMatch ?wikidata . FILTER(regex(str(?wikidata), "www.wikidata.org" ) )
}
} group by ?wikidata
having (count(?wikidata) > 1 )';


    if ($queryID==1) {
        $out['a'] = $sparql1;
        $out['b'] = "1 - every class in metamodel must have a preferred label in english";
        $out['c'] = "query1";}
    elseif ($queryID==2) {
        $out['a'] = $sparql2;
        $out['b'] = "2 - All entities must have a preflabel in english";
        $out['c'] = "query2";}
    elseif ($queryID==3) {
        $out['a'] = $sparql3;
        $out['b'] = "3 - All entities must have a preflabel in french";
        $out['c'] = "query3";}
    elseif ($queryID==4) {
        $out['a'] = $sparql4;
        $out['b'] = "4 - check for missing properties in metamodel";
        $out['c'] = "query4";}
    elseif ($queryID==5) {
        $out['a'] = $sparql5;
        $out['b'] = "5 - Check for ?s ?p ?o where ?o is not a skosConcept (entity does not exist)";
        $out['c'] = "query5";}
    elseif ($queryID==6) {
        $out['a'] = $sparql6;
        $out['b'] = "6 - check for missing link to Wikidata";
        $out['c'] = "query6";}
    elseif ($queryID==7) {
        $out['a'] = $sparql7;
        $out['b'] = "7 - mismatch on rdf:type : class not found in metamodel";
        $out['c'] = "query7";}
    elseif ($queryID==8) {
        $out['a'] = $sparql8;
        $out['b'] = "8 - Duplicate Wikidata";
        $out['c'] = "query8";}
    return $out;
}
?>