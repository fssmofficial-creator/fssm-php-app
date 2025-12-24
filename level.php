<?php
function calculateLevel($total_sp) {

    if ($total_sp >= 200000) {
        return ['LEVEL 3', 20];
    }
    elseif ($total_sp >= 50000) {
        return ['LEVEL 2', 15];
    }
    elseif ($total_sp >= 10000) {
        return ['LEVEL 1', 10];
    }
    else {
        return ['NONE', 0];
    }
}
