<?php
header("Content-Type: text/plain; charset=UTF-8");
echo "Nama 80:\n" . str_repeat("A", 80);
echo "\n\nNama 81:\n" . str_repeat("A", 81);
echo "\n\nPesan 500:\n" . str_repeat("A", 500);
echo "\n\nPesan 501:\n" . str_repeat("A", 501);
echo "\n\nEmail 50:\n" . str_repeat("a", 20) . "@" . str_repeat("b", 25) . ".com";
echo "\n\nEmail 51:\n" . str_repeat("a", 20) . "@" . str_repeat("b", 26) . ".com";