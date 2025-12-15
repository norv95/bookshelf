<?php

echo "REMOTE_ADDR: " . ($_SERVER['REMOTE_ADDR'] ?? 'none') . "<br>";
echo "HTTP_X_FORWARDED_FOR: " . ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? 'none') . "<br>";
echo "HTTP_CLIENT_IP: " . ($_SERVER['HTTP_CLIENT_IP'] ?? 'none');
