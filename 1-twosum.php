<?php

class Solution {

    /**
     * @param Integer[] $nums
     * @param Integer $target
     * @return Integer[]
     */
    function twoSum($nums, $target) {
        $length = count($nums);
        for($i = 0; $i < $length; $i++){
            for($j = $i+1; $j < $length; $j++){
                if ($nums[$i] + $nums[$j] == $target) {
                  return [$i,$j];
                }
            }
        }
        return [];
    }
}
class Main {
    function run() {
        $nums = [2,7,11,15];
        $target = 9;
        $out = new Solution();
        $result = $out->twoSum($nums,$target);
        echo "[" . $result[0] . "," . $result[1] . "]" . "\n";
    }
}
$main = new Main();
$main->run();

?>