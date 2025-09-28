<?php

if (isset($_SESSION['access']['admin']['stat']) && $_SESSION['access']['admin']['stat']) {
    $statTime = (getmicrotime() - $start);
    $statColor = ($statTime > 0.2) ? '#a02e2e' : (($statTime > 0.1) ? '#FFFF00' : '#4CAF50');
    $statTextColor = ($statTime > 0.2) ? 'white' : (($statTime > 0.1) ? 'black' : 'white');

    $pcgCore->template->set_filenames(['stat' => 'stat.tpl']);

    if (isset($pcgCore->stat) && is_array($pcgCore->stat) && !empty($pcgCore->stat)) {
        $prevTime = 0;
        $queryCount = 0;
        $queryCountTotal = 0;
        $queriesTimeTotal = 0;

        foreach ($pcgCore->stat as $info) {
            if (is_null($info['dbStats'])) {
                continue;
            }
            $i = 0;
            $maxQueryTime = 0;
            $totalQueryTime = 0;
            $long_query = [];

            if (isset($info['dbStats']) && is_array($info['dbStats'])) {
                foreach ($info['dbStats'] as $query) {
                    if (++$i <= $queryCount) {
                        continue;
                    }

                    if ($query['timer'] > $maxQueryTime) {
                        $long_query  = $query;
                        $maxQueryTime = $query['timer'];
                    }
                    $totalQueryTime += $query['timer'];
                }
            }

            $time = $info['time'] - $prevTime;
            $pcgCore->template->assign_block_vars('info', [
                'TIME'             => round($time*1000),
                'MEMORY'           => round($info['memory_get_peak_usage_true']/1000),
                'TITLE'            => $info['title'],
                'LONG_QUERY'       => empty($long_query) ? '' : $long_query['query'],
                'LONG_QUERY_TIME'  => empty($long_query) ? 0 : round($long_query['timer']*1000, 2),
                'TOTAL_QUERY_TIME' => round($totalQueryTime*1000, 2),
                'QUERY_COUNT'      => pcg_count($info['dbStats']) - $queryCount,
            ]);
            $queryCountTotal += pcg_count($info['dbStats']) - $queryCount;
            $prevTime = $info['time'];
            $queryCount = pcg_count($info['dbStats']);

            $queriesTimeTotal += $totalQueryTime;
        }
    }

    $memory_get_peak_usage_true = !empty($info['memory_get_peak_usage_true']) ? $info['memory_get_peak_usage_true'] : 0;

    $pcgCore->template->assign_block_vars('stat', [
        'STAT_COLOR'        => $statColor,
        'STAT_TEXT_COLOR'   => $statTextColor,
        'STAT_TIME_SHORT'   => round($statTime*1000),
        'STAT_TIME'         => round($statTime*1000, 2),
        'STAT_MEMORY_TRUE'  => round($memory_get_peak_usage_true/1000, 2),
        'STAT_MEMORY_SHORT' => round($memory_get_peak_usage_true/1000),
        'QUERY_COUNT'       => $queryCountTotal,
        'QUERY_TIME'        => round($queriesTimeTotal*1000, 2),
    ]);
}
