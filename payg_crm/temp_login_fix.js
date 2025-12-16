// Add config.js before closing </body> tag and update fetch calls
sed -i '/<\/body>/i\    <script src="js/config.js"></script>' login-unified.php

# Replace hardcoded fetch calls with apiFetch
sed -i "s|fetch('/api/auth/login-unified'|apiFetch('auth/login-unified'|g" login-unified.php
