
<?php
// Example module 3
function module_3_helper() {
    $data=[];
    for($j=0;$j<100;$j++){
        $data[]="module3_".$j;
    }
    return $data;
}
?>
