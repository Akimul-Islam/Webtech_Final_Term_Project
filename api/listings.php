<?php
// Retired endpoint - homepage filtering uses standard GET in HomeController.php
http_response_code(410);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['error' => 'Endpoint retired.']);
