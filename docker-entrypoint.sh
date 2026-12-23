#!/bin/bash

# Escape a value for use as the replacement side of a sed `s|...|...|g`
# command: backslashes and `&` (whole match) must be escaped, and so must
# the `|` delimiter. Without this, a password such as `MyPass&#` was
# written back as `MyPasspassword#` (#463).
escape_sed_replacement() {
    local value=$1
    value=${value//\\/\\\\}
    value=${value//&/\\&}
    value=${value//|/\\|}
    printf '%s' "$value"
}

sed -i "s|username|$(escape_sed_replacement "$username")|g" "${exposeConfigPath}" && sed -i "s|password|$(escape_sed_replacement "$password")|g" "${exposeConfigPath}"

if [[ $# -eq 0 ]]; then
    exec /src/expose serve ${domain} --port ${port} --validateAuthTokens
else
    exec /src/expose "$@"
fi
