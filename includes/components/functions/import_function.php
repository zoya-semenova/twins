<?php

function CheckDuplicateProcess($proc) {
    // Checking for other process copies runned
    exec('ps -A -o pid,start,state,command', $ps);
    unset($ps[0]);
    $already_runned = 0;
    foreach ($ps as $ps_item) {
        if (strpos($ps_item, $proc) === false) {
            continue;
        }
        $ps_item_cols = preg_split('/\\s+/', $ps_item);

        if (strpos($ps_item_cols[3], 'Z') !== false) {
            // Killing zombie
            $pid = $ps_item_cols[1];
            $pid = (int) $pid;

            if ($pid <= 0) {
                continue;
            }
            exec('kill -9 '.$pid);

        }
        elseif (strpos($ps_item_cols[3], 'S') !== false) {
          $pid = $ps_item_cols[1];
          $timeOld = strtotime($ps_item_cols[2])+7200;
          $timeNow = strtotime('now');
          $pid = (int) $pid;

          if ($pid <= 0) {
              continue;
          }
          if($timeNow > $timeOld){
            exec('kill -9 '.$pid);
          }
        }

        else {
            // If not terminating - increase number of runned processes
            if (strpos($ps_item_cols[3], 'T') === false) {
                ++$already_runned;
            }
        }
    }
    --$already_runned;

    // Terminating if there is another working copy of the process
    if ($already_runned > 1) {
        exit('Already runned. Terminating.'."\r\n");
    }
}
