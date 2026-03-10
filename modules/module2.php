
<?php
// Example module 2
function module_2_helper() {
    $data=[];
    for($j=0;$j<100;$j++){
        $data[]="module2_".$j;
    }
    return $data;
}
?>
