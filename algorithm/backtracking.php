<?php
function backtrackingAll(
    $i,
    &$schedule,
    $courses,
    $slots,
    &$solutions,
    $MAX_SOLUTIONS
){
    // hentikan jika sudah mencapai batas maksimum solusi
    if (count($solutions) >= $MAX_SOLUTIONS) {
        return;
    }

    // jika semua mata kuliah sudah dijadwalkan
    if ($i === count($courses)) {
        $solutions[] = $schedule;
        return;
    }

    foreach ($slots as $slot) {
        if (isValid($slot, $schedule)) {

            // SIMPAN DENGAN ARRAY ASOSIATIF
            $schedule[$courses[$i]["kode"]] = [
                "nama" => $courses[$i]["nama"],
                "hari" => $slot["hari"],
                "jam"  => $slot["jam"]
            ];

            backtrackingAll(
                $i + 1,
                $schedule,
                $courses,
                $slots,
                $solutions,
                $MAX_SOLUTIONS
            );

            unset($schedule[$courses[$i]["kode"]]);
        }
    }
}
