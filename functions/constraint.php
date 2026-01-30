<?php

function isValid($slot, $schedule) {
    foreach ($schedule as $s) {
        if (
            $slot["hari"] === $s["hari"] &&
            $slot["jam"] === $s["jam"]
        ) {
            return false;
        }
    }
    return true;
}
