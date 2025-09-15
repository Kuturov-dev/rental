<?php
require __DIR__ . '/lib/mailer.php';
list($ok, $err) = send_email('test@example.com', 'Test', 'Hello', '<b>Hello via Mailpit</b>');
var_dump($ok, $err);
