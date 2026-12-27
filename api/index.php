<?php

// Pastikan folder temporary untuk kompilasi view tersedia di Vercel
@mkdir('/tmp/views', 0755, true);

require __DIR__ . '/../public/index.php';
