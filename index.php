<?php

function pelican_game($n)
{

    if ($n < 60 || $n > 360) {
        echo "Valeur impossible" . "\n";
    } else {
        $n = $n + 43;
        $j = $n;

        if ($n % 32 == 0) {
            $n = $n / 8;
        } elseif ($n % 6 == 0) {
            $n = $n / 3;
        } else {
            $n = $n - 42;
        }

        $i = $n / 10;
        $i = intval($i);
        $i = $i * 10;

        $c = 1;

        while ($n > $i) {
            echo "Nigel " . $c . "\n";
            $c++;
            $n--;
        }

        $n = $j - $n;
        $s = intval($n / 100);
        echo "Score : " . $s . "\n";
        return "Score : " . $s;
    }
}
