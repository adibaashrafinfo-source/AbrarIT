<?php
// SHA-256 of the Distribb webhook access token. The token itself is never
// stored in git: Distribb sends it with each request and receive.php
// compares its hash with this one. To rotate, generate a new random token,
// put its sha256 here, push, and reconnect Distribb with the new token.
define('DISTRIBB_KEY_SHA256', 'e560401a6d77d5e643cf225709b87567f1dfe3e6d35409c11c96bec9e716014b');
