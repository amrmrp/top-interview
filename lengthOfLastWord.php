<?php

function lengthOfLastWord($s) {
    $s = trim($s);
    if ($s === "") return 0;

    $parts = explode(" ", $s);
    return strlen(end($parts));
}
