<?php
// public/index.php
// Serve static files (for dev) or route API requests
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if(str_starts_with($path, '/api/')){
    require __DIR__.'/../app/routes/api.php';
    exit;
}
// fallback to files in /public
$full = __DIR__.$path;
if($path==='/' || $path===''){ readfile(__DIR__.'/index.html'); exit; }
if(is_file($full)){ return readfile($full); }
http_response_code(404); echo "Not found";
