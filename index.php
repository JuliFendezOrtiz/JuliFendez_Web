<?php
declare(strict_types=1);
// GitHub Pages sirve index.html; este fallback mantiene compatible el hosting PHP.
header('Location: index.html', true, 302);
exit;
