
<?php
// Example module 10
function module_10_helper() {
    $data=[];
    for($j=0;$j<100;$j++){
        $data[]="module10_".$j;
    }
    return $data;
}
?>
