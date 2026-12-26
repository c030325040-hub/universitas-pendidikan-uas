cd D:\uas-web-rifa\universitas-pendidikan
New-Item -ItemType Directory -Force -Path api | Out-Null
@'
<?php

require __DIR__ . '/../public/index.php';
'@ | Set-Content -Path api\index.php -Encoding UTF8

