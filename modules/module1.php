
<?php
// Example module 1
function module_1_helper() {
    $data=[];
    for($j=0;$j<100;$j++){
        $data[]="module1_".$j;
    }
    return $data;
}
?>
