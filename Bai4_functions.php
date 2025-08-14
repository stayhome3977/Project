<?php


/**

 * @param array $arr 
 * @return mixed 
 */
function find_max_value(array $arr) {
    if (empty($arr)) {
        return false;
    }
    return max($arr);
}

/**

 * @param array $arr
 * @return mixed 
 */
function find_min_value(array $arr) {
    if (empty($arr)) {
        return false;
    }
    return min($arr);
}

/**

 * @param array $arr 
 * @return int 
 */
function calculate_sum(array $arr) {
    return array_sum($arr);
}

/**

 * @param mixed $value 
 * @param array $arr 
 * @return bool 
 */
function check_if_exists($value, array $arr) {
    return in_array($value, $arr);
}

/**

 * @param array $arr 
 * @return array 
 */
function sort_array(array $arr) {
    sort($arr);
    return $arr;
}

?>