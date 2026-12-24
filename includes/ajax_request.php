<?php
require_once __DIR__ . '/deny_direct.php';
pp_deny_direct_file(__FILE__);
http_response_code(403);
exit;
