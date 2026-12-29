<?php

class mainTree
{
    /**
     * @param array $mythArray
     *
     * @return string
     */
    public function getHierarchyTreeDOM(array $mythArray, string $topValue): string
    {
        $processedIds = [];
        
        $htmlDOM = '<ul id="mythUL"><li><span class="caret">'.str_replace('<','',str_replace('>','',$topValue)).'</span>
        <ul class="nested">';
        //[$class,$subClassOf, $link, $cnt1]);
        // if $item[3]=0 (cnt1) then no caret
        foreach ($mythArray as $item) {
            
            //if ($item[0] == $item[1]) {
            //echo $item[1] .'$$'.$item[3].'<br/>';
            if ($item[1] == $topValue) {
                if ($item[3] == 0) {$htmlDOM .= '<li class="circle-list">'. $item[2]. '</li>';
                   }
                else 
                  $htmlDOM .= '
    <li class="li_plain"><span class="caret">' . $item[2].'</span>';
                  $htmlDOM .= $this->buildHierarchyRecursively($mythArray, $item[0], $processedIds);
                  $htmlDOM .= '
    </li>';
            }
            
        }
        return $htmlDOM . '</ul>
   </li>
</ul>';
    }
    

    /**
     * @param array $mythArray
     * @param int $parentId
     * @param array $processedIds
     *
     * @return string
     */
    private function buildHierarchyRecursively(array $mythArray, string $parentId = '1a', array &$processedIds = []): string
    {
        $htmlDOM = '
         <ul class="nested">';
        
        foreach ($mythArray as $item) {
            if ($item[0] !== $parentId && $item[1] === $parentId && !in_array($item[0], $processedIds)) {
                $processedIds[] = $item[0];
                if ($item[3] == 0) {
                    $htmlDOM .= '<li class="circle-list">'.  $item[2].'</li>';
                }
                else 
                $htmlDOM .= '
          <li class="li_plain"><span class="caret">' .  $item[2].'</span>';
                $htmlDOM .= $this->buildHierarchyRecursively($mythArray, $item[0], $processedIds);
                $htmlDOM .= '
          </li>';
                
            }
            
        }
        return $htmlDOM . '</ul>';
    }
    
}
?>